<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Http\Request; // <== [สำคัญ] ต้องมี Request
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class CheckInController extends Controller
{
    /**
     * (เหมือนเดิม)
     * Show the list of activities to select for check-in.
     */
    public function index()
    {
        $now = Carbon::now();
        $activities = Activity::whereRaw('DATE_ADD(start_datetime, INTERVAL activity_hours HOUR) >= ?', [$now])
            ->orderBy('start_datetime', 'asc')
            ->get();
        return view('admin.checkin.index', compact('activities'));
    }

    /**
     * (เหมือนเดิม)
     * Show the QR code scanner page for a specific activity.
     */
    public function scanner(Activity $activity)
    {
        return view('admin.checkin.scanner', compact('activity'));
    }

    /**
     * (เหมือนเดิม)
     * Process the scanned QR code data.
     */
    public function process(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
            'activity_id' => 'required|exists:activities,id',
        ]);

        $qrData = $request->qr_data;
        if (strpos($qrData, 'REGISTRATION_ID::') !== 0) {
            return response()->json(['success' => false, 'message' => 'QR Code ไม่ถูกต้อง']);
        }
        $registrationId = substr($qrData, strlen('REGISTRATION_ID::'));

        $registration = ActivityRegistration::find($registrationId);

        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลการลงทะเบียนนี้']);
        }

        if ($registration->activity_id != $request->activity_id) {
            return response()->json(['success' => false, 'message' => 'QR Code นี้สำหรับกิจกรรมอื่น']);
        }
        
        if ($registration->checked_in_at) {
            return response()->json([
                'success' => false, 
                'message' => 'เช็คชื่อไปแล้ว: ' . $registration->user->name,
                'user_name' => $registration->user->name,
                'checked_in_at' => $registration->checked_in_at->toDateTimeString()
            ]);
        }
        
        $registration->checked_in_at = now();
        $registration->save();
        
        return response()->json([
            'success' => true, 
            'message' => 'เช็คชื่อสำเร็จ: ' . $registration->user->name,
            'user_name' => $registration->user->name,
            'checked_in_at' => $registration->checked_in_at->toDateTimeString()
        ]);
    }


    /**
     * [เพิ่มใหม่]
     * แสดงหน้ารายชื่อ (สำหรับค้นหาและกดอนุมัติ)
     */
    public function showList(Request $request, Activity $activity)
    {
        // 1. ดึง Query Builder (เหมือนหน้า Admin)
        $query = $activity->registrations()
                         ->join('users', 'activity_registrations.user_id', '=', 'users.id')
                         ->select(
                             'activity_registrations.*', 
                             'users.name', 
                             'users.email', 
                             'users.student_id',
                             'users.faculty',
                             'users.major'
                         );

        // 2. [เพิ่ม] ระบบค้นหา
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('users.name', 'like', "%{$searchTerm}%")
                  ->orWhere('users.email', 'like', "%{$searchTerm}%")
                  ->orWhere('users.student_id', 'like', "%{$searchTerm}%")
                  ->orWhere('users.faculty', 'like', "%{$searchTerm}%")
                  ->orWhere('users.major', 'like', "%{$searchTerm}%");
            });
        }

        // 3. [เพิ่ม] แยก 2 กลุ่ม: ยังไม่เช็คชื่อ / เช็คชื่อแล้ว
        
        $not_checked_in = (clone $query)
                            ->whereNull('activity_registrations.checked_in_at')
                            ->orderBy('users.name', 'asc')
                            ->get();
        
        $checked_in = (clone $query)
                        ->whereNotNull('activity_registrations.checked_in_at')
                        ->orderBy('activity_registrations.checked_in_at', 'desc')
                        ->get();
        
        // 4. ส่งไป View ใหม่
        return view('admin.checkin.list', compact(
            'activity',
            'not_checked_in',
            'checked_in'
        ));
    }

    /**
     * [เพิ่มใหม่]
     * รับข้อมูลการกดอนุมัติเช็คชื่อ
     */
    public function manualApprove(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:activity_registrations,id'
        ]);

        $registration = ActivityRegistration::find($request->registration_id);

        // ป้องกันการกดซ้ำ
        if ($registration->checked_in_at) {
            return redirect()->back()->with('error', 'ผู้ใช้นี้ถูกเช็คชื่อไปแล้ว');
        }

        $registration->checked_in_at = now();
        $registration->save();

        return redirect()->back()->with('success', 'เช็คชื่อ: ' . $registration->user->name . ' สำเร็จ!');
    }

}

