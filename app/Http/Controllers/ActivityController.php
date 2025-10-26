<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration; // <== [เพิ่ม] Import โมเดล Registration
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon; // <== [เพิ่ม] Import Carbon

class ActivityController extends Controller
{
    /**
     * แสดงหน้ากิจกรรมทั้งหมด
     */
    public function index()
    {
        // [ลบ] โค้ดเดิมที่ดึง $activities
        // $activities = Activity::where('start_datetime', '>=', now())
        //     ->latest('start_datetime')
        //     ->paginate(10);
        // return view('activities.index', compact('activities'));

        // [เพิ่ม] โค้ดใหม่ที่แบ่งข้อมูลตามที่ View ต้องการ
        $now = Carbon::now();

        // 1. ดึงกิจกรรมที่ "เปิดลงทะเบียน"
        $openActivities = Activity::where('start_datetime', '>=', $now) // กิจกรรมต้องยังไม่เริ่ม
                                    ->where('registration_start', '<=', $now)
                                    ->where('registration_deadline', '>=', $now)
                                    ->withCount([
                                        'registrations as participants_count' => function ($query) {
                                            $query->where('role', 'participant');
                                        },
                                        'registrations as staff_count' => function ($query) {
                                            $query->where('role', 'staff');
                                        }
                                    ])
                                    ->orderBy('start_datetime', 'asc') 
                                    ->get();

        // 2. ดึงกิจกรรมที่ "กำลังจะมาถึง" (ยังไม่เปิดรับสมัคร)
        $upcomingActivities = Activity::where('start_datetime', '>=', $now) // กิจกรรมต้องยังไม่เริ่ม
                                        ->where('registration_start', '>', $now)
                                        ->orderBy('start_datetime', 'asc') 
                                        ->paginate(10); // ใช้ paginate กับส่วนนี้

        // 3. ส่งตัวแปรใหม่ 2 ตัวไปยัง View
        return view('activities.index', compact('openActivities', 'upcomingActivities'));
    }

    /**
     * แสดงหน้ารายละเอียดกิจกรรม 1 ชิ้น
     */
    public function show(Activity $activity)
    {
        // ✨ เตรียมข้อมูลทั้งหมดที่ View ต้องการ ✨
        $userRegistration = null;
        if (Auth::check()) {
            $userRegistration = $activity->registrations()->where('user_id', Auth::id())->first();
        }

        $now = now();
        
        $isRegistrationOpen = true;
        if ($activity->registration_start && $now->isBefore($activity->registration_start)) {
            $isRegistrationOpen = false;
        }
        if ($activity->registration_deadline && $now->isAfter($activity->registration_deadline)) {
            $isRegistrationOpen = false;
        }
        
        $participantCount = $activity->registrations()->where('role', 'participant')->count();
        $staffCount = $activity->registrations()->where('role', 'staff')->count();

        $isParticipantFull = $activity->max_participants ? $participantCount >= $activity->max_participants : false;
        $isStaffFull = $activity->max_staff ? $staffCount >= $activity->max_staff : false;

        return view('activities.show', compact(
            'activity', 
            'userRegistration',
            'isRegistrationOpen',
            'participantCount',
            'staffCount',
            'isParticipantFull',
            'isStaffFull'
        ));
    }

    /**
     * [เพิ่มใหม่]
     * จัดการการลงทะเบียนกิจกรรม
     */
    public function register(Request $request, Activity $activity)
    {
        $user = Auth::user();
        $role = $request->input('role', 'participant'); // ค่า default คือ participant

        // --- 1. ตรวจสอบซ้ำฝั่ง Server (สำคัญมาก!) ---

        // 1.1 ตรวจสอบว่าลงทะเบียนไปแล้วหรือยัง
        $isRegistered = $activity->registrations()->where('user_id', $user->id)->exists();
        if ($isRegistered) {
            return redirect()->back()->with('error', 'คุณได้ลงทะเบียนกิจกรรมนี้ไปแล้ว');
        }

        // 1.2 ตรวจสอบเวลา
        $now = Carbon::now();
        if (($activity->registration_start && $now->isBefore($activity->registration_start)) || 
            ($activity->registration_deadline && $now->isAfter($activity->registration_deadline))) {
            return redirect()->back()->with('error', 'กิจกรรมนี้อยู่นอกช่วงเวลาลงทะเบียน');
        }

        // 1.3 ตรวจสอบสิทธิ์ (กรณีสมัครเป็นสตาฟ)
        if ($role == 'staff' && !($user->role == 'admin' || $user->role == 'staff')) {
            return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์ลงทะเบียนในฐานะสตาฟ');
        }

        // 1.4 ตรวจสอบว่าเต็มหรือยัง
        if ($role == 'participant') {
            $count = $activity->registrations()->where('role', 'participant')->count();
            if ($activity->max_participants && $count >= $activity->max_participants) {
                return redirect()->back()->with('error', 'ขออภัย, จำนวนผู้เข้าร่วมเต็มแล้ว');
            }
        } elseif ($role == 'staff') {
            $count = $activity->registrations()->where('role', 'staff')->count();
            if ($activity->max_staff && $count >= $activity->max_staff) {
                return redirect()->back()->with('error', 'ขออภัย, จำนวนสตาฟเต็มแล้ว');
            }
        }
        
        // --- 2. ถ้าผ่านทุกการตรวจสอบ -> สร้างการลงทะเบียน ---
        $activity->registrations()->create([
            'user_id' => $user->id,
            'role' => $role,
        ]);

        return redirect()->back()->with('success', 'ลงทะเบียนกิจกรรมสำเร็จ!');
    }
}

