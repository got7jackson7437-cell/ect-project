<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activity_registrations', function (Blueprint $table) {
            // [นี่คือส่วนที่เพิ่ม]
            // เพิ่มคอลัมน์ 'status' (ชนิด string)
            // ตั้งค่าเริ่มต้น (default) ให้เป็น 'pending' (รอตรวจสอบ)
            // เราจะวางคอลัมน์นี้ไว้หลังคอลัมน์ 'role' (ถ้ามี)
            $table->string('status')->default('pending')->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_registrations', function (Blueprint $table) {
            // [นี่คือส่วนที่เพิ่ม]
            // คำสั่งสำหรับย้อนกลับ (กรณีต้องการ rollback migration)
            $table->dropColumn('status');
        });
    }
};

