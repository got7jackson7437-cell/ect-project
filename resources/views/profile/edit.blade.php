{{--
|--------------------------------------------------------------------------
| Profile Edit View (Enhanced Version - Thai)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ปรับ Header Title เป็นสีเขียว + แปลเป็น "โปรไฟล์"
| 2. [ดีไซน์] เปลี่ยนพื้นหลังเป็น Gradient สีเขียวอ่อน
| 3. [แอนิเมชั่น] เพิ่ม Staggered Fade-in ให้กับแต่ละ Section
|
--}}
<x-app-layout>
    {{-- 
      หมายเหตุ: หน้านี้ใช้ Alpine.js สำหรับแอนิเมชั่น
      โปรดตรวจสอบว่าได้ติดตั้งใน <head> ของ app.blade.php แล้ว
      <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    --}}

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{-- [อัปเดต] ใช้สีธีม + แปลไทย --}}
            <span class="text-green-800 dark:text-green-300 font-bold">{{ __('โปรไฟล์') }}</span>
        </h2>
    </x-slot>

    {{-- [อัปเดต] เปลี่ยนพื้นหลัง + เพิ่ม x-data --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800"
         x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)">
         
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Section 1: Update Profile Info --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                <div class="max-w-xl">
                    {{-- เนื้อหาฟอร์มมาจากไฟล์ย่อย --}}
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Section 2: Update Password --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                <div class="max-w-xl">
                    {{-- เนื้อหาฟอร์มมาจากไฟล์ย่อย --}}
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Section 3: Delete Account --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                <div class="max-w-xl">
                     {{-- เนื้อหาฟอร์มมาจากไฟล์ย่อย --}}
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

