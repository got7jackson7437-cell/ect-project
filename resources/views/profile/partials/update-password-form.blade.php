{{--
|--------------------------------------------------------------------------
| Update Password Form Partial (Enhanced Version - Thai)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [แปล] แปลข้อความทั้งหมดเป็นภาษาไทย
| 2. [ดีไซน์] ปรับ Header และคำอธิบายให้เข้าธีม
| 3. [ดีไซน์] ปรับ Input Focus Ring เป็นสีเขียว
| 4. [ดีไซน์] ปรับปรุงปุ่ม "บันทึก" เป็นสีเขียว + ไอคอน "ล็อค"
| 5. [ดีไซน์] ปรับปรุงข้อความ "บันทึกแล้ว"
|
--}}
<section>
    <header>
        {{-- [อัปเดต] ใช้สีธีม + แปล --}}
        <h2 class="text-lg font-medium text-green-800 dark:text-green-300">
            {{ __('อัปเดตรหัสผ่าน') }}
        </h2>

        {{-- [อัปเดต] แปล --}}
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('ตรวจสอบให้แน่ใจว่าบัญชีของคุณใช้รหัสผ่านที่ยาวและสุ่ม เพื่อความปลอดภัย') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
             {{-- [อัปเดต] แปล --}}
            <x-input-label for="update_password_current_password" :value="__('รหัสผ่านปัจจุบัน')" />
            {{-- [อัปเดต] ปรับ Focus Ring --}}
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full focus:border-green-500 focus:ring-green-500" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
             {{-- [อัปเดต] แปล --}}
            <x-input-label for="update_password_password" :value="__('รหัสผ่านใหม่')" />
             {{-- [อัปเดต] ปรับ Focus Ring --}}
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full focus:border-green-500 focus:ring-green-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
             {{-- [อัปเดต] แปล --}}
            <x-input-label for="update_password_password_confirmation" :value="__('ยืนยันรหัสผ่านใหม่')" />
             {{-- [อัปเดต] ปรับ Focus Ring --}}
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full focus:border-green-500 focus:ring-green-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
             {{-- [อัปเดต] ปรับปรุงปุ่ม "บันทึก" --}}
            <button type="submit" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                {{-- ไอคอนล็อค --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                {{ __('บันทึก') }}
            </button>


            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    {{-- [อัปเดต] แปล + ใช้สีเขียว --}}
                    class="text-sm text-green-600 dark:text-green-400" 
                >{{ __('บันทึกแล้ว') }}</p>
            @endif
        </div>
    </form>
</section>
