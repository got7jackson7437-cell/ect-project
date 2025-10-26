{{--
|--------------------------------------------------------------------------
| Reset Password View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ใช้ <x-guest-layout> และปรับสไตล์ Card ให้เหมือนหน้า Login
| 2. [ดีไซน์] ปรับ Input Focus Ring เป็นสีเขียว
| 3. [ดีไซน์] ปรับปรุงปุ่ม "ตั้งรหัสผ่านใหม่" เป็นสีเขียว + ไอคอน
| 4. [แปล] แปลข้อความ Labels และ Button
|
--}}
<x-guest-layout> {{-- ใช้ Guest Layout สำหรับพื้นหลัง, โลโก้, และการจัดกลาง --}}

    <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-gray-800 shadow-xl overflow-hidden sm:rounded-lg border dark:border-gray-700">
        
        {{-- เพิ่ม Title หรือคำอธิบายเล็กน้อย (ถ้าต้องการ) --}}
        <h2 class="text-xl font-bold text-center text-gray-800 dark:text-gray-200 mb-6">{{ __('ตั้งรหัสผ่านใหม่') }}</h2>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                {{-- [แปล] --}}
                <x-input-label for="email" :value="__('อีเมล')" /> 
                {{-- [ปรับปรุง] Focus Ring สีเขียว --}}
                <x-text-input id="email" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="password" :value="__('รหัสผ่านใหม่')" />
                {{-- [ปรับปรุง] Focus Ring สีเขียว --}}
                <x-text-input id="password" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                 {{-- [แปล] --}}
                <x-input-label for="password_confirmation" :value="__('ยืนยันรหัสผ่านใหม่')" />
                {{-- [ปรับปรุง] Focus Ring สีเขียว --}}
                <x-text-input id="password_confirmation" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-200 dark:border-gray-700"> 
                 {{-- [ปรับปรุง] ปุ่มสีเขียว + ไอคอน + แปล --}}
                <button type="submit" class="inline-flex items-center justify-center w-full px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                    {{ __('ตั้งรหัสผ่านใหม่') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
