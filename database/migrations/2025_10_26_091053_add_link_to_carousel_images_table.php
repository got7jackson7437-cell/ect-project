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
        Schema::table('carousel_images', function (Blueprint $table) {
            // เพิ่ม 2 คอลัมน์นี้
            $table->text('link_url')->nullable()->after('caption'); // เก็บ URL หรือ Activity ID (อนุญาตค่าว่าง)
            $table->string('link_type')->nullable()->default('none')->after('link_url'); // 'none', 'activity', 'external' (ค่าเริ่มต้น 'none')
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carousel_images', function (Blueprint $table) {
            // สำหรับย้อนกลับ (ถ้าจำเป็น)
            $table->dropColumn(['link_url', 'link_type']);
        });
    }
};

