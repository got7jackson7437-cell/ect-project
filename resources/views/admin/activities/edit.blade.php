{{--
|--------------------------------------------------------------------------
| Admin Edit Activity View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ใช้ Layout, สี, และแอนิเมชั่นทั้งหมดเหมือนหน้า "สร้างกิจกรรม"
| 2. [ใหม่] ติดตั้ง Flatpickr.js (Modern Date/Time Picker)
| 3. [แก้ไข] ปรับโค้ดใน :value="" ของ <x-text-input>
|    เพื่อให้ดึงข้อมูลเดิม ($activity->...) มาแสดงใน Flatpickr ได้ถูกต้อง
|    (เปลี่ยน .format('Y-m-d\TH:i') เป็น .format('Y-m-d H:i'))
|
--}}
<x-app-layout>

    {{-- 
      [ใหม่] 1. เพิ่ม CSS ของ Flatpickr (ธีมสีเขียว)
      (ถ้าเป็นไปได้ ควรย้าย <link> นี้ไปไว้ใน <head> ของ app.blade.php) 
    --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_green.css">

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <span class="text-green-800 dark:text-green-300 font-bold">{{ __('แก้ไขกิจกรรม: ') }} {{ $activity->name }}</span>
            </h2>
            
            {{-- [ใหม่] เพิ่มปุ่ม "ย้อนกลับ" --}}
            <a href="{{ route('admin.activities.index') }}" 
               class="inline-flex items-center text-gray-700 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400 font-semibold text-sm transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                กลับไปหน้าจัดการ
            </a>
        </div>
    </x-slot>

    {{-- [อัปเดต] เปลี่ยนพื้นหลังเป็น Gradient --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8"> {{-- [อัปเดต] ปรับความกว้างฟอร์ม (max-w-4xl) --}}
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                 
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">

                    <!-- [อัปเดต] ปรับปรุงกล่อง Error -->
                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 dark:bg-red-700/50 border-l-4 border-red-500 text-red-700 dark:text-red-200 px-6 py-4 rounded-r-lg" role="alert">
                            <div class="flex">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <strong class="font-bold text-lg">เกิดข้อผิดพลาด!</strong>
                                    <ul class="mt-2 list-disc list-inside text-sm">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.activities.update', $activity) }}">
                        @csrf
                        @method('PATCH')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('ชื่อกิจกรรม')" />
                            {{-- [อัปเดต] เปลี่ยนสี Focus --}}
                            <x-text-input id="name" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="text" name="name" :value="old('name', $activity->name)" required autofocus />
                        </div>

                        <!-- Description -->
                        <div class="mt-6">
                            <x-input-label for="description" :value="__('รายละเอียด')" />
                            {{-- [อัปเดต] เปลี่ยนสี Focus --}}
                            <textarea id="description" name="description" rows="5" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-green-500 dark:focus:border-green-600 focus:ring-green-500 dark:focus:ring-green-600 rounded-md shadow-sm">{{ old('description', $activity->description) }}</textarea>
                        </div>

                        <!-- Location -->
                        <div class="mt-6">
                            <x-input-label for="location" :value="__('สถานที่')" />
                            <x-text-input id="location" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="text" name="location" :value="old('location', $activity->location)" required />
                        </div>

                        {{-- [อัปเดต] จัด Layout ใหม่เป็น 2 คอลัมน์ --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <!-- Registration Start -->
                            <div>
                                <x-input-label for="registration_start" :value="__('วัน-เวลาเปิดรับสมัคร (ถ้ามี)')" />
                                {{-- 
                                  [อัปเดต] เปลี่ยน type="text" และ format('Y-m-d H:i') 
                                  (จำเป็นสำหรับ Flatpickr)
                                --}}
                                <x-text-input id="registration_start" class="flatpickr-datetime block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="text" name="registration_start" 
                                              :value="old('registration_start', $activity->registration_start ? \Carbon\Carbon::parse($activity->registration_start)->format('Y-m-d H:i') : '')" 
                                              placeholder="คลิกเพื่อเลือกเวลา..." />
                            </div>

                            <!-- Registration Deadline -->
                            <div>
                                <x-input-label for="registration_deadline" :value="__('วันสิ้นสุดการรับสมัคร (ถ้ามี)')" />
                                <x-text-input id="registration_deadline" class="flatpickr-datetime block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="text" name="registration_deadline" 
                                              :value="old('registration_deadline', $activity->registration_deadline ? \Carbon\Carbon::parse($activity->registration_deadline)->format('Y-m-d H:i') : '')" 
                                              placeholder="คลิกเพื่อเลือกเวลา..." />
                            </div>

                            <!-- Activity Date (start_datetime) -->
                            <div>
                                <x-input-label for="start_datetime" :value="__('วันจัดกิจกรรม')" />
                                <x-text-input id="start_datetime" class="flatpickr-datetime block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="text" name="start_datetime" 
                                              :value="old('start_datetime', \Carbon\Carbon::parse($activity->start_datetime)->format('Y-m-d H:i'))" 
                                              required 
                                              placeholder="คลิกเพื่อเลือกเวลา..." />
                            </div>

                            <!-- Activity Hours -->
                            <div>
                                <x-input-label for="activity_hours" :value="__('ชั่วโมงที่ได้รับ')" />
                                <x-text-input id="activity_hours" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500" 
                                              type="number" 
                                              name="activity_hours" 
                                              :value="old('activity_hours', $activity->activity_hours)" 
                                              required 
                                              placeholder="เช่น 3"
                                              min="0" step="0.5" />
                            </div>
                        
                            <!-- Max Participants -->
                            <div>
                                <x-input-label for="max_participants" :value="__('จำนวนผู้เข้าร่วม (เว้นว่าง = ไม่จำกัด)')" />
                                <x-text-input id="max_participants" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="number" name="max_participants" :value="old('max_participants', $activity->max_participants)" min="0" />
                            </div>

                            <!-- Max Staff -->
                            <div>
                                <x-input-label for="max_staff" :value="__('จำนวนสตาฟ (เว้นว่าง = ไม่จำกัด)')" />
                                <x-text-input id="max_staff" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500" type="number" name="max_staff" :value="old('max_staff', $activity->max_staff)" min="0" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                            {{-- ลบปุ่ม "ยกเลิก" (ย้ายไปไว้ข้างบนแล้ว) --}}
                            
                            {{-- [อัปเดต] เปลี่ยนสีปุ่ม "อัปเดต" เป็นสีเขียว + ไอคอน --}}
                            <button type="submit" class="ms-4 inline-flex items-center justify-center px-6 py-3 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                {{ __('อัปเดตกิจกรรม') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 
      [ใหม่] 2. เพิ่ม JS ของ Flatpickr และ Locale ภาษาไทย
      (ถ้าเป็นไปได้ ควรสย้าย 2 บรรทัดแรกไปไว้ท้าย <body> ใน app.blade.php) 
    --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/th.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ตั้งค่าภาษาไทยให้ Flatpickr
            flatpickr.localize(flatpickr.l10ns.th);

            // เลือก Input ทั้งหมดที่มี class 'flatpickr-datetime'
            flatpickr(".flatpickr-datetime", {
                enableTime: true,        // เปิดให้เลือกเวลา
                time_24hr: true,         // ใช้ระบบเวลา 24 ชั่วโมง
                dateFormat: "Y-m-d H:i", // Format ที่ส่งไปให้ Backend (Laravel)
                
                // --- นี่คือส่วนที่ทำให้สวยงามและใช้งานง่าย ---
                altInput: true,          // สร้าง Input ที่ 2 (ที่แสดงให้ผู้ใช้เห็น)
                altFormat: "j F Y เวลา H:i", // Format ที่แสดงให้ผู้ใช้ (เช่น 23 ตุลาคม 2568 เวลา 14:30)
            });
        });
    </script>
</x-app-layout>
