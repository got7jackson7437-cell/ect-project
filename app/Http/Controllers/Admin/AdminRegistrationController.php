<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Approve the specified registration.
     *
     * @param  \App\Models\Registration  $registration
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(Registration $registration)
    {
        // อัปเดตสถานะเป็น 'approved'
        $registration->update(['status' => 'approved']);

        // ส่งกลับไปที่หน้ารายชื่อพร้อมข้อความแจ้งเตือน
        return redirect()->back()->with('success', 'อนุมัติผู้เข้าร่วมเรียบร้อยแล้ว');
    }
}
