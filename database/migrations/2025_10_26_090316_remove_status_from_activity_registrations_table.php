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
            // ลบคอลัมน์ status ที่ไม่ใช้แล้ว
            if (Schema::hasColumn('activity_registrations', 'status')) {
                $table->dropColumn('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_registrations', function (Blueprint $table) {
            // โค้ดสำหรับย้อนกลับ (เผื่อต้องการนำ status กลับมาใช้)
            $table->string('status')->default('pending')->after('role');
        });
    }
};
