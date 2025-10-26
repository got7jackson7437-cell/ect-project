{{--
|--------------------------------------------------------------------------
| Register View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ใช้ <x-guest-layout> และปรับสไตล์ Card ให้เหมือนหน้า Login
| 2. [ดีไซน์] ปรับ Input Focus Ring เป็นสีเขียว
| 3. [ดีไซน์] ปรับปรุงปุ่ม "สมัครสมาชิก" เป็นสีเขียว + ไอคอน
| 4. [ดีไซน์] ปรับปรุงสไตล์ลิงก์ "เป็นสมาชิกอยู่แล้ว?"
| 5. [แปล] แปลข้อความ Labels, Button, และ Link
|
--}}
<x-guest-layout> {{-- ใช้ Guest Layout สำหรับพื้นหลัง, โลโก้, และการจัดกลาง --}}

    <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-gray-800 shadow-xl overflow-hidden sm:rounded-lg border dark:border-gray-700">
        
        {{-- เพิ่ม Title หรือคำอธิบาย (ถ้าต้องการ) --}}
         <h2 class="text-xl font-bold text-center text-gray-800 dark:text-gray-200 mb-6">{{ __('สร้างบัญชีใหม่') }}</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                {{-- [แปล] --}}
                <x-input-label for="name" :value="__('ชื่อ-สกุล')" />
                {{-- [ปรับปรุง] Focus Ring สีเขียว --}}
                <x-text-input id="name" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Student ID -->
            <div class="mt-4">
                {{-- [แปล] --}}
                <x-input-label for="student_id" :value="__('รหัสนักศึกษา')" />
                <x-text-input id="student_id" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="text" name="student_id" :value="old('student_id')" required />
                <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
            </div>

            <!-- Faculty -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="faculty" :value="__('คณะ')" />
                <x-text-input id="faculty" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="text" name="faculty" :value="old('faculty')" required />
                <x-input-error :messages="$errors->get('faculty')" class="mt-2" />
            </div>

            <!-- Major -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="major" :value="__('สาขาวิชา')" />
                <x-text-input id="major" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="text" name="major" :value="old('major')" required />
                <x-input-error :messages="$errors->get('major')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="email" :value="__('อีเมล')" />
                <x-text-input id="email" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="password" :value="__('รหัสผ่าน')" />
                <x-text-input id="password" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="password_confirmation" :value="__('ยืนยันรหัสผ่าน')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                {{-- [ปรับปรุง] สไตล์ลิงก์ + แปล --}}
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-green-700 dark:hover:text-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                    {{ __('เป็นสมาชิกอยู่แล้ว?') }}
                </a>

                 {{-- [ปรับปรุง] ปุ่มสีเขียว + ไอคอน + แปล --}}
                <button type="submit" class="ms-4 inline-flex items-center justify-center px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    {{ __('สมัครสมาชิก') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
