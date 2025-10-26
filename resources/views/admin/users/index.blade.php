{{--
|--------------------------------------------------------------------------
| Admin Manage Users View (Enhanced Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ใหม่] เพิ่มแถบค้นหา (Search Bar) สำหรับค้นหาสมาชิก
| 2. [ดีไซน์] ปรับ Layout โดยรวมให้เข้าธีม (พื้นหลัง Gradient, Header สีเขียว)
| 3. [ดีไซน์] อัปเกรดตาราง: Header เป็นสีเขียว, แถวมี Hover Effect
| 4. [ดีไซน์] เปลี่ยนการแสดงผล "สิทธิ์" (Role) เป็นป้ายสถานะ (Badges)
|    - Admin (สีแดง/ทอง)
|    - Staff (สีฟ้า)
|    - User (สีเทา/เขียว)
| 5. [UX] เปลี่ยนลิงก์ "แก้ไขสิทธิ์" ให้มีไอคอนประกอบ
| 6. [UX] ปรับปรุง "Empty State" (ตอนไม่มีข้อมูล)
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
            <span class="text-green-800 dark:text-green-300 font-bold">{{ __('จัดการสมาชิก') }}</span>
        </h2>
    </x-slot>

    {{-- [อัปเดต] 2. เปลี่ยนพื้นหลังเป็น Gradient --}}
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

            {{-- [ใหม่] 1. เพิ่มแถบค้นหา --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                {{-- (สันนิษฐานว่า route คือ 'admin.users.index') --}}
                <form method="GET" action="{{ route('admin.users.index') }}" class="p-6"> 
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ค้นหาสมาชิก</label>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <input 
                            type="text" 
                            name="search" 
                            id="search"
                            placeholder="ค้นหา (ชื่อ, อีเมล, รหัสนักศึกษา...)" 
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
                            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 text-sm font-medium transition-colors">
                                ล้างการค้นหา
                            </a>
                        @endif
                    </div>
                </form>
            </div>


            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500 delay-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        {{-- [อัปเดต] 3. Header ตารางสีเขียว --}}
                        <thead class="bg-green-600 dark:bg-green-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">ชื่อ-สกุล</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">รหัสนักศึกษา</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-white dark:text-green-100 uppercase tracking-wider">สิทธิ์</th>
                                <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($users as $user)
                                {{-- [แอนิเมชั่น] 7. เพิ่ม Staggered fade-in --}}
                                <tr x-data="{ shown: false }"
                                    x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 75)"
                                    x-show="shown"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $user->student_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $user->email }}</td>
                                    
                                    {{-- [อัปเดต] 4. เปลี่ยน "สิทธิ์" เป็น Badges --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($user->role == 'admin')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-200">
                                                Admin
                                            </span>
                                        @elseif ($user->role == 'staff')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-200">
                                                Staff
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                                User
                                            </span>
                                        @endif
                                    </td>
                                    
                                    {{-- [อัปเดต] 5. เปลี่ยนปุ่ม "แก้ไขสิทธิ์" --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition-colors group">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            แก้ไขสิทธิ์
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- [อัปเดต] 6. ปรับปรุง Empty State --}}
                                    <td colspan="5" class="px-6 py-12 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-12 h-12 text-green-300 dark:text-green-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.03m-.001-.03l-.001.03m0 0l.001.03m0 0l.001.03m-2.1.002a2.7 2.7 0 01-1.112 2.052l-.002.002c-.015.01-.03.02-.044.03-.504.29-1.012.42-1.54.42s-1.036-.13-1.54-.42c-.015-.01-.03-.02-.044-.03l-.002-.002A2.7 2.7 0 019 9.563C9 8.24 10.24 7.125 11.7 7.125S14.4 8.24 14.4 9.563c0 .856-.44 1.61-1.112 2.052l-.002.002z" />
                                        </svg>
                                        @if(request('search'))
                                            ไม่พบสมาชิกที่ตรงกับการค้นหา
                                        @else
                                            ยังไม่มีสมาชิกในระบบ
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- [อัปเดต] 8. ตรวจสอบว่ามี Pagination ค่อยแสดงผล --}}
                @if ($users->hasPages())
                    <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                        {{ $users->appends(['search' => request('search')])->links() }}
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>
