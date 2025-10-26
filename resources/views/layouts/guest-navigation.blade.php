{{-- Navigation Bar สำหรับ Guest --}}
<nav x-data="{ open: false }" class="bg-gradient-to-r from-green-800 to-green-900 dark:from-gray-800 dark:to-gray-900 border-b border-green-700 dark:border-gray-700 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    {{-- [แก้ไข] เปลี่ยน route เป็น welcome หรือ / --}}
                    <a href="{{ url('/') }}"> 
                        <x-application-logo class="block h-9 w-auto fill-current text-white dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links (เปลี่ยนเป็น button และเพิ่ม id) -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    {{-- หน้าแรก (Guest) - ทำให้เป็นแค่ข้อความ เพราะอยู่หน้าแรกแล้ว --}}
                    <span class="inline-flex items-center px-1 pt-1 border-b-2 border-green-400 text-sm font-medium leading-5 text-white focus:outline-none focus:border-green-700 transition duration-150 ease-in-out">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        {{ __('หน้าแรก') }}
                    </span>
                    {{-- ลงทะเบียนกิจกรรม (Guest) - เปลี่ยนเป็น button และเพิ่ม id --}}
                    <button id="nav-activities-guest" type="button" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-white hover:text-green-200 hover:border-green-300 focus:outline-none focus:text-green-200 focus:border-green-300 transition duration-150 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        {{ __('ลงทะเบียนกิจกรรม') }}
                    </button>
                     {{-- ประวัติการลงทะเบียน (Guest) - เปลี่ยนเป็น button และเพิ่ม id --}}
                     <button id="nav-history-guest" type="button" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-white hover:text-green-200 hover:border-green-300 focus:outline-none focus:text-green-200 focus:border-green-300 transition duration-150 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        {{ __('ประวัติการลงทะเบียน') }}
                    </button>
                    {{-- ไม่มีเมนู Admin/Staff สำหรับ Guest --}}
                </div>
            </div>

            <!-- Login / Register Buttons (แทนที่ Dropdown) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-green-200 bg-green-700 hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition ease-in-out duration-150 shadow-md hover:shadow-lg transform hover:scale-105">
                        {{ __('เข้าสู่ระบบ') }}
                    </a>
                    @if (Route::has('register'))
                         <a href="{{ route('register') }}" class="ms-4 inline-flex items-center px-4 py-2 border border-green-300 text-sm font-medium rounded-md text-white bg-transparent hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition ease-in-out duration-150 transform hover:scale-105">
                            {{ __('สมัครสมาชิก') }}
                        </a>
                    @endif
                @endif
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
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
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gradient-to-r from-green-800 to-green-900 dark:from-gray-800 dark:to-gray-900 border-t border-green-700 dark:border-gray-700">
        <div class="pt-2 pb-3 space-y-1">
             {{-- หน้าแรก (Responsive) --}}
             <span class="block w-full ps-3 pe-4 py-2 border-l-4 border-green-400 text-start text-base font-medium text-white bg-green-700 focus:outline-none focus:border-green-700 transition duration-150 ease-in-out">
                {{ __('หน้าแรก') }}
            </span>
            {{-- ลงทะเบียนกิจกรรม (Responsive) - เปลี่ยนเป็น button และเพิ่ม id --}}
            <button id="nav-activities-guest-mobile" type="button" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-white hover:text-green-100 hover:bg-green-700 hover:border-green-300 focus:outline-none focus:text-green-100 focus:bg-green-700 focus:border-green-300 transition duration-150 ease-in-out">
                {{ __('ลงทะเบียนกิจกรรม') }}
            </button>
            {{-- ประวัติการลงทะเบียน (Responsive) - เปลี่ยนเป็น button และเพิ่ม id --}}
            <button id="nav-history-guest-mobile" type="button" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-white hover:text-green-100 hover:bg-green-700 hover:border-green-300 focus:outline-none focus:text-green-100 focus:bg-green-700 focus:border-green-300 transition duration-150 ease-in-out">
                {{ __('ประวัติการลงทะเบียน') }}
            </button>
        </div>

        <!-- Responsive Login/Register Buttons -->
        <div class="pt-4 pb-3 border-t border-green-600 dark:border-gray-600">
             <div class="px-4 mb-2">
                 <div class="font-medium text-base text-green-200 dark:text-gray-200">เข้าสู่ระบบ / สมัครสมาชิก</div>
             </div>
            <div class="mt-1 space-y-1">
                 @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-white hover:text-green-100 hover:bg-green-700 hover:border-green-300 focus:outline-none focus:text-green-100 focus:bg-green-700 focus:border-green-300 transition duration-150 ease-in-out">
                        {{ __('เข้าสู่ระบบ') }}
                    </a>
                    @if (Route::has('register'))
                         <a href="{{ route('register') }}" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-white hover:text-green-100 hover:bg-green-700 hover:border-green-300 focus:outline-none focus:text-green-100 focus:bg-green-700 focus:border-green-300 transition duration-150 ease-in-out">
                            {{ __('สมัครสมาชิก') }}
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</nav>

