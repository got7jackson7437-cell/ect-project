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
                    <span class="text-green-800 dark:text-green-300 font-bold">{{ __('รายชื่อผู้ลงทะเบียน') }}</span>
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">กิจกรรม: {{ $activity->name }}</p>
            </div>
            
            {{-- [อัปเดต] 6. เปลี่ยนปุ่ม "กลับ" เป็นลิงก์ไอคอน --}}
            <a href="{{ route('admin.activities.index') }}" 
               class="inline-flex items-center text-gray-700 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400 font-semibold text-sm transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                กลับไปหน้าจัดการ
            </a>
        </div>
    </x-slot>

    {{-- [อัปเดต] 1. เปลี่ยนพื้นหลังเป็น Gradient --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800"
         x-data="{ pageLoaded: false }" x-init="setTimeout(() => pageLoaded = true, 50)">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- [อัปเดต] 2. อัปเกรดแถบค้นหา --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <form method="GET" action="{{ route('admin.activities.registrations', $activity) }}" class="p-6">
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
                            <a href="{{ route('admin.activities.registrations', $activity) }}" class="inline-flex items-center justify-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 text-sm font-medium transition-colors">
                                ล้างการค้นหา
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- ==================
            |    Staff Table
            | ================== -->
            <h3 class="text-2xl font-bold text-blue-800 dark:text-blue-300 mb-4 inline-flex items-center"
                x-show="pageLoaded"
                x-transition:enter="transition ease-out duration-500 delay-100"
                x-transition:enter-start="opacity-0 translate-x-3"
                x-transition:enter-end="opacity-100 translate-x-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                รายชื่อสตาฟ ({{ $staff->count() }} คน)
            </h3>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-8"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        {{-- [อัปเดต] 3. Header ตาราง "สตาฟ" เป็นสีฟ้า (Blue) --}}
                        <thead class="bg-blue-600 dark:bg-blue-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-blue-100 uppercase tracking-wider">ชื่อ-สกุล</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-blue-100 uppercase tracking-wider">ข้อมูลติดต่อ</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-blue-100 uppercase tracking-wider">คณะ/สาขา</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-blue-100 uppercase tracking-wider">ตำแหน่ง</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-blue-100 uppercase tracking-wider">สถานะเช็คอิน</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($staff as $registration)
                                {{-- [แอนิเมชั่น] 7. เพิ่ม Staggered fade-in --}}
                                <tr x-data="{ shown: false }"
                                    x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 75)"
                                    x-show="shown"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $registration->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $registration->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-gray-100">{{ $registration->faculty ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $registration->major ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- [อัปเดต] 4. ปรับ Badges --}}
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-200">สตาฟ</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($registration->checked_in_at) 
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">เช็คอินแล้ว</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200">ยังไม่เช็คอิน</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- [อัปเดต] 5. ปรับปรุง Empty State (แต่ใช้ colspan=5) --}}
                                    <td colspan="5" class="px-6 py-12 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-12 h-12 text-blue-300 dark:text-blue-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                        </svg>
                                        ยังไม่มีสตาฟลงทะเบียน
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ==================
            |  Participant Table
            | ================== -->
            <h3 class="text-2xl font-bold text-green-800 dark:text-green-300 mb-4 inline-flex items-center"
                x-show="pageLoaded"
                x-transition:enter="transition ease-out duration-500 delay-200"
                x-transition:enter-start="opacity-0 translate-x-3"
                x-transition:enter-end="opacity-100 translate-x-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.08-1.282-.23-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.08-1.282.23-1.857m10.515 2.857A7 7 0 0012 13a7 7 0 00-5.745 2.997m11.49 0A7 7 0 0112 13a7 7 0 01-5.745 2.997M12 13a3 3 0 100-6 3 3 0 000 6z" />
                </svg>
                รายชื่อผู้เข้าร่วม ({{ $participants->total() }} คน)
            </h3>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-250"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        {{-- [อัปเดต] 3. Header ตาราง "ผู้เข้าร่วม" เป็นสีเขียว (Green) --}}
                        <thead class="bg-green-600 dark:bg-green-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ชื่อ-สกุล</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ข้อมูลติดต่อ</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">คณะ/สาขา</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ตำแหน่ง</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">สถานะเช็คอิน</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($participants as $registration)
                                <tr x-data="{ shown: false }"
                                    x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 50)" {{-- [อัปเดต] หน่วงเวลาน้อยลง 50ms --}}
                                    x-show="shown"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $registration->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $registration->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-gray-100">{{ $registration->faculty ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $registration->major ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{-- [อัปเดต] 4. ปรับ Badges (สีเขียว) --}}
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">ผู้เข้าร่วม</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($registration->checked_in_at)
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">เช็คอินแล้ว</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200">ยังไม่เช็คอิน</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- [อัปเดต] 5. ปรับปรุง Empty State (colspan=5) --}}
                                    <td colspan="5" class="px-6 py-12 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-12 h-12 text-green-300 dark:text-green-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.03m-.001-.03l-.001.03m0 0l.001.03m0 0l.001.03m-2.1.002a2.7 2.7 0 01-1.112 2.052l-.002.002c-.015.01-.03.02-.044.03-.504.29-1.012.42-1.54.42s-1.036-.13-1.54-.42c-.015-.01-.03-.02-.044-.03l-.002-.002A2.7 2.7 0 019 9.563C9 8.24 10.24 7.125 11.7 7.125S14.4 8.24 14.4 9.563c0 .856-.44 1.61-1.112 2.052l-.002.002z" />
                                        </svg>
                                        @if(request('search'))
                                            ไม่พบผู้เข้าร่วมที่ตรงกับการค้นหา
                                        @else
                                            ยังไม่มีผู้เข้าร่วมลงทะเบียน
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                 <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                     {{ $participants->appends(['search' => request('search')])->links() }}
                 </div>
            </div>
        </div>
    </div>
</x-app-layout>
