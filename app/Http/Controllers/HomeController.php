<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity; // <-- ตรวจสอบว่า Import ถูกต้อง
use App\Models\CarouselImage; // <-- ตรวจสอบว่า Import ถูกต้อง
use Carbon\Carbon; // <-- ตรวจสอบว่า Import ถูกต้อง
use Illuminate\Support\Facades\Auth; // <-- ตรวจสอบว่า Import ถูกต้อง

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $now = Carbon::now();

        // 1. ดึงกิจกรรมที่ "เปิดลงทะเบียน"
        $openActivities = Activity::where('start_datetime', '>=', $now)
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

        // 2. ดึงกิจกรรมที่ "กำลังจะมาถึง" (ยังไม่เปิดสมัคร)
        $upcomingActivities = Activity::where('start_datetime', '>=', $now)
                                        ->where('registration_start', '>', $now)
                                        ->withCount([
                                            'registrations as participants_count' => function ($query) {
                                                $query->where('role', 'participant');
                                            },
                                            'registrations as staff_count' => function ($query) {
                                                $query->where('role', 'staff');
                                            }
                                        ])
                                        ->orderBy('start_datetime', 'asc')
                                        ->get(); // ดึงมาทั้งหมดสำหรับ Slider

        // 3. ดึงรูปภาพ Carousel
        $carouselImages = CarouselImage::orderBy('created_at', 'desc')->get();

        // 4. [นี่คือส่วนที่เพิ่มเข้ามาในขั้นตอนที่ 3]
        //    ดึงรายการกิจกรรมทั้งหมดสำหรับ Dropdown (อาจจะกรองเอาเฉพาะกิจกรรมในอนาคต)
        $allActivities = Activity::orderBy('name', 'asc') // เรียงตามชื่อเพื่อให้เลือกง่าย
                                ->get(['id', 'name']); // เอาแค่ id กับ name มาใช้

        // 5. [แก้ไข] ส่งตัวแปรทั้งหมดไปยัง View 'dashboard'
        return view('dashboard', compact(
            'openActivities',
            'upcomingActivities',
            'carouselImages',
            'allActivities' // <-- ส่ง $allActivities เพิ่มไปด้วย
        ));
    }
}

