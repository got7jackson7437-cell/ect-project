<?php

namespace App\Http\Controllers;

use App\Models\CarouselImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule; // <-- [สำคัญ] Import Rule

class CarouselController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // [อัปเกรด] เพิ่ม Validation Rules ให้รองรับฟอร์มใหม่
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // ขนาดไม่เกิน 2MB
            'caption' => 'nullable|string|max:255',
            'link_type' => ['required', 'string', Rule::in(['none', 'activity', 'external'])],

            // ตรวจสอบ link_url_activity เฉพาะเมื่อ link_type เป็น 'activity'
            'link_url_activity' => [
                Rule::requiredIf(fn () => $request->input('link_type') === 'activity'),
                'nullable', // อนุญาต null ถ้า type ไม่ใช่ activity
                'integer', // ต้องเป็นตัวเลข (Activity ID)
                'exists:activities,id', // [แนะนำ] ตรวจสอบว่า Activity ID นี้มีอยู่จริงในตาราง activities
            ],

            // ตรวจสอบ link_url_external เฉพาะเมื่อ link_type เป็น 'external'
            'link_url_external' => [
                Rule::requiredIf(fn () => $request->input('link_type') === 'external'),
                'nullable', // อนุญาต null ถ้า type ไม่ใช่ external
                'url', // ต้องเป็น URL ที่ถูกต้อง
                'max:2048',
            ],
        ], [
            // [ใหม่] เพิ่มข้อความ Error ภาษาไทย (ถ้าต้องการ)
            'link_url_activity.required' => 'กรุณาเลือกกิจกรรม',
            'link_url_activity.integer' => 'Activity ID ไม่ถูกต้อง',
            'link_url_activity.exists' => 'ไม่พบกิจกรรมที่เลือก',
            'link_url_external.required' => 'กรุณากรอก URL',
            'link_url_external.url' => 'รูปแบบ URL ไม่ถูกต้อง',
        ]);

        // [ใหม่] Logic ในการเลือกค่า link_url ที่จะบันทึก
        $linkUrl = null; // ค่าเริ่มต้น
        if ($validated['link_type'] === 'activity') {
            $linkUrl = $validated['link_url_activity']; // ใช้ ID กิจกรรม
        } elseif ($validated['link_type'] === 'external') {
            $linkUrl = $validated['link_url_external']; // ใช้ URL ภายนอก
        }
        // ถ้า link_type เป็น 'none', $linkUrl จะเป็น null ตามค่าเริ่มต้น

        if ($request->hasFile('image')) {
            // [แก้ไข] ใช้ storage path มาตรฐาน 'public/carousel_images'
            $path = $request->file('image')->store('carousel_images', 'public');

            // [แก้ไข] บันทึกข้อมูลที่ถูกต้องลง DB
            CarouselImage::create([
                'path' => $path, // บันทึก path เต็มจาก store()
                'caption' => $validated['caption'],
                'link_url' => $linkUrl, // <-- ใช้ค่า $linkUrl ที่เราเตรียมไว้
                'link_type' => $validated['link_type'],
            ]);

            return redirect()->back()->with('success', 'เพิ่มรูปภาพสไลด์โชว์สำเร็จ!');
        }

        return redirect()->back()->with('error', 'เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarouselImage $carouselImage) // [แก้ไข] ใช้ Route Model Binding ($carouselImage)
    {
        // [แก้ไข] ตรวจสอบ path ให้ถูกต้องก่อนลบไฟล์
        if ($carouselImage->path && Storage::disk('public')->exists($carouselImage->path)) {
            Storage::disk('public')->delete($carouselImage->path);
        }

        // ลบข้อมูลออกจาก database
        $carouselImage->delete();

        return redirect()->back()->with('success', 'ลบรูปภาพสไลด์โชว์สำเร็จ!');
    }
}

