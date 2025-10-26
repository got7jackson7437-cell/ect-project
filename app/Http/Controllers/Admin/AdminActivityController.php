<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class AdminActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::latest()->paginate(10);
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. แก้ไขกฎการตรวจสอบข้อมูล
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_datetime' => 'required|date',
            'activity_hours' => 'required|integer|min:1',
            'registration_start' => 'nullable|date',
            'registration_deadline' => 'nullable|date|after_or_equal:registration_start',
            'max_participants' => 'nullable|integer|min:1',
            'max_staff' => 'nullable|integer|min:1',
        ]);

        Activity::create($validated);

        return redirect()->route('admin.activities.index')->with('success', 'สร้างกิจกรรมเรียบร้อยแล้ว');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        // 1. [ซ่อมบั๊ก] 
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_datetime' => 'required|date',
            'activity_hours' => 'required|integer|min:1',
            'registration_start' => 'nullable|date',
            'registration_deadline' => 'nullable|date|after_or_equal:registration_start',
            'max_participants' => 'nullable|integer|min:1',
            'max_staff' => 'nullable|integer|min:1',
        ]);

        $activity->update($validated);

        return redirect()->route('admin.activities.index')->with('success', 'อัปเดตกิจกรรมเรียบร้อยแล้ว');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('admin.activities.index')->with('success', 'ลบกิจกรรมเรียบร้อยแล้ว');
    }

    /**
     * Display a listing of the resource's registrations.
     * (อัปเกรดแล้ว: รองรับการค้นหาและแยกประเภท + ดึงข้อมูล Profile)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Activity  $activity
     * @return \Illuminate\Http\Response
     */
    public function showRegistrations(Request $request, Activity $activity)
    {
        // 1. ดึง Query Builder ของ registrations มาก่อน
        // [แก้ไข] Join ตาราง users เท่านั้น
        $query = $activity->registrations()
                         ->join('users', 'activity_registrations.user_id', '=', 'users.id')
                         // [แก้ไข] ไม่ต้อง leftJoin 'user_profiles' แล้ว
                         ->select(
                             'activity_registrations.*', 
                             'users.name', 
                             'users.email', 
                             'users.student_id', // [แก้ไข] ดึงจากตาราง users
                             'users.faculty',    // [แก้ไข] ดึงจากตาราง users
                             'users.major'       // [แก้ไข] ดึงจากตาราง users
                         ); 

        // 2. [อัปเกรด] ระบบค้นหา
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            
            $query->where(function($q) use ($searchTerm) {
                $q->where('users.name', 'like', "%{$searchTerm}%")
                  ->orWhere('users.email', 'like', "%{$searchTerm}%")
                  // [แก้ไข] ค้นหาจากตาราง users โดยตรง
                  ->orWhere('users.student_id', 'like', "%{$searchTerm}%") 
                  ->orWhere('users.faculty', 'like', "%{$searchTerm}%")
                  ->orWhere('users.major', 'like', "%{$searchTerm}%");
            });
        }

        // 3. [อัปเกรด] แยกประเภทผู้ลงทะเบียน
        $staffQuery = clone $query;
        $participantQuery = clone $query;

        $staff = $staffQuery->where('activity_registrations.role', 'staff')
                             ->orderBy('users.name', 'asc')
                             ->get();
        
        $participants = $participantQuery->where('activity_registrations.role', 'participant')
                                         ->orderBy('users.name', 'asc')
                                         ->paginate(20)
                                         ->withQueryString(); 

        // 4. ส่งข้อมูลไปที่ View
        return view('admin.activities.registrations', compact(
            'activity', 
            'staff', 
            'participants'
        ));
    }
}