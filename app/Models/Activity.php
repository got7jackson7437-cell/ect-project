<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;

    /**
     * (ส่วนที่ 1: อัปเดต $fillable)
     * The attributes that are mass assignable.
     * กำหนดฟิลด์ที่อนุญาตให้บันทึกข้อมูลจากฟอร์มได้ (Mass Assignment)
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'location',
        'start_datetime', 
        'end_datetime',   // (ฟิลด์เดิมของคุณ)
        'activity_hours',
        
        // vvvv [ฟิลด์ใหม่ 4 ตัวที่เพิ่มเข้ามา] vvvv
        'registration_start',
        'registration_deadline',
        'max_participants',
        'max_staff',
    ];

    /**
     * (ส่วนที่ 2: นี่คือ $casts ที่คุณถามถึง)
     * [เพิ่มใหม่]
     * The attributes that should be cast.
     * @var array<string, string>
     */
    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime', // (เพิ่มฟิลด์เดิมของคุณด้วย)
        'registration_start' => 'datetime',
        'registration_deadline' => 'datetime',
    ];


    /**
     * (ฟังก์ชันเดิมที่มีอยู่แล้ว)
     * Get all of the registrations for the Activity.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(ActivityRegistration::class);
    }
}