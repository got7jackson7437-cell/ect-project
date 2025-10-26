{{--
|--------------------------------------------------------------------------
| Admin Manual Check-in List View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] ปรับ Layout โดยรวมให้เข้าธีม (พื้นหลัง Gradient, Header สีเขียว)
| 2. [ดีไซน์] อัปเกรดแถบค้นหา (Search Bar) ให้สวยงามขึ้น
| 3. [ดีไซน์] อัปเกรดตาราง:
|    - Header ตาราง "ยังไม่เช็คชื่อ" เป็นสีเหลือง/ส้ม (Pending)
|    - Header ตาราง "เช็คชื่อแล้ว" เป็นสีเขียว (Completed)
| 4. [ดีไซน์] ปรับปรุงปุ่ม "เช็คชื่อ" (สีเขียว) และป้ายสถานะ (Badges)
| 5. [UX] ปรับปรุง "Empty State" (ตอนไม่มีข้อมูล) ให้สวยงามขึ้น (แยกสีตามตาราง)
| 6. [UX] เปลี่ยนปุ่ม "กลับ" เป็นลิงก์ไอคอน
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
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{-- [อัปเดต] ใช้สีธีม --}}
                    <span class="text-green-800 dark:text-green-300 font-bold">{{ __('เช็คชื่อด้วยรายชื่อ') }}</span>
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">กิจกรรม: {{ $activity->name }}</p>
            </div>
            
            {{-- [อัปเดต] 6. เปลี่ยนปุ่ม "กลับ" เป็นลิงก์ไอคอน --}}
            <a href="{{ route('admin.checkin.index') }}" 
               class="inline-flex items-center text-gray-700 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400 font-semibold text-sm transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                กลับ
            </a>
        </div>
    </x-slot>

    {{-- [อัปเดต] 1. เปลี่ยนพื้นหลังเป็น Gradient --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800"
         x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)">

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
             @if (session('error'))
                <div class="mb-6 p-4 text-sm text-red-800 bg-red-100 dark:bg-red-700 dark:text-red-100 rounded-lg border-l-4 border-red-500 shadow-md"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2">
                    {{ session('error') }}
                </div>
            @endif

            <!-- 1. ฟอร์มค้นหา -->
            {{-- [อัปเดต] 2. อัปเกรดแถบค้นหา --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <form method="GET" action="{{ route('admin.checkin.list', $activity) }}" class="p-6">
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ค้นหารายชื่อ</label>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <input 
                            type="text" 
                            name="search" 
                            id="search"
                            placeholder="ค้นหา (ชื่อ, อีเมล, รหัสนักศึกษา, คณะ...)" 
                            value="{{ request('search') }}"
                            class="flex-grow border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-green-500 dark:focus:border-green-600 focus:ring-green-500 dark:focus:ring-green-600 rounded-md shadow-sm">
                        
                        <button type="submit" 
                                class="inline-flex items-center justify-center px-5 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            ค้นหา
                        </button>
                        
                        @if(request('search'))
                            <a href="{{ route('admin.checkin.list', $activity) }}" class="inline-flex items-center justify-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 text-sm font-medium transition-colors">
                                ล้างการค้นหา
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- 2. ตาราง: ยังไม่เช็คชื่อ -->
            {{-- [อัปเดต] 3. เปลี่ยน Title เป็นสีเหลือง + ไอคอน --}}
            <h3 class="text-2xl font-bold text-yellow-800 dark:text-yellow-400 mb-4 inline-flex items-center"
                x-show="pageLoaded"
                x-transition:enter="transition ease-out duration-500 delay-100"
                x-transition:enter-start="opacity-0 translate-x-3"
                x-transition:enter-end="opacity-100 translate-x-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                รายชื่อที่ยังไม่เช็คชื่อ ({{ $not_checked_in->count() }} คน)
            </h3>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-8"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                 
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        {{-- [อัปเดต] 3. Header ตาราง "ยังไม่เช็คชื่อ" เป็นสีเหลือง/ส้ม (Pending) --}}
                        <thead class="bg-yellow-600 dark:bg-yellow-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-yellow-100 uppercase tracking-wider">ชื่อ-สกุล</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-yellow-100 uppercase tracking-wider">คณะ/สาขา</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-yellow-100 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-white dark:text-yellow-100 uppercase tracking-wider">อนุมัติ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($not_checked_in as $reg)
                                {{-- [แอนิเมชั่น] 7. เพิ่ม Staggered fade-in --}}
                                <tr x-data="{ shown: false }"
                                    x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 75)"
                                    x-show="shown"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $reg->name }}</div>
                                        <div class="text-gray-500 dark:text-gray-400">{{ $reg->student_id ?? $reg->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <div>{{ $reg->faculty ?? 'N/A' }}</div>
                                        <div>{{ $reg->major ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- [อัปเดต] 4. ปรับ Badges --}}
                                        @if($reg->role == 'staff')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-200">สตาฟ</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">ผู้เข้าร่วม</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                        {{-- [อัปเดต] 4. ปรับปุ่ม "เช็คชื่อ" (สีเขียว) --}}
                                        <form action="{{ route('admin.checkin.manualApprove') }}" method="POST" onsubmit="return confirm('ยืนยันการเช็คชื่อ {{ $reg->name }} ?');">
                                            @csrf
                                            <input type="hidden" name="registration_id" value="{{ $reg->id }}">
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 shadow-md hover:shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                เช็คชื่อ
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- [อัปเดต] 5. ปรับปรุง Empty State (สีเหลือง) --}}
                                    <td colspan="4" class="px-6 py-12 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-12 h-12 text-yellow-300 dark:text-yellow-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                        </svg>
                                        @if(request('search'))
                                            ไม่พบรายชื่อที่ตรงกับการค้นหา
                                        @else
                                            ไม่มีรายชื่อที่รอเช็คอิน (ทุกคนเช็คอินแล้ว)
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. ตาราง: เช็คชื่อแล้ว -->
            {{-- [อัปเดต] 3. เปลี่ยน Title เป็นสีเขียว + ไอคอน --}}
            <h3 class="text-2xl font-bold text-green-800 dark:text-green-300 mb-4 inline-flex items-center"
                x-show="pageLoaded"
                x-transition:enter="transition ease-out duration-500 delay-200"
                x-transition:enter-start="opacity-0 translate-x-3"
                x-transition:enter-end="opacity-100 translate-x-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                รายชื่อที่เช็คชื่อแล้ว ({{ $checked_in->count() }} คน)
            </h3>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-250"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                 
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        {{-- [อัปเดต] 3. Header ตาราง "เช็คชื่อแล้ว" เป็นสีเขียว (Completed) --}}
                         <thead class="bg-green-600 dark:bg-green-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ชื่อ-สกุล</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">คณะ/สาขา</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">เวลาที่เช็คชื่อ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                             @forelse ($checked_in as $reg)
                                {{-- [อัปเดต] ทำให้แถวดูจางลง (Completed) --}}
                                <tr class="bg-gray-50 dark:bg-gray-800/60 opacity-70 hover:opacity-100 transition-opacity">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $reg->name }}</div>
                                        <div class="text-gray-500">{{ $reg->student_id ?? $reg->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        <div>{{ $reg->faculty ?? 'N/A' }}</div>
                                        <div>{{ $reg->major ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($reg->role == 'staff')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-200">สตาฟ</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">ผู้เข้าร่วม</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 dark:text-green-400 font-medium">
                                        {{-- [แก้ไข] ใช้ translatedFormat เพราะเราตั้งค่า locale='th' แล้ว --}}
                                        {{ \Carbon\Carbon::parse($reg->checked_in_at)->translatedFormat('d M Y H:i:s น.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- [อัปเดต] 5. ปรับปรุง Empty State (สีเขียว) --}}
                                    <td colspan="4" class="px-6 py-12 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-12 h-12 text-green-300 dark:text-green-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        ยังไม่มีรายชื่อที่เช็คอิน
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
