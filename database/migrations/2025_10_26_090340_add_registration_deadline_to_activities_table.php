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
            // เพิ่มคอลัมน์สำหรับเก็บวันสิ้นสุดการรับสมัคร (nullable คือไม่บังคับ)
            // after('end_datetime') คือการระบุให้เพิ่มคอลัมน์นี้ต่อจากคอลัมน์ end_datetime
            $table->timestamp('registration_deadline')->nullable()->after('end_datetime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // คำสั่งสำหรับย้อนกลับ คือการลบคอลัมน์นี้ทิ้งไป
            $table->dropColumn('registration_deadline');
        });
    }
};

