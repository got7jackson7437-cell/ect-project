{{--
|--------------------------------------------------------------------------
| Admin Check-in Index View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ปรับ Layout โดยรวมให้เข้าธีม (พื้นหลัง Gradient, Header สีเขียว)
| 2. [ดีไซน์] อัปเกรดตาราง: Header เป็นสีเขียว, แถวมี Hover Effect
| 3. [ดีไซน์] ปรับปรุงปุ่ม "สแกน" (สีเขียว) และ "อนุมัติ" (สีฟ้า) ให้สวยงามพร้อมไอคอน
| 4. [UX] ปรับปรุง "Empty State" (ตอนไม่มีข้อมูล) ให้สวยงามขึ้น
| 5. [แก้ไข] แก้ไข @endForesle เป็น @endforelse (ตามที่คุณคอมเมนต์ไว้)
| 6. [แก้ไข] ใช้วันที่แบบ translatedFormat (เนื่องจากตั้งค่า 'locale' => 'th' แล้ว)
| 7. [แอนิเมชั่น] เพิ่ม Staggered Fade-in ให้กับแถวในตาราง
|
--}}

<x-app-layout>
    {{-- 
      หมายเหตุ: หน้านี้ใช้ Alpine.js สำหรับแอนิเมชั่น
      โปรดตรวจสอบว่าได้ติดตั้งใน <head> ของ app.blade.php แล้ว
      <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    --}}

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{-- [อัปเดต] ใช้สีธีม --}}
            <span class="text-green-800 dark:text-green-300 font-bold">{{ __('เช็คชื่อเข้าร่วมงาน') }}</span>
        </h2>
    </x-slot>

    {{-- [อัปเดต] 1. เปลี่ยนพื้นหลังเป็น Gradient --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800"
         x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)">
         
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="p-6 text-gray-900 dark:text-gray-100 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">เลือกกิจกรรมเพื่อเช็คชื่อ</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">เฉพาะกิจกรรมที่คุณเป็น 'Staff' หรือ 'Admin' และกิจกรรมที่กำลังจะมาถึง</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        {{-- [อัปเดต] 2. Header ตารางสีเขียว --}}
                        <thead class="bg-green-600 dark:bg-green-700">
                            <tr>
                                <th class.="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ชื่อกิจกรรม</th>
                                <th class.="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">วันจัเดกิจกกรม</th>
                                <th class="relative px-6 py-3"><span class="sr-only">จัดการ</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($activities as $activity)
                                {{-- [แอนิเมชั่น] 7. เพิ่ม Staggered fade-in --}}
                                <tr x-data="{ shown: false }"
                                    x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 75)"
                                    x-show="shown"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $activity->name }}</td>
                                    
                                    {{-- [แก้ไข] 6. ใช้วันที่แบบ translatedFormat --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $activity->start_datetime->translatedFormat('d M Y H:i น.') }}</td>
                                    
                                    {{-- [อัปเดต] 3. ปรับปรุงปุ่ม --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right space-y-2 md:space-y-0 md:space-x-2">
                                        
                                        {{-- ปุ่มที่ 2 (อนุมัติด้วยรายชื่อ) - สีฟ้า --}}
                                        <a href="{{ route('admin.checkin.list', $activity) }}" 
                                           class="inline-flex items-center justify-center w-full md:w-auto px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            อนุมัติด้วยรายชื่อ
                                        </a>

                                        {{-- ปุ่มที่ 1 (สแกน) - สีเขียว --}}
                                        <a href="{{ route('admin.checkin.scanner', $activity) }}" 
                                           class="inline-flex items-center justify-center w-full md:w-auto px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4v-4M4 20h4v-4M4 16h4m0-3.01V12m0-4v.01M4 8h4m0 0V4M4 4h4m6 0v4m0 0h4M16 8V4m0 0h4M12 20v-4" />
                                            </svg>
                                            เปิดกล้องสแกน
                                        </a>
                                        
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- [อัปเดต] 4. ปรับปรุง Empty State --}}
                                    <td colspan="3" class="px-6 py-12 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-12 h-12 text-green-300 dark:text-green-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                        ไม่พบกิจกรรมที่สามารถเช็คชื่อได้ในขณะนี้
                                    </td>
                                </tr>
                                
                            {{-- [แก้ไข] 5. แก้ไข @endForesle เป็น @endforelse --}}
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
