<x-app-layout>
    {{-- 
     หมายเหตุ: หน้านี้ใช้ Alpine.js สำหรับแอนิเมชั่น
     โปรดตรวจสอบว่าได้ติดตั้งใน <head> ของ app.blade.php แล้ว
     <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    --}}
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{-- [อัปเดต] ใช้สีธีม --}}
            <span class="text-green-800 dark:text-green-300 font-bold">{{ __('กิจกรรม') }}</span>
        </h2>
    </x-slot>

    {{-- [อัปเดต] เปลี่ยนพื้นหลัง และเพิ่ม x-data สำหรับ Animation --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800"
         x-data="{ pageLoaded: false }" 
         x-init="setTimeout(() => pageLoaded = true, 50)">
         
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- ====================================================== --}}
            {{-- ส่วนที่ 1: โครงการที่เปิดลงทะเบียน --}}
            {{-- ====================================================== --}}
            <div class="space-y-6"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">

                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">
                    กิจกรรมที่เปิดลงทะเบียน
                </h2>

                @forelse ($openActivities as $activity)
                    {{-- [อัปเดต] ดีไซน์การ์ดแบบใหม่ (จากรูปที่ 1) --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg flex flex-col md:flex-row border-l-4 border-green-500 dark:border-green-600 transition-all duration-300 hover:shadow-xl"
                         x-data="{ shown: false }"
                         x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 100)"
                         x-show="shown"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 translate-y-5"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        
                        {{-- ส่วนเนื้อหา (ซ้าย) --}}
                        <div class="p-6 text-gray-900 dark:text-gray-100 flex-grow md:w-2/3">
                            <h3 class="text-xl font-bold mb-3">
                                <a href="{{ route('activities.show', $activity) }}" class="hover:text-green-600 dark:hover:text-green-400 transition-colors">
                                    {{ $activity->name }}
                                </a>
                            </h3>
                            
                            {{-- ข้อมูลกิจกรรม --}}
                            <div class="mt-4 space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                {{-- วันจัดกิจกรรม --}}
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                    <span><strong>วันจัดกิจกรรม:</strong> {{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('d M Y เวลา H:i น.') }}</span>
                                </div>
                                {{-- ชั่วโมง --}}
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                    <span><strong>ชั่วโมงที่ได้รับ:</strong> {{ $activity->activity_hours }} ชั่วโมง</span>
                                </div>
                                {{-- สถานที่ --}}
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                    <span><strong>สถานที่:</strong> {{ $activity->location }}</span>
                                </div>
                            </div>
                            
                            {{-- วันที่รับสมัคร (ส่วนล่างซ้าย) --}}
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400 space-y-1">
                                {{-- [แก้ไข] เปลี่ยน _date เป็น _start --}}
                                <p>เปิดรับสมัคร: {{ \Carbon\Carbon::parse($activity->registration_start)->translatedFormat('d M Y H:i น.') }}</p>
                                {{-- [แก้ไข] เปลี่ยน _date เป็น _deadline --}}
                                <p>ปิดรับสมัคร: {{ \Carbon\Carbon::parse($activity->registration_deadline)->translatedFormat('d M Y H:i น.') }}</p>
                            </div>
                        </div>

                        {{-- ส่วนลงทะเบียน (ขวา) --}}
                        <div class="p-6 bg-gray-50 dark:bg-gray-700/50 flex-shrink-0 flex flex-col items-center justify-center space-y-4 md:w-1/3 rounded-b-lg md:rounded-l-none md:rounded-r-lg">
                            
                            {{-- [ใหม่] Progress Bar ผู้เข้าร่วม --}}
                            @php
                                $participantPercent = ($activity->max_participants > 0) ? ($activity->participants_count / $activity->max_participants) * 100 : 0;
                            @endphp
                            <div class="w-full">
                                <div class="flex justify-between text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <span>ผู้เข้าร่วม:</span>
                                    <span>{{ $activity->participants_count }} / {{ $activity->max_participants }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-600 mt-1">
                                    <div class="bg-green-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ $participantPercent }}%"></div>
                                </div>
                            </div>

                            {{-- [แก้ไข] Progress Bar สตาฟ (จาก volunteers) --}}
                            @php
                                // [แก้ไข] เปลี่ยน volunteerPercent เป็น staffPercent และใช้ตัวแปรที่ถูกต้อง
                                $staffPercent = ($activity->max_staff > 0) ? ($activity->staff_count / $activity->max_staff) * 100 : 0;
                            @endphp
                            <div class="w-full">
                                <div class="flex justify-between text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{-- [แก้ไข] เปลี่ยน อาสาสมัคร เป็น สตาฟ --}}
                                    <span>สตาฟ:</span>
                                    {{-- [แก้ไข] ใช้ตัวแปร staff_count และ max_staff --}}
                                    <span>{{ $activity->staff_count }} / {{ $activity->max_staff }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-600 mt-1">
                                    {{-- [แก้ไข] ใช้ staffPercent --}}
                                    <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ $staffPercent }}%"></div>
                                </div>
                            </div>

                            {{-- [ใหม่] ปุ่มลงทะเบียน --}}
                            {{-- [แก้ไข] เปลี่ยน route 'registrations.create' เป็น 'activities.show' --}}
                            <a href="{{ route('activities.show', $activity) }}" 
                               class="w-full text-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-5 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transform hover:scale-105">
                                ลงทะเบียนเข้าร่วมกิจกรรม
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Empty State สำหรับ "เปิดลงทะเบียน" --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-12 text-gray-500 dark:text-gray-400 text-center">
                            <svg class="w-12 h-12 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <p class="text-lg font-semibold">ไม่มีกิจกรรมที่เปิดลงทะเบียนในขณะนี้</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            {{-- ====================================================== --}}
            {{-- ส่วนที่ 2: กิจกรรมที่กำลังจะมาถึง --}}
            {{-- ====================================================== --}}
            <div class="mt-12 space-y-6"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 style="transition-delay: 200ms">
                 
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">
                    กิจกรรมที่กำลังจะมาถึง
                </h2>

                @forelse ($upcomingActivities as $activity)
                    {{-- [อัปเดต] ใช้ดีไซน์การ์ดแบบเดิม (จากโค้ดเดิมของคุณ) --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg flex flex-col md:flex-row border-l-4 border-gray-400 dark:border-gray-600 transition-all duration-300 hover:shadow-xl hover:scale-[1.01]"
                         x-data="{ shown: false }"
                         x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 100)"
                         x-show="shown"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 translate-y-5"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        
                        {{-- ส่วนเนื้อหา (ซ้าย) --}}
                        <div class="p-6 text-gray-900 dark:text-gray-100 flex-grow">
                            <h3 class="text-xl font-bold mb-2">
                                <a href="{{ route('activities.show', $activity) }}" class="hover:text-green-600 dark:hover:text-green-400 transition-colors">
                                    {{ $activity->name }}
                                </a>
                            </h3>
                            
                            {{-- จัดเรียงข้อมูลใหม่พร้อมไอคอน --}}
                            <div class="mt-4 space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                {{-- Date --}}
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-gray-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                    <span><strong>วันจัดกิจกรรม:</strong> {{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('d M Y เวลา H:i น.') }}</span>
                                </div>
                                {{-- Location --}}
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-gray-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                    <span><strong>สถานที่:</strong> {{ $activity->location }}</span>
                                </div>
                                {{-- Hours --}}
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-gray-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                    <span><strong>ชั่วโมงที่ได้รับ:</strong> {{ $activity->activity_hours }} ชั่วโมง</span>
                                </div>
                                {{-- [ใหม่] วันเปิดรับสมัคร (เพื่อให้รู้ว่าเมื่อไหร่) --}}
                                <div class="flex items-center text-blue-600 dark:text-blue-400">
                                    <svg class="w-5 h-5 mr-3 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    {{-- [แก้ไข] เปลี่ยน _date เป็น _start --}}
                                    <span><strong>เปิดรับสมัคร:</strong> {{ \Carbon\Carbon::parse($activity->registration_start)->translatedFormat('d M Y H:i น.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- ส่วนปุ่ม (ขวา) --}}
                        <div class="p-6 bg-gray-50 dark:bg-gray-700/50 flex-shrink-0 flex items-center justify-center rounded-b-lg md:rounded-l-none md:rounded-r-lg">
                            <a href="{{ route('activities.show', $activity) }}" 
                               class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-5 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 transform hover:scale-105">
                                ดูรายละเอียด
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Empty State สำหรับ "กำลังจะมาถึง" --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-12 text-gray-500 dark:text-gray-400 text-center">
                            <p>ไม่มีกิจกรรมที่กำลังจะมาถึงในเร็วๆ นี้</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            {{-- [อัปเดต] Pagination Links (สำหรับ $upcomingActivities) --}}
            <div class="mt-8"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 style="transition-delay: 300ms">
                 {{ $upcomingActivities->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

