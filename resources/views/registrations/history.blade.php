<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <span class="text-green-800 dark:text-green-300 font-bold">
                {{ __('ประวัติการลงทะเบียนกิจกรรม') }}
            </span>
        </h2>
    </x-slot>

    <div x-data="{ open: false, qrCodeUrl: '' }"
         class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg"
                 x-data="{ pageLoaded: false }"
                 x-init="setTimeout(() => pageLoaded = true, 50)"
                 x-show="pageLoaded"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- ✅ มีข้อมูล --}}
                @if ($registrations->count() > 0)
                    <div class="p-0 md:p-6">
                        <div class="overflow-x-auto rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-green-600 dark:bg-green-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">
                                            ชื่อกิจกรรม
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">
                                            วันที่ลงทะเบียน
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-bold text-white uppercase tracking-wider">
                                            ชั่วโมง
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-bold text-white uppercase tracking-wider">
                                            บทบาท
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-bold text-white uppercase tracking-wider">
                                            เช็คอิน
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-bold text-white uppercase tracking-wider">
                                            QR Code
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-bold text-white uppercase tracking-wider">
                                            เอกสาร
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($registrations as $reg)
                                        <tr x-data="{ shown: false }"
                                            x-init="setTimeout(() => { shown = true }, {{ $loop->index }} * 75)"
                                            x-show="shown"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0 translate-y-3"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">

                                            {{-- ชื่อกิจกรรม --}}
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $reg->activity->name ?? '-' }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ optional($reg->activity->start_datetime)->format('d M Y') ?? '-' }}
                                                </div>
                                            </td>

                                            {{-- วันที่ลงทะเบียน --}}
                                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                                {{ $reg->created_at ? $reg->created_at->translatedFormat('d M Y H:i') . ' น.' : '-' }}
                                            </td>

                                            {{-- ชั่วโมงกิจกรรม --}}
                                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 text-center whitespace-nowrap">
                                                {{ $reg->activity->activity_hours ?? 'N/A' }}
                                            </td>

                                            {{-- สถานะบทบาท --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                @if ($reg->role === 'participant')
                                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">
                                                        ผู้เข้าร่วม
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-200">
                                                        สตาฟ
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- เช็คอิน --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                @if (!empty($reg->checked_in_at))
                                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-200">
                                                        เช็คอินแล้ว
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-200">
                                                        ยังไม่เช็คอิน
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- QR CODE --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                                <button @click="open = true; qrCodeUrl = '{{ route('registrations.qrcode', $reg->id) }}'"
                                                        class="inline-flex items-center text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 font-semibold text-sm transition-colors group">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                                    </svg>
                                                    แสดง QR Code
                                                </button>
                                            </td>

                                            {{-- ปุ่มดาวน์โหลดเอกสาร --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                                @if (!empty($reg->checked_in_at))
                                                    <a href="{{ route('registrations.download', $reg->id) }}" target="_blank"
                                                       class="inline-flex items-center px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm text-xs font-semibold transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                        </svg>
                                                        ดาวน์โหลด
                                                    </a>
                                                @else
                                                    <span class="text-gray-400 italic text-xs">รอเช็คอิน</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4 p-4 md:p-0">
                            {{ $registrations->links() }}
                        </div>
                    </div>

                {{-- ❌ ไม่มีข้อมูล --}}
                @else
                    <div class="p-12 text-center text-gray-500 dark:text-gray-400">
                        <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4"
                             xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75z" />
                        </svg>
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                            คุณยังไม่ได้ลงทะเบียนกิจกรรมใดๆ
                        </p>
                        <a href="{{ route('activities.index') }}"
                           class="mt-6 inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg transition-colors shadow-md hover:shadow-lg">
                            ดูกิจกรรมทั้งหมด
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- ✅ Modal แสดง QR Code --}}
        <div x-show="open"
             style="display: none;"
             class="fixed inset-0 bg-black bg-opacity-75 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div @click.away="open = false"
                 x-show="open"
                 class="bg-white dark:bg-gray-900 p-8 rounded-lg text-center shadow-2xl max-w-sm w-full">
                <h3 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">สแกนเพื่อเช็คอิน</h3>
                <div class="flex justify-center p-4 bg-gray-100 dark:bg-gray-800 rounded-lg">
                    <img :src="qrCodeUrl" alt="QR Code" class="w-64 h-64" />
                </div>
                <button @click="open = false"
                        class="mt-6 w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition-colors">
                    ปิด
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
