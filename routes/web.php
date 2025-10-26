<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\AdminActivityController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\CarouselController;
// --- [ใหม่] เพิ่ม Model ที่ต้องใช้ ---
use App\Models\Activity;
use App\Models\CarouselImage;    // <-- ตรวจสอบชื่อ Model ให้ถูกต้อง
use Illuminate\Support\Carbon;
// --- สิ้นสุดส่วนที่เพิ่ม ---


// Public Route
Route::get('/', function () {
    // --- [แก้ไข] อัปเดต Logic การดึงข้อมูลทั้งหมด ---
    $now = Carbon::now();

    // 1. [ใหม่] ดึงกิจกรรมที่ "เปิดลงทะเบียน" (นับ participants และ staff)
    try {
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
    } catch (\Exception $e) {
        report($e);
        $openActivities = collect();
    }

    // 2. [แก้ไข] ดึงกิจกรรมที่ "กำลังจะมาถึง" (นับ participants และ staff, ดึงทั้งหมด)
    try {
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
                                            ->get();
    } catch (\Exception $e) {
        report($e);
        $upcomingActivities = collect();
    }

    // 3. [แก้ไข] ดึงรูปภาพ Carousel
    try {
        $carouselImages = CarouselImage::orderBy('created_at', 'desc')->get();
    } catch (\Exception $e) {
         report($e);
        $carouselImages = collect(); // ส่ง Collection ว่างเปล่า
    }
    // --- สิ้นสุดส่วนที่แก้ไข ---

    // [แก้ไข] ส่งตัวแปรไปยัง View 'welcome'
    return view('welcome', compact('openActivities', 'upcomingActivities', 'carouselImages'));
})->name('welcome');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Activities
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');

    // Registration
    Route::get('/registrations/history', [RegistrationController::class, 'history'])->name('registrations.history');
    Route::get('/registrations/{registration}/qrcode', [RegistrationController::class, 'showQrCode'])->name('registrations.qrcode');
    Route::post('/activities/{activity}/register', [RegistrationController::class, 'store'])->name('activities.register');

    // ===========================================
    // [นี่คือส่วนที่เพิ่มใน ขั้นตอนที่ 2]
    // Route สำหรับดาวน์โหลด PDF Certificate
    // ===========================================
    Route::get('/registrations/{registration}/download', [RegistrationController::class, 'downloadCertificate'])
         ->name('registrations.download');
});

// Admin Routes
Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/activities/{activity}/registrations', [AdminActivityController::class, 'showRegistrations'])->name('activities.registrations');
    Route::resource('activities', AdminActivityController::class);
    Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update']);

    // Check-in Routes
    Route::get('/checkin', [CheckInController::class, 'index'])->name('checkin.index');
    Route::get('/checkin/{activity}/scanner', [CheckInController::class, 'scanner'])->name('checkin.scanner'); // [แก้ไข] แก้ไข Typo .::get เป็น ::get
    Route::post('/checkin/process', [CheckInController::class, 'process'])->name('checkin.process');
    Route::get('/checkin/{activity}/list', [CheckInController::class, 'showList'])->name('checkin.list');
    Route::post('/checkin/manual-approve', [CheckInController::class, 'manualApprove'])->name('checkin.manualApprove');

});

// Carousel Routes (สำหรับ Admin/Staff)
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::post('/carousel', [CarouselController::class, 'store'])->name('carousel.store');
    // ===========================================
    // [นี่คือส่วนที่แก้ไขใน ขั้นตอนที่ 6] (จากครั้งก่อน)
    // ===========================================
    Route::delete('/carousel/{carouselImage}', [CarouselController::class, 'destroy'])->name('carousel.destroy');
});


require __DIR__.'/auth.php';

