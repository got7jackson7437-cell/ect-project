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
        Schema::table('activities', function (Blueprint $table) {
            // 1. เพิ่มคอลัมน์ใหม่สำหรับเก็บชั่วโมง (เป็นตัวเลขจำนวนเต็ม)
            // โดยให้คอลัมน์นี้อยู่หลัง 'start_datetime'
            $table->integer('activity_hours')->unsigned()->nullable()->after('start_datetime');
    
            // 2. ลบคอลัมน์ 'end_datetime' ที่ไม่ต้องการใช้ออกไป
            $table->dropColumn('end_datetime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // 1. สร้างคอลัมน์ 'end_datetime' กลับคืนมา
            $table->timestamp('end_datetime')->nullable()->after('start_datetime');
    
            // 2. ลบคอลัมน์ 'activity_hours' ทิ้งไป
            $table->dropColumn('activity_hours');
        });
    }
};