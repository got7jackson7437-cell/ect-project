{{--
|--------------------------------------------------------------------------
| Navigation Layout (Corrected & Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [แก้ไข] เปลี่ยน route 'registrations.index' กลับไปเป็น 'registrations.history' ตามโค้ดต้นฉบับ
| 2. [แก้ไข] รวม Admin Links กลับเข้าไปใน div หลักเพื่อให้แสดงผลถูกต้อง
| 3. [ดีไซน์] ปรับ Background เป็น Gradient เขียวเข้ม
| 4. [ดีไซน์] เพิ่มเงา (Shadow) ให้ Navbar ดูมีมิติ
| 5. [UX] เพิ่มไอคอน (Heroicons) ให้กับลิงก์หลัก และลิงก์ใน Dropdown
| 6. [ดีไซน์] ปรับปรุงสไตล์ Dropdown Menu ให้สวยงามขึ้น
| 7. [ดีไซน์] ปรับปรุงเมนู Hamburger (จอเล็ก) ให้เข้าธีม
| 8. [แปล] แปลข้อความต่างๆ เป็นภาษาไทย
|
--}}
<nav x-data="{ open: false }" class="bg-gradient-to-r from-green-800 to-green-900 dark:from-gray-800 dark:to-gray-900 border-b border-green-700 dark:border-gray-700 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        {{-- ใช้ Logo Component ของคุณ --}}
                        <x-application-logo class="block h-9 w-auto fill-current text-white dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    {{-- หน้าแรก --}}
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-green-200 focus:text-green-200">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        {{ __('หน้าแรก') }}
                    </x-nav-link>
                    {{-- ลงทะเบียนกิจกรรม --}}
                    {{-- [แก้ไข] ใช้ activities.* สำหรับ active state --}}
                    <x-nav-link :href="route('activities.index')" :active="request()->routeIs('activities.*')" class="text-white hover:text-green-200 focus:text-green-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        {{ __('ลงทะเบียนกิจกรรม') }}
                    </x-nav-link>
                     {{-- ประวัติการลงทะเบียน --}}
                     {{-- [แก้ไข] ใช้ registrations.history --}}
                    <x-nav-link :href="route('registrations.history')" :active="request()->routeIs('registrations.history')" class="text-white hover:text-green-200 focus:text-green-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        {{ __('ประวัติการลงทะเบียน') }}
                    </x-nav-link>

                    {{-- Admin/Staff Links --}}
                    {{-- [แก้ไข] ย้าย @if มาไว้ข้างนอก และลบ div ที่ซ้ำซ้อนออก --}}
                    @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
                        {{-- จัดการกิจกรรม --}}
                        <x-nav-link :href="route('admin.activities.index')" :active="request()->routeIs('admin.activities.*')" class="text-white hover:text-green-200 focus:text-green-200">
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            {{ __('จัดการกิจกรรม') }}
                        </x-nav-link>
                        {{-- จัดการสมาชิก (Admin only) --}}
                        @if(Auth::user()->role == 'admin') {{-- เช็คสิทธิ์ Admin ตรงนี้ --}}
                             <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="text-white hover:text-green-200 focus:text-green-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1.5a4.5 4.5 0 014.5-4.5h3a4.5 4.5 0 014.5 4.5V21zm-1.5-4.5a3 3 0 00-3-3h-3a3 3 0 00-3 3V17H12v-1.5zM17.5 11.5a3.5 3.5 0 110-7 3.5 3.5 0 010 7z" /></svg>
                                {{ __('จัดการสมาชิก') }}
                            </x-nav-link>
                        @endif
                         {{-- เช็คชื่อเข้างาน --}}
                        <x-nav-link :href="route('admin.checkin.index')" :active="request()->routeIs('admin.checkin.*')" class="text-white hover:text-green-200 focus:text-green-200">
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ __('เช็คชื่อเข้างาน') }}
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        {{-- [อัปเดต] ปรับปรุงปุ่ม Dropdown --}}
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white dark:text-gray-400 bg-green-700 dark:bg-gray-800 hover:text-green-100 dark:hover:text-gray-300 focus:outline-none focus:bg-green-600 dark:focus:bg-gray-700 transition ease-in-out duration-150">
                            {{-- ไอคอน User + ชื่อ --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    {{-- [อัปเดต] ปรับสไตล์ Dropdown --}}
                    <x-slot name="content">
                         {{-- ลิงก์โปรไฟล์ --}}
                         {{-- [แปล] --}}
                        <x-dropdown-link :href="route('profile.edit')" class="dark:hover:bg-gray-700">
                             {{-- ไอคอน Profile --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 inline-block text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            {{ __('โปรไฟล์') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="text-red-600 dark:text-red-400 dark:hover:bg-red-700/30">
                                {{-- ไอคอน Log Out --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                {{-- [แปล] --}}
                                {{ __('ออกจากระบบ') }} 
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                 {{-- [อัปเดต] ปรับสี Hamburger --}}
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-green-300 dark:text-gray-500 hover:text-white dark:hover:text-gray-400 hover:bg-green-700 dark:hover:bg-gray-900 focus:outline-none focus:bg-green-700 dark:focus:bg-gray-900 focus:text-white dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
     {{-- [อัปเดต] ปรับสไตล์ Responsive Menu --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gradient-to-r from-green-800 to-green-900 dark:from-gray-800 dark:to-gray-900 border-t border-green-700 dark:border-gray-700">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                {{ __('หน้าแรก') }}
            </x-responsive-nav-link>
             {{-- [แก้ไข] ใช้ activities.* --}}
            <x-responsive-nav-link :href="route('activities.index')" :active="request()->routeIs('activities.*')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                {{ __('ลงทะเบียนกิจกรรม') }}
            </x-responsive-nav-link>
             {{-- [แก้ไข] ใช้ registrations.history --}}
            <x-responsive-nav-link :href="route('registrations.history')" :active="request()->routeIs('registrations.history')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                {{ __('ประวัติการลงทะเบียน') }}
            </x-responsive-nav-link>
        </div>

        {{-- [แก้ไข] ย้าย @if มาไว้ข้างนอก --}}
        @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
            <div class="pt-4 pb-3 border-t border-green-600 dark:border-gray-600">
                 <div class="px-4 mb-2">
                     <div class="font-medium text-base text-green-200 dark:text-gray-200">เมนูเจ้าหน้าที่</div>
                 </div>
                 <div class="space-y-1">
                    <x-responsive-nav-link :href="route('admin.activities.index')" :active="request()->routeIs('admin.activities.*')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                        {{ __('จัดการกิจกรรม') }}
                    </x-responsive-nav-link>
                    @if(Auth::user()->role == 'admin') {{-- เช็คสิทธิ์ Admin --}}
                        <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                            {{ __('จัดการสมาชิก') }}
                        </x-responsive-nav-link>
                    @endif
                    <x-responsive-nav-link :href="route('admin.checkin.index')" :active="request()->routeIs('admin.checkin.*')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                        {{ __('เช็คชื่อเข้างาน') }}
                    </x-responsive-nav-link>
                 </div>
            </div>
        @endif

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-green-600 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-white dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-green-300 dark:text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                 {{-- [แปล] --}}
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white hover:bg-green-700 focus:bg-green-700 focus:text-green-100">
                    {{ __('โปรไฟล์') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-red-300 hover:bg-red-700/30 focus:bg-red-700/30 focus:text-red-100">
                        {{-- [แปล] --}}
                        {{ __('ออกจากระบบ') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

