{{--
|--------------------------------------------------------------------------
| Forgot Password View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ใช้ <x-guest-layout> และปรับสไตล์ Card ให้เหมือนหน้า Login
| 2. [ดีไซน์] ปรับ Input Focus Ring เป็นสีเขียว
| 3. [ดีไซน์] ปรับปรุงปุ่ม "ส่งลิงก์..." เป็นสีเขียว + ไอคอน
| 4. [แปล] แปลข้อความ Labels, Button, และคำอธิบาย
| 5. [UX] เพิ่มลิงก์ "กลับไปหน้าเข้าสู่ระบบ"
|
--}}
<x-guest-layout> {{-- ใช้ Guest Layout สำหรับพื้นหลัง, โลโก้, และการจัดกลาง --}}

    <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-gray-800 shadow-xl overflow-hidden sm:rounded-lg border dark:border-gray-700">

        {{-- [แปล] + [ปรับปรุง] คำอธิบาย --}}
        <div class="mb-6 text-sm text-gray-600 dark:text-gray-400 text-center border-b dark:border-gray-700 pb-4">
            {{ __('ลืมรหัสผ่านใช่ไหม? ไม่มีปัญหา เพียงแจ้งที่อยู่อีเมลของคุณ แล้วเราจะส่งลิงก์รีเซ็ตรหัสผ่านไปให้ทางอีเมล ซึ่งจะช่วยให้คุณสามารถเลือกรหัสผ่านใหม่ได้') }}
        </div>

        <!-- Session Status (แสดงเมื่อส่งอีเมลสำเร็จ) -->
        <x-auth-session-status class="mb-4 p-4 bg-green-100 dark:bg-green-700/50 text-green-700 dark:text-green-200 border border-green-300 dark:border-green-600 rounded-md" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                {{-- [แปล] --}}
                <x-input-label for="email" :value="__('อีเมล')" />
                {{-- [ปรับปรุง] Focus Ring สีเขียว --}}
                <x-text-input id="email" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                {{-- [ใหม่] 5. เพิ่มลิงก์กลับไปหน้า Login --}}
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-green-700 dark:hover:text-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                    {{ __('กลับไปหน้าเข้าสู่ระบบ') }}
                </a>

                 {{-- [ปรับปรุง] ปุ่มสีเขียว + ไอคอน + แปล --}}
                <button type="submit" class="ms-4 inline-flex items-center justify-center px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                    {{ __('ส่งลิงก์รีเซ็ตรหัสผ่าน') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
