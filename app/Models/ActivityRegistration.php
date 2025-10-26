<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityRegistration extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     * ใช้ $guarded = [] เพื่ออนุญาตให้ mass assignment ทุกฟิลด์
     * @var array
     */
    protected $guarded = [];

    /**
     * Get the user that owns the registration.
     * กำหนดความสัมพันธ์: Registration เป็นของ User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the activity that the registration belongs to.
     * กำหนดความสัมพันธ์: Registration เป็นของ Activity
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
