<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    /**
     * สร้างการลงทะเบียนกิจกรรม
     */
    public function store(Request $request, Activity $activity)
    {
        $user = Auth::user();
        $role = $request->input('role', 'participant');

        // --- 1. ตรวจสอบซ้ำฝั่ง Server ---

        // 1.1 ตรวจสอบว่าลงทะเบียนไปแล้วหรือยัง
        $isRegistered = $activity->registrations()->where('user_id', $user->id)->exists();
        if ($isRegistered) {
            return redirect()->route('activities.show', $activity)->with('error', 'คุณได้ลงทะเบียนกิจกรรมนี้ไปแล้ว');
        }

        // 1.2 ตรวจสอบเวลา
        $now = Carbon::now();
        if (($activity->registration_start && $now->isBefore($activity->registration_start)) ||
            ($activity->registration_deadline && $now->isAfter($activity->registration_deadline))) {
            return redirect()->route('activities.show', $activity)->with('error', 'กิจกรรมนี้อยู่นอกช่วงเวลาลงทะเบียน');
        }

        // 1.3 ตรวจสอบสิทธิ์ (กรณีสมัครเป็นสตาฟ)
        if ($role == 'staff' && !($user->role == 'admin' || $user->role == 'staff')) {
            return redirect()->route('activities.show', $activity)->with('error', 'คุณไม่มีสิทธิ์ลงทะเบียนในฐานะสตาฟ');
        }

        // 1.4 ตรวจสอบว่าเต็มหรือยัง
        if ($role == 'participant') {
            $count = $activity->registrations()->where('role', 'participant')->count();
            if ($activity->max_participants && $count >= $activity->max_participants) {
                return redirect()->route('activities.show', $activity)->with('error', 'ขออภัย, จำนวนผู้เข้าร่วมเต็มแล้ว');
            }
        } elseif ($role == 'staff') {
            $count = $activity->registrations()->where('role', 'staff')->count();
            if ($activity->max_staff && $count >= $activity->max_staff) {
                return redirect()->route('activities.show', $activity)->with('error', 'ขออภัย, จำนวนสตาฟเต็มแล้ว');
            }
        }

        // --- 2. บันทึกข้อมูลลงทะเบียน ---
        ActivityRegistration::create([
            'user_id' => Auth::id(),
            'activity_id' => $activity->id,
            'role' => $role,
            'status' => 'pending', // ✅ เพิ่มค่าเริ่มต้นสถานะ
        ]);

        return redirect()->route('activities.show', $activity)->with('success', 'ลงทะเบียนกิจกรรมสำเร็จ!');
    }

    /**
     * แสดงประวัติการลงทะเบียนกิจกรรมของผู้ใช้
     */
    public function history(): View
    {
        $registrations = Auth::user()
            ->registrations()
            ->with('activity')
            ->latest()
            ->paginate(10);

        // ✅ ตรวจสอบว่ามี field 'status' หรือไม่
        // ถ้าใน migration ยังไม่มี ให้เพิ่ม column 'status' ในตาราง activity_registrations ด้วย
        return view('registrations.history', compact('registrations'));
    }

    /**
     * แสดง QR Code สำหรับแต่ละการลงทะเบียน
     */
    public function showQrCode(ActivityRegistration $registration)
    {
        if (Auth::id() !== $registration->user_id) {
            abort(403, 'UNAUTHORIZED ACTION.');
        }

        $qrData = "REGISTRATION_ID::{$registration->id}";
        $qrCode = QrCode::size(300)->generate($qrData);

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }

    /**
     * ดาวน์โหลดใบรับรองการเข้าร่วมกิจกรรม (PDF)
     */
    public function downloadCertificate(ActivityRegistration $registration)
    {
        // ✅ ตรวจสอบสิทธิ์ผู้ใช้
        if ($registration->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // ✅ โหลดข้อมูลล่าสุดจากฐานข้อมูล (กัน cache)
        $registration->refresh();

        // ✅ ดึงข้อมูลที่เกี่ยวข้อง
        $user = $registration->user;
        $activity = $registration->activity;

        // ✅ ตรวจสอบสถานะการเข้าร่วม
        $participationStatus = match ($registration->status) {
            'approved', 'completed' => 'เข้าร่วมกิจกรรมเรียบร้อยแล้ว',
            'rejected' => 'ไม่ได้รับการอนุมัติ',
            default => 'ยังไม่ได้รับการอนุมัติ',
        }; // ✅ ใช้ match เพื่อความชัดเจน

        // ✅ โหลดโลโก้ชมรม
        try {
            $logoPath = public_path('images/clud_logo.png');
            if (!file_exists($logoPath)) {
                throw new \Exception('Logo file not found at: ' . $logoPath);
            }
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', 'ไม่สามารถโหลดโลโก้สำหรับสร้าง PDF ได้ กรุณาติดต่อผู้ดูแล');
        }

        // ✅ สร้าง PDF
        $pdf = Pdf::loadView('pdf.certificate', [
            'registration' => $registration,
            'user' => $user,
            'activity' => $activity,
            'logoBase64' => $logoBase64,
            'participationStatus' => $participationStatus,
        ]);

        // ✅ ตั้งชื่อไฟล์
        $fileName = 'certificate-' . $activity->id . '-' . $user->id . '.pdf';

        // ✅ แสดง PDF บนเบราว์เซอร์
        return $pdf->stream($fileName);
    }
}
