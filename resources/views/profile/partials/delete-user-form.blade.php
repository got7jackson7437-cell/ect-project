{{--
|--------------------------------------------------------------------------
| Delete User Form Partial (Enhanced Version - Thai)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [แปล] แปลข้อความทั้งหมดเป็นภาษาไทย
| 2. [ดีไซน์] ปรับ Header เป็นสีแดง (Danger)
| 3. [ดีไซน์] ปรับปุ่มหลัก "ลบบัญชี" ให้ชัดเจน
| 4. [ดีไซน์] ปรับ Modal:
|    - แปลข้อความ
|    - Input Focus Ring สีแดง
|    - ปรับปุ่ม "ยกเลิก" และ "ลบบัญชี"
|
--}}
<section class="space-y-6">
    <header>
        {{-- [อัปเดต] ใช้สีแดง + แปล --}}
        <h2 class="text-lg font-medium text-red-700 dark:text-red-400">
            {{ __('ลบบัญชี') }}
        </h2>

        {{-- [อัปเดต] แปล --}}
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('เมื่อบัญชีของคุณถูกลบ ทรัพยากรและข้อมูลทั้งหมดจะถูกลบอย่างถาวร ก่อนลบบัญชี โปรดดาวน์โหลดข้อมูลหรือข้อมูลใดๆ ที่คุณต้องการเก็บไว้') }}
        </p>
    </header>

    {{-- [อัปเดต] ปรับปรุงปุ่มหลัก "ลบบัญชี" --}}
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center justify-center px-5 py-2 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
        {{ __('ลบบัญชี') }}
    </x-danger-button>

    {{-- Modal ยืนยันการลบ --}}
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg">
            @csrf
            @method('delete')

            {{-- [อัปเดต] แปล + ใช้สีแดง --}}
            <h2 class="text-lg font-medium text-red-700 dark:text-red-400">
                {{ __('คุณแน่ใจหรือไม่ว่าต้องการลบบัญชีของคุณ?') }}
            </h2>

            {{-- [อัปเดต] แปล --}}
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                {{ __('เมื่อบัญชีของคุณถูกลบ ทรัพยากรและข้อมูลทั้งหมดจะถูกลบอย่างถาวร กรุณาป้อนรหัสผ่านของคุณเพื่อยืนยันว่าคุณต้องการลบบัญชีของคุณอย่างถาวร') }}
            </p>

            <div class="mt-6">
                {{-- [อัปเดต] แปล Label (สำหรับ Screen Reader) --}}
                <x-input-label for="password" value="{{ __('รหัสผ่าน') }}" class="sr-only" />

                {{-- [อัปเดต] ปรับ Focus Ring สีแดง + แปล Placeholder --}}
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full focus:border-red-500 focus:ring-red-500"
                    placeholder="{{ __('รหัสผ่าน') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                {{-- [อัปเดต] ปรับปุ่ม "ยกเลิก" --}}
                <x-secondary-button x-on:click="$dispatch('close')" class="dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-500 dark:focus:ring-offset-gray-800">
                    {{ __('ยกเลิก') }}
                </x-secondary-button>

                {{-- ปุ่มยืนยัน "ลบบัญชี" (คงเดิม) --}}
                <x-danger-button class="ms-3 inline-flex items-center shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                       <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                     </svg>
                    {{ __('ลบบัญชี') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
