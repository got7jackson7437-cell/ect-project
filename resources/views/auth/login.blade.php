{{--
|--------------------------------------------------------------------------
| Login View (Cleaned Logo Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [แก้ไข] เอา <x-application-logo> ที่อยู่ *ใน* กรอบฟอร์มออก
| 2. [ดีไซน์] คง Layout และสีสันตามธีมเขียว
| 3. [UX] คงลิงก์ "สมัครสมาชิก"
|
--}}
<x-guest-layout> {{-- Guest Layout จะแสดง Logo ด้านบนสุด --}}

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- [แก้ไข] ลบ div ที่ครอบ logo ออก, ปรับปรุง style ของ card --}}
    <div class="w-full sm:max-w-md px-6 py-8 bg-white dark:bg-gray-800 shadow-xl overflow-hidden sm:rounded-lg border dark:border-gray-700">

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('อีเมล')" />
                <x-text-input id="email" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('รหัสผ่าน')" />
                <x-text-input id="password" class="block mt-1 w-full focus:border-green-500 focus:ring-green-500 dark:bg-gray-900 dark:border-gray-700 dark:focus:border-green-600 dark:focus:ring-green-600"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-green-600 shadow-sm focus:ring-green-500 dark:focus:ring-green-600 dark:focus:ring-offset-gray-800" name="remember">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('จำฉันไว้ในระบบ') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-green-700 dark:hover:text-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                        {{ __('ลืมรหัสผ่าน?') }}
                    </a>
                @endif

                <button type="submit" class="ms-4 inline-flex items-center justify-center px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    {{ __('เข้าสู่ระบบ') }}
                </button>
            </div>

             {{-- ลิงก์สมัครสมาชิก --}}
             @if (Route::has('register'))
                <div class="text-center mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ __('ยังไม่มีบัญชี?') }}
                        <a href="{{ route('register') }}" class="font-medium text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 underline underline-offset-2 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800">
                             {{ __('สมัครสมาชิก') }}
                        </a>
                    </p>
                </div>
            @endif
        </form>
    </div>
</x-guest-layout>

