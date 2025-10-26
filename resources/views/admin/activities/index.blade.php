{{--
|--------------------------------------------------------------------------
| Admin Manage Activities View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ปรับ Layout โดยรวมให้เข้าธีม (พื้นหลัง Gradient, Header สีเขียว)
| 2. [ดีไซน์] เปลี่ยนปุ่ม "สร้างกิจกรรมใหม่" เป็นสีเขียว + เพิ่มไอคอน
| 3. [ดีไซน์] อัปเกรดตาราง: Header เป็นสีเขียว, แถวมี Hover Effect
| 4. [UX] เปลี่ยนลิงก์ "ดูรายชื่อ", "แก้ไข", "ลบ" ให้มีไอคอนประกอบ ชัดเจนขึ้น
| 5. [UX] อัปเกรด "Empty State" (ตอนไม่มีข้อมูล) ให้สวยงามและมีปุ่ม Call-to-action
| 6. [แอนิเมชั่น] เพิ่ม Staggered Fade-in ให้กับแถวในตาราง
|
--}}

<x-app-layout>
    {{-- 
      หมายเหตุ: หน้านี้ใช้ Alpine.js สำหรับแอนิเมชั่น
      โปรดตรวจสอบว่าได้ติดตั้งใน <head> ของ app.blade.php แล้ว
      <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    --}}

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{-- [อัปเดต] ใช้สีธีม --}}
                <span class="text-green-800 dark:text-green-300 font-bold">{{ __('จัดการกิจกรรม') }}</span>
            </h2>
            
            {{-- [อัปเดต] เปลี่ยนปุ่มเป็นสีเขียว + เพิ่มไอคอน + effect --}}
            <a href="{{ route('admin.activities.create') }}" 
               class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                สร้างกิจกรรมใหม่
            </a>
        </div>
    </x-slot>

    {{-- [อัปเดต] เปลี่ยนพื้นหลังเป็น Gradient --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- [อัปเดต] ปรับดีไซน์ Flash Message --}}
            @if (session('success'))
                <div class="mb-6 p-4 text-sm text-green-800 bg-green-100 dark:bg-green-700 dark:text-green-100 rounded-lg border-l-4 border-green-500 shadow-md"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- [อัปเดต] เปลี่ยนจาก @forelse เป็น @if เพื่อสร้าง Empty State ที่สวยงามขึ้น --}}
                @if ($activities->count() > 0)
                    <div class="p-0 md:p-6">
                        <div class="overflow-x-auto rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                {{-- [อัปเดต] เปลี่ยน Header ตารางเป็นสีเขียว --}}
                                <thead class="bg-green-600 dark:bg-green-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">วันจัดกิจกรรม</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ชั่วโมง</th>
                                        <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($activities as $activity)
                                        {{-- [แอนิเมชั่น] เพิ่ม Staggered fade-in ให้กับแถว --}}
                                        <tr x-data="{ shown: false }"
                                            x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 75)"
                                            x-show="shown"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0 translate-y-3"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                            
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $activity->name }}</td>
                                            {{-- [อัปเดต] ใช้วันที่แบบภาษาไทย --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('d M Y H:i น.') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 text-center">{{ $activity->activity_hours }}</td>
                                            
                                            {{-- [อัปเดต] เปลี่ยน Action Links ให้มีไอคอน --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end items-center space-x-4">
                                                    
                                                    <!-- ดูรายชื่อ -->
                                                    <a href="{{ route('admin.activities.registrations', $activity) }}" class="inline-flex items-center text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 transition-colors group">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1.5a4.5 4.5 0 014.5-4.5h3a4.5 4.5 0 014.5 4.5V21zm-1.5-4.5a3 3 0 00-3-3h-3a3 3 0 00-3 3V17H12v-1.5zM17.5 11.5a3.5 3.5 0 110-7 3.5 3.5 0 010 7z" />
                                                        </svg>
                                                        ดูรายชื่อ
                                                    </a>
                                                    
                                                    <!-- แก้ไข -->
                                                    <a href="{{ route('admin.activities.edit', $activity) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition-colors group">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        แก้ไข
                                                    </a>
                                                    
                                                    <!-- ลบ -->
                                                    <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบกิจกรรมนี้? ข้อมูลการลงทะเบียนทั้งหมดจะถูกลบไปด้วย');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors group">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                            ลบ
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 p-4 md:p-0">
                            {{ $activities->links() }}
                        </div>
                    </div>
                @else
                    {{-- [อัปเดต] สร้าง Empty State ที่สวยงาม --}}
                    <div class="p-12 text-center text-gray-500 dark:text-gray-400">
                        <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">ยังไม่มีกิจกรรมที่สร้างไว้</p>
                        <p class="mt-1">คลิกปุ่มด้านล่างเพื่อสร้างกิจกรรมใหม่ได้เลย</p>
                        <a href="{{ route('admin.activities.create') }}" 
                           class="mt-6 inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg transition-colors duration-300 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            สร้างกิจกรรมใหม่
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
