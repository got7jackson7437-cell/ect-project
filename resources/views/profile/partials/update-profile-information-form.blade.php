{{--
|--------------------------------------------------------------------------
| Update Profile Information Form Partial (Enhanced Version - Thai)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [แปล] แปลข้อความทั้งหมดเป็นภาษาไทย
| 2. [ดีไซน์] ปรับ Header และคำอธิบายให้เข้าธีม
| 3. [ดีไซน์] ปรับ Input Focus Ring เป็นสีเขียว
| 4. [ดีไซน์] ปรับปรุงปุ่ม "บันทึก" เป็นสีเขียว + ไอคอน
| 5. [ดีไซน์] ปรับปรุงส่วนแสดงสถานะอีเมล (ยังไม่ยืนยัน / ส่งลิงก์แล้ว)
|
--}}
<section>
    <header>
        {{-- [อัปเดต] ใช้สีธีม + แปล --}}
        <h2 class="text-lg font-medium text-green-800 dark:text-green-300">
            {{ __('ข้อมูลโปรไฟล์') }}
        </h2>

        {{-- [อัปเดต] แปล --}}
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('อัปเดตข้อมูลโปรไฟล์และที่อยู่อีเมลของคุณ') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            {{-- [อัปเดต] แปล --}}
            <x-input-label for="name" :value="__('ชื่อ')" />
            {{-- [อัปเดต] ปรับ Focus Ring --}}
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full focus:border-green-500 focus:ring-green-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
             {{-- [อัปเดต] แปล --}}
            <x-input-label for="email" :value="__('อีเมล')" />
             {{-- [อัปเดต] ปรับ Focus Ring --}}
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full focus:border-green-500 focus:ring-green-500" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                {{-- [อัปเดต] ปรับปรุงส่วนแสดงสถานะอีเมล --}}
                <div class="mt-3 p-4 bg-yellow-50 dark:bg-yellow-700/30 border border-yellow-300 dark:border-yellow-600 rounded-md">
                    <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                        {{ __('ที่อยู่อีเมลของคุณยังไม่ได้รับการยืนยัน') }}

                        <button form="send-verification" class="underline text-sm text-yellow-600 dark:text-yellow-400 hover:text-yellow-900 dark:hover:text-yellow-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 dark:focus:ring-offset-gray-800 ml-1">
                            {{ __('คลิกที่นี่เพื่อส่งอีเมลยืนยันอีกครั้ง') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('ลิงก์ยืนยันใหม่ได้ถูกส่งไปยังที่อยู่อีเมลของคุณแล้ว') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
             {{-- [อัปเดต] ปรับปรุงปุ่ม "บันทึก" --}}
            <button type="submit" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                {{ __('บันทึก') }}
            </button>

            {{-- ข้อความ "Saved." --}}
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm text-green-600 dark:text-green-400"
                >{{ __('บันทึกแล้ว') }}</p>
            @endif
        </div>
    </form>
</section>
