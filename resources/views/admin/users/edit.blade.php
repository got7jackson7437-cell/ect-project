{{--
|--------------------------------------------------------------------------
| Admin Edit User View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ปรับ Layout โดยรวมให้เข้าธีม (พื้นหลัง Gradient, Header สีเขียว)
| 2. [ดีไซน์] จัดฟอร์มให้อยู่กึ่งกลาง (max-w-2xl)
| 3. [ดีไซน์] ปรับปรุง <select> และปุ่ม "บันทึก" ให้เป็นสีเขียว
| 4. [UX] เพิ่มปุ่ม "ย้อนกลับ" ที่ Header และ "ยกเลิก" ที่ Footer
| 5. [แก้ไข] เปลี่ยน 'member' เป็น 'user' เพื่อให้ตรงกับ Logic ของหน้า Index
|
--}}

<x-app-layout>
    <x-slot name="header">
        {{-- [อัปเดต] เพิ่มปุ่มย้อนกลับ และปรับดีไซน์ Title --}}
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <span class="text-green-800 dark:text-green-300 font-bold">{{ __('แก้ไขสิทธิ์ของ: ') }} {{ $user->name }}</span>
            </h2>
            
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center text-gray-700 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400 font-semibold text-sm transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                กลับไปหน้าจัดการสมาชิก
            </a>
        </div>
    </x-slot>

    {{-- [อัปเดต] เปลี่ยนพื้นหลังเป็น Gradient --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800"
         x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)">
         
        {{-- [อัปเดต] 2. จัดฟอร์มให้อยู่กึ่งกลาง (max-w-2xl) --}}
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                 
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="role" :value="__('สิทธิ์ (Role)')" />
                            {{-- [อัปเดต] 3. ปรับ Focus Ring สีเขียว --}}
                            <select name="role" id="role" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-green-500 dark:focus:border-green-600 focus:ring-green-500 dark:focus:ring-green-600 rounded-md shadow-sm">
                                {{-- [อัปเดต] 5. เปลี่ยน 'member' เป็น 'user' และแปลไทย --}}
                                <option value="user" @selected(old('role', $user->role) == 'user')>User (สมาชิกทั่วไป)</option>
                                <option value="staff" @selected(old('role', $user->role) == 'staff')>Staff (สตาฟ)</option>
                                <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin (ผู้ดูแลระบบ)</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('role')" />
                        </div>

                        {{-- [อัปเดต] 3. เปลี่ยนปุ่ม "บันทึก" เป็นสีเขียว และ 4. เพิ่มปุ่ม "ยกเลิก" --}}
                        <div class="flex items-center justify-end gap-4 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800">
                                {{ __('ยกเลิก') }}
                            </a>
                            
                            <button type="submit" class="ms-4 inline-flex items-center justify-center px-6 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                {{ __('บันทึก') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
