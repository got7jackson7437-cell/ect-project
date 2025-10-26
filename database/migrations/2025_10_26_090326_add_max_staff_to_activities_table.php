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
            // เพิ่มคอลัมน์สำหรับเก็บจำนวนสตาฟสูงสุด (nullable คือไม่จำเป็นต้องใส่ก็ได้)
            $table->integer('max_staff')->nullable()->after('max_participants');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('max_staff');
        });
    }
};

