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
            // เพิ่มคอลัมน์ status โดยมีค่าเริ่มต้นเป็น 'pending' (รออนุมัติ)
            $table->string('status')->default('pending')->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_registrations', function (Blueprint $table) {
            // ลบคอลัมน์ status ทิ้ง เมื่อมีการ rollback
            $table->dropColumn('status');
        });
    }
};
