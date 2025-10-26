<x-app-layout>
    {{--
      หมายเหตุ: หน้านี้ใช้ Alpine.js สำหรับแอนิเมชั่น
    --}}

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <span class="text-green-700 dark:text-green-300 font-bold tracking-wide">{{ $activity->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-green-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900"
         x-data="{ pageLoaded: false }"
         x-init="setTimeout(() => pageLoaded = true, 50)">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ปุ่มย้อนกลับ --}}
            <div class="mb-6"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <a href="{{ route('activities.index') }}"
                   class="inline-flex items-center text-sm font-medium text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-200 group transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    กลับไปหน้ากิจกรรมทั้งหมด
                </a>
            </div>

            {{-- Container หลัก --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-lg border border-gray-200 dark:border-gray-700"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-700 delay-50"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                 {{-- Flash Messages --}}
                 @if (session('success'))
                     <div class="p-4 text-sm text-green-800 bg-green-100 dark:bg-green-900/50 dark:text-green-300 border-b border-green-200 dark:border-green-700">
                         {{ session('success') }}
                     </div>
                 @endif
                 @if (session('error'))
                     <div class="p-4 text-sm text-red-800 bg-red-100 dark:bg-red-900/50 dark:text-red-300 border-b border-red-200 dark:border-red-700">
                         {{ session('error') }}
                     </div>
                 @endif

                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">

                        <!-- Left Column: Description -->
                        <div class="lg:col-span-2">
                            <h3 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-4 border-l-4 border-green-500 pl-3">
                                เกี่ยวกับกิจกรรม
                            </h3>
                            <div class="prose lg:prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 whitespace-pre-wrap leading-loose">
                                {{ $activity->description }}
                            </div>
                        </div>

                        <!-- Right Column: Details & Registration -->
                        <div>
                            <div class="bg-gradient-to-br from-green-50 to-gray-50 dark:from-gray-800 dark:to-gray-800/80 p-6 rounded-lg border border-green-200 dark:border-green-700 shadow-lg sticky top-24">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-gray-100 mb-5 border-b border-gray-300 dark:border-gray-600 pb-3 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    ข้อมูลสำคัญ
                                </h4>

                                <div class="space-y-5 text-sm">

                                    {{-- ชั่วโมงที่ได้รับ --}}
                                    <div class="flex items-center p-3 bg-green-100 dark:bg-green-900/50 rounded-lg border border-green-200 dark:border-green-700 shadow-sm">
                                        <svg class="w-8 h-8 mr-4 text-green-600 dark:text-green-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                        <div>
                                            <strong class="text-sm text-green-800 dark:text-green-300 block">ชั่วโมงกิจกรรมที่ได้รับ</strong>
                                            <p class="text-xl font-bold text-green-700 dark:text-green-200">{{ $activity->activity_hours ?? 'N/A' }} ชั่วโมง</p>
                                        </div>
                                    </div>

                                    {{-- Date --}}
                                    <div class="p-3 bg-gray-100 dark:bg-gray-900/30 rounded-lg border border-gray-200 dark:border-gray-600">
                                        <strong class="text-sm text-gray-700 dark:text-gray-300 flex items-center mb-1">
                                            <svg class="w-5 h-5 mr-2 text-green-600 dark:text-green-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                            วันจัดกิจกรรม
                                        </strong>
                                        <p class="text-base font-semibold text-gray-800 dark:text-gray-100 pl-7">
                                            {{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('lที่ d F Y เวลา H:i น.') }}
                                        </p>
                                    </div>

                                    {{-- Location --}}
                                     <div class="p-3 bg-gray-100 dark:bg-gray-900/30 rounded-lg border border-gray-200 dark:border-gray-600">
                                        <strong class="text-sm text-gray-700 dark:text-gray-300 flex items-center mb-1">
                                            <svg class="w-5 h-5 mr-2 text-green-600 dark:text-green-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                            สถานที่
                                        </strong>
                                        <p class="text-base font-semibold text-gray-800 dark:text-gray-100 pl-7">
                                            {{ $activity->location }}
                                        </p>
                                    </div>

                                    {{-- Participants --}}
                                    <div class="p-3 bg-gray-100 dark:bg-gray-900/30 rounded-lg border border-gray-200 dark:border-gray-600">
                                        <div class="flex items-center justify-between mb-1">
                                            <strong class="text-sm text-gray-700 dark:text-gray-300 flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-green-600 dark:text-green-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                                                ผู้เข้าร่วม
                                            </strong>
                                            <span class="text-lg font-bold text-green-700 dark:text-green-300">{{ $participantCount }}</span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">/ {{ $activity->max_participants ?? 'ไม่จำกัด' }}</span>
                                        </div>
                                        @php
                                            $participantPercent = ($activity->max_participants > 0) ? round(($participantCount / $activity->max_participants) * 100) : 0;
                                        @endphp
                                        <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                                            <div class="bg-green-600 h-3 rounded-full transition-all duration-500" style="width: {{ $participantPercent }}%"></div>
                                        </div>
                                    </div>

                                    {{-- Staff --}}
                                    @if($activity->max_staff || (Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff')))
                                        <div class="p-3 bg-gray-100 dark:bg-gray-900/30 rounded-lg border border-gray-200 dark:border-gray-600">
                                            <div class="flex items-center justify-between mb-1">
                                                <strong class="text-sm text-gray-700 dark:text-gray-300 flex items-center">
                                                     <svg class="w-4 h-4 mr-2 text-blue-600 dark:text-blue-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                    สตาฟ
                                                </strong>
                                                <span class="text-lg font-bold text-blue-700 dark:text-blue-300">{{ $staffCount }}</span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">/ {{ $activity->max_staff ?? 'ไม่จำกัด' }}</span>
                                            </div>
                                            @php
                                                $staffPercent = ($activity->max_staff > 0) ? round(($staffCount / $activity->max_staff) * 100) : 0;
                                            @endphp
                                            <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                                                <div class="bg-blue-600 h-3 rounded-full transition-all duration-500" style="width: {{ $staffPercent }}%"></div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Registration Period (คงสไตล์เดิม) -->
                                    <div class="flex items-start pt-3 border-t border-gray-300 dark:border-gray-600">
                                        <svg class="w-5 h-5 mr-3 text-gray-500 dark:text-gray-400 shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-18 0h13.5" /></svg>
                                        <div>
                                            <strong class="text-gray-600 dark:text-gray-400 block">ช่วงเวลารับสมัคร</strong>
                                            @if ($activity->registration_start)
                                                <p class="text-gray-800 dark:text-gray-100"><strong>เปิด:</strong> {{ \Carbon\Carbon::parse($activity->registration_start)->translatedFormat('d M Y H:i น.') }}</p>
                                            @endif
                                            @if ($activity->registration_deadline)
                                                <p class="text-gray-800 dark:text-gray-100"><strong>ปิด:</strong> {{ \Carbon\Carbon::parse($activity->registration_deadline)->translatedFormat('d M Y H:i น.') }}</p>
                                            @endif
                                            @if (!$activity->registration_start && !$activity->registration_deadline)
                                                <p class="text-gray-500 dark:text-gray-400">ไม่ได้ระบุ</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Registration Buttons Area --}}
                                <div class="mt-6 pt-6 border-t border-gray-300 dark:border-gray-600">
                                     @auth
                                        @if($userRegistration)
                                            <div class="p-4 text-center text-white bg-gradient-to-r from-green-500 to-green-600 dark:from-green-600 dark:to-green-700 rounded-lg shadow-md">
                                                <p class="font-semibold text-base">คุณได้ลงทะเบียนแล้ว</p>
                                                <p class="text-xs text-green-100">ในฐานะ: {{ $userRegistration->role == 'participant' ? 'ผู้เข้าร่วม' : 'สตาฟ' }}</p>
                                            </div>
                                        @else
                                            @if($isRegistrationOpen)
                                                @if(!$isParticipantFull)
                                                    <form action="{{ route('activities.register', $activity) }}" method="POST" class="mb-2">
                                                        @csrf
                                                        <input type="hidden" name="role" value="participant">
                                                        {{-- [ปรับปรุง V5] ปุ่มสไตล์ Modern / iOS --}}
                                                        <button type="submit"
                                                                class="group w-full flex items-center justify-center px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 border border-transparent rounded-xl font-semibold text-white uppercase tracking-widest shadow-lg shadow-green-500/30 dark:shadow-green-800/30 hover:from-green-600 hover:to-green-700 hover:shadow-2xl hover:shadow-green-500/40 focus:outline-none focus:ring-4 focus:ring-green-500/50 dark:focus:ring-offset-gray-800 transition-all transform hover:-translate-y-1 active:translate-y-0 active:scale-95 active:shadow-none active:brightness-95 duration-300 ease-in-out">
                                                            <span>ลงทะเบียนเข้าร่วมกิจกรรม</span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 -mr-1 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <div class="p-3 bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300 rounded-md text-center text-sm font-semibold shadow">
                                                        จำนวนผู้เข้าร่วมเต็มแล้ว
                                                    </div>
                                                @endif

                                                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'staff')
                                                    @if(!$isStaffFull)
                                                        <form action="{{ route('activities.register', $activity) }}" method="POST" class="mt-2">
                                                            @csrf
                                                            <input type="hidden" name="role" value="staff">
                                                            {{-- [ปรับปรุง V5] ปุ่มสไตล์ Modern / iOS (สีน้ำเงิน) --}}
                                                            <button type="submit"
                                                                    class="group w-full flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest shadow-lg shadow-blue-500/30 dark:shadow-blue-800/30 hover:from-blue-600 hover:to-blue-700 hover:shadow-2xl hover:shadow-blue-500/40 focus:outline-none focus:ring-4 focus:ring-blue-500/50 dark:focus:ring-offset-gray-800 transition-all transform hover:-translate-y-1 active:translate-y-0 active:scale-95 active:shadow-none active:brightness-95 duration-300 ease-in-out">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                                </svg>
                                                                <span>ลงทะเบียนเป็นสตาฟ</span>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <div class="mt-2 p-2 bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300 rounded-md text-center text-xs font-semibold shadow">
                                                            จำนวนสตาฟเต็มแล้ว
                                                        </div>
                                                    @endif
                                                @endif
                                            @else
                                                <div class="p-4 bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400 rounded-md text-center font-semibold shadow">
                                                    @if($activity->registration_start && now()->isBefore($activity->registration_start))
                                                        ยังไม่เปิดรับสมัคร
                                                    @else
                                                        ปิดรับสมัครแล้ว
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    @else {{-- ถ้ายังไม่ล็อกอิน --}}
                                        {{-- [ปรับปรุง V5] ปุ่มสไตล์ Modern / iOS (สีเทา) --}}
                                        <a href="{{ route('login') }}"
                                           class="group w-full flex items-center justify-center px-4 py-3 bg-gradient-to-r from-gray-600 to-gray-700 border border-transparent rounded-xl font-semibold text-white uppercase tracking-widest shadow-lg shadow-gray-600/30 dark:shadow-gray-800/30 hover:from-gray-700 hover:to-gray-800 hover:shadow-2xl hover:shadow-gray-600/40 focus:outline-none focus:ring-4 focus:ring-gray-500/50 dark:focus:ring-offset-gray-800 transition-all transform hover:-translate-y-1 active:translate-y-0 active:scale-95 active:shadow-none active:brightness-95 duration-300 ease-in-out">
                                            <span>เข้าสู่ระบบเพื่อลงทะเบียน</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 -mr-1 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                            </svg>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

