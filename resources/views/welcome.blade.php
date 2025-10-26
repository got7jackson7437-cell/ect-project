{{--
|--------------------------------------------------------------------------
| ECP Welcome View (อัปเกรด v4 - Final Syntax Fix)
|--------------------------------------------------------------------------
|
| อัปเกรดโดย Gemini:
| 1. แก้ไขโครงสร้าง Blade directive (@foreach Carousel) ให้ถูกต้องสมบูรณ์
| 2. รวมการแก้ไขจากขั้นตอนที่ 1-7 ทั้งหมด
|
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ชมรมรักษ์สิ่งแวดล้อม') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- [สำคัญ] ต้องมี Alpine.js --}}
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

        {{-- Styles for Scrollbar --}}
        <style>
            ::-webkit-scrollbar { width: 8px; height: 8px; }
            ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
            ::-webkit-scrollbar-thumb { background: #888; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #555; }
            .dark ::-webkit-scrollbar-track { background: #2d3748; }
            .dark ::-webkit-scrollbar-thumb { background: #718096; }
            .dark ::-webkit-scrollbar-thumb:hover { background: #a0aec0; }
        </style>

    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-b from-green-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">

            {{-- Include Guest Navigation --}}
            @include('layouts.guest-navigation')

            <!-- Page Heading -->
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                     <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        <span class="text-green-800 dark:text-green-300 font-bold">{{ __('หน้าแรก') }}</span>
                    </h2>
                </div>
            </header>

            <!-- Page Content -->
            <main>
                 <div class="py-12">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        {{-- Welcome Banner --}}
                        <div class="group bg-gradient-to-r from-green-600 to-green-800 dark:from-green-700 dark:to-green-900 overflow-hidden shadow-2xl sm:rounded-lg mb-8 text-white transform transition-all duration-500 hover:scale-[1.01] hover:shadow-green-200/20">
                           <div class="p-8 md:p-12 flex flex-col items-center text-center">
                               <div class="mb-4">
                                   <svg class="h-16 w-16 text-white mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
                                       <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A11.978 11.978 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                                   </svg>
                               </div>
                               <div class="transform transition-transform duration-500 group-hover:scale-105">
                                   <h1 class="text-3xl sm:text-4xl font-extrabold text-white dark:text-green-100 tracking-tight">
                                       ชมรมรักษ์สิ่งแวดล้อม
                                   </h1>
                                   <p class="mt-3 text-lg text-green-100 dark:text-green-200 max-w-2xl mx-auto">
                                       ร่วมเป็นส่วนหนึ่งในการสร้างการเปลี่ยนแปลงที่ดีขึ้นให้กับโลกของเรา
                                   </p>
                               </div>
                           </div>
                        </div>

                        {{-- Image Carousel Section (ไฮไลท์) --}}
                        <div class="mb-12">
                            <h3 class="text-3xl font-bold text-green-800 dark:text-green-300 mb-4 px-4 sm:px-0 pb-2 border-b-4 border-green-200 dark:border-green-700">
                                ไฮไลท์กิจกรรม
                            </h3>

                            @if(isset($carouselImages) && $carouselImages->count() > 0)
                                <div x-data="{ activeSlide: 0, slideCount: {{ $carouselImages->count() }}, autoplay: null }"
                                     x-init="autoplay = setInterval(() => { activeSlide = (activeSlide + 1) % slideCount }, 5000)"
                                     @mouseover="clearInterval(autoplay)"
                                     @mouseout="autoplay = setInterval(() => { activeSlide = (activeSlide + 1) % slideCount }, 5000)"
                                     class="relative bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden border dark:border-gray-700">

                                    <div class="relative h-64 md:h-96 overflow-hidden">
                                        {{-- ========================================================== --}}
                                        {{-- [นี่คือส่วนที่แก้ไขใน ขั้นตอนที่ 7] --}}
                                        {{-- วนลูป @foreach แต่ละรูป --}}
                                        {{-- ========================================================== --}}
                                        @foreach($carouselImages as $index => $image)
                                            <div x-show="activeSlide === {{ $index }}"
                                                 class="absolute inset-0"
                                                 x-transition:enter="transition ease-out duration-700 transform"
                                                 x-transition:enter-start="opacity-0 scale-95"
                                                 x-transition:enter-end="opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-500 transform"
                                                 x-transition:leave-start="opacity-100 scale-100"
                                                 x-transition:leave-end="opacity-0 scale-95"
                                                 style="display: none;">

                                                {{-- [ขั้นตอนที่ 7] เตรียมตัวแปรและสร้างลิงก์ --}}
                                                @php
                                                    $imageUrl = '/storage/' . $image->path; // ตรวจสอบ path
                                                    $linkHref = null;
                                                    $linkTarget = null;
                                                    $isGuestAndNeedsLogin = false; // สำหรับ Guest เท่านั้น

                                                    if ($image->link_type === 'activity' && !empty($image->link_url)) {
                                                        try {
                                                            if (is_numeric($image->link_url)) {
                                                                // สำหรับ Guest, เราไม่สร้าง route จริง แต่จะเปิด Modal
                                                                $linkHref = '#'; // ตั้งเป็น #
                                                                $isGuestAndNeedsLogin = true; // ตั้งค่าให้เปิด Modal
                                                            }
                                                        } catch (\Exception $e) { report($e); $linkHref = '#'; }
                                                    } elseif ($image->link_type === 'external' && !empty($image->link_url)) {
                                                        if (filter_var($image->link_url, FILTER_VALIDATE_URL)) {
                                                            $linkHref = $image->link_url;
                                                            $linkTarget = '_blank';
                                                        } else { $linkHref = '#'; }
                                                    }
                                                @endphp

                                                {{-- [ขั้นตอนที่ 7] สร้าง <a> หรือแค่ <img> --}}
                                                @if($linkHref)
                                                    <a href="{{ $linkHref }}"
                                                       @if($linkTarget) target="{{ $linkTarget }}" rel="noopener noreferrer" @endif
                                                       {{-- เพิ่ม x-on:click ถ้าต้องเปิด Modal --}}
                                                       @if($isGuestAndNeedsLogin) x-on:click.prevent="$dispatch('open-modal', 'login-required-modal')" @endif
                                                       class="block w-full h-full">
                                                        <img src="{{ $imageUrl }}" alt="{{ $image->caption ?? 'Carousel Image' }}" class="w-full h-full object-cover">
                                                    </a>
                                                @else
                                                    <img src="{{ $imageUrl }}" alt="{{ $image->caption ?? 'Carousel Image' }}" class="w-full h-full object-cover">
                                                @endif
                                                {{-- ========================================================== --}}
                                                {{-- จบส่วนแก้ไข ขั้นตอนที่ 7 --}}
                                                {{-- ========================================================== --}}


                                                @if($image->caption)
                                                    <div class="absolute bottom-0 left-0 w-full p-4 bg-black bg-opacity-60 backdrop-blur-sm">
                                                        <p class="text-white text-lg font-semibold">{{ $image->caption }}</p>
                                                    </div>
                                                @endif
                                                {{-- ไม่มีปุ่มลบสำหรับ Guest --}}
                                            </div> {{-- ปิด div x-show --}}
                                        @endforeach
                                        {{-- ========================================================== --}}
                                        {{-- จบ @foreach --}}
                                        {{-- ========================================================== --}}
                                    </div> {{-- ปิด div slide container --}}

                                    {{-- Buttons --}}
                                    <button @click="activeSlide = (activeSlide - 1 + slideCount) % slideCount; clearInterval(autoplay);"
                                            class="absolute top-1/2 left-2 md:left-4 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                    </button>
                                    <button @click="activeSlide = (activeSlide + 1) % slideCount; clearInterval(autoplay);"
                                            class="absolute top-1/2 right-2 md:right-4 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                    </button>

                                    {{-- Dots --}}
                                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2 z-10">
                                        @foreach($carouselImages as $index => $image)
                                            <button @click="activeSlide = {{ $index }}; clearInterval(autoplay);"
                                                    :class="{ 'bg-green-500 scale-110': activeSlide === {{ $index }}, 'bg-gray-300/70 dark:bg-gray-600/70': activeSlide !== {{ $index }} }"
                                                    class="w-3 h-3 rounded-full transform transition-all duration-300 hover:scale-125 hover:bg-green-400"></button>
                                        @endforeach
                                    </div>
                                </div> {{-- ปิด div x-data carousel --}}
                            @else
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                                    <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                    <p class="text-lg font-semibold">ยังไม่มีรูปภาพในสไลด์โชว์</p>
                                </div>
                            @endif
                        </div> {{-- ปิด mb-12 ของ Carousel --}}

                        {{-- ============================================= --}}
                        {{-- [ใหม่] ส่วนกิจกรรมที่เปิดลงทะเบียน --}}
                        {{-- ============================================= --}}
                        <div class="mb-12">
                            <h3 class="text-3xl font-bold text-green-800 dark:text-green-300 mb-6 px-4 sm:px-0 pb-2 border-b-4 border-green-200 dark:border-green-700">
                                กิจกรรมที่เปิดลงทะเบียน
                            </h3>
                            @isset($openActivities)
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                                    @forelse ($openActivities as $activity)
                                        <div class="activity-card group bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg flex flex-col border-b-4 border-green-500 dark:border-green-600 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl h-full">
                                            <div class="p-6 flex-grow">
                                                <h4 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $activity->name }}</h4>
                                                <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                                    {{-- Date --}}
                                                    <div class="flex items-center">
                                                        <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                                        <span><strong>จัดวันที่:</strong> {{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('d M Y') }}</span>
                                                    </div>
                                                    {{-- Hours --}}
                                                    <div class="flex items-center">
                                                        <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                                        <span><strong>ชั่วโมง:</strong> {{ $activity->activity_hours }} ชั่วโมง</span>
                                                    </div>
                                                    {{-- Location --}}
                                                    <div class="flex items-center">
                                                        <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                                        <span><strong>สถานที่:</strong> {{ $activity->location }}</span>
                                                    </div>
                                                    {{-- Participant Count --}}
                                                    <div class="flex items-center pt-2">
                                                        <svg class="w-5 h-5 mr-3 text-green-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0 1.113.285 2.16.786 3.07M15 19.128c.501.91.786 1.957.786 3.07M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9 9.563C9 8.24 10.24 7.125 11.7 7.125S14.4 8.24 14.4 9.563c0 .856-.44 1.61-1.112 2.052l-.002.002c-.015.01-.03.02-.044.03-.504.29-1.012.42-1.54.42s-1.036-.13-1.54-.42c-.015-.01-.03-.02-.044-.03l-.002-.002A2.7 2.7 0 019 9.563z" /></svg>
                                                        <strong>ผู้เข้าร่วม:</strong>
                                                        <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-green-700 dark:text-green-200">
                                                            {{ $activity->participants_count }} / {{ $activity->max_participants ?? 'ไม่จำกัด' }}
                                                        </span>
                                                    </div>
                                                    {{-- Staff Count (อาจจะไม่แสดงสำหรับ Guest) --}}
                                                </div>
                                            </div>
                                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 text-center">
                                                <button type="button"
                                                        x-on:click.prevent="$dispatch('open-modal', 'login-required-modal')"
                                                        class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                                                    ดูรายละเอียด / ลงทะเบียน
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="md:col-span-3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                                            <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                            <p class="text-lg font-semibold">ยังไม่มีกิจกรรมที่เปิดลงทะเบียนในขณะนี้</p>
                                        </div>
                                    @endforelse
                                </div>
                            @else
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                                     <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                     <p class="text-lg font-semibold">ไม่สามารถโหลดข้อมูลกิจกรรมได้</p>
                                </div>
                            @endisset
                        </div>

                        {{-- ============================================= --}}
                        {{-- [อัปเกรด] ส่วนกิจกรรมที่กำลังจะมาถึง (Slider เลื่อนทีละ 1) --}}
                        {{-- ============================================= --}}
                        <div class="mb-12">
                             <h3 class="text-3xl font-bold text-green-800 dark:text-green-300 mb-6 px-4 sm:px-0 pb-2 border-b-4 border-green-200 dark:border-green-700">
                                กิจกรรมที่กำลังจะมาถึง
                            </h3>
                            @isset($upcomingActivities)
                                <div x-data="{
                                        totalItems: {{ $upcomingActivities->count() }},
                                        itemsPerPage: 3,
                                        activeSlide: 0,
                                        get maxSlide() { return Math.max(0, this.totalItems - this.itemsPerPage) },
                                        next() { this.activeSlide = Math.min(this.maxSlide, this.activeSlide + 1) },
                                        prev() { this.activeSlide = Math.max(0, this.activeSlide - 1) },
                                        goTo(index) { this.activeSlide = Math.min(this.maxSlide, Math.max(0, index)); }
                                    }"
                                     class="relative"
                                     x-show="totalItems > 0">

                                    <div class="relative overflow-hidden">
                                        <div class="flex -mx-4 transition-transform duration-500 ease-in-out"
                                             :style="{ 'transform': `translateX(-${activeSlide * (100 / itemsPerPage)}%)` }">

                                            @foreach ($upcomingActivities as $activity)
                                                <div class="w-full lg:w-1/3 flex-shrink-0 px-4">
                                                    <div class="activity-card group bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg flex flex-col border-b-4 border-green-500 dark:border-green-600 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl h-full">
                                                        <div class="p-6 flex-grow">
                                                            <h4 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $activity->name }}</h4>
                                                            <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                                                {{-- Date --}}
                                                                <div class="flex items-center">
                                                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                                                    <span><strong>จัดวันที่:</strong> {{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('d M Y') }}</span>
                                                                </div>
                                                                {{-- Hours --}}
                                                                <div class="flex items-center">
                                                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                                                    <span><strong>ชั่วโมง:</strong> {{ $activity->activity_hours }} ชั่วโมง</span>
                                                                </div>
                                                                {{-- Location --}}
                                                                <div class="flex items-center">
                                                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                                                    <span><strong>สถานที่:</strong> {{ $activity->location }}</span>
                                                                </div>
                                                                {{-- Registration Period --}}
                                                                @if($activity->registration_start || $activity->registration_deadline)
                                                                    <div class="flex items-start">
                                                                        <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 mt-0.5 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                                                        <div>
                                                                            @if($activity->registration_start)
                                                                                <p><strong>เปิดรับสมัคร:</strong> {{ \Carbon\Carbon::parse($activity->registration_start)->translatedFormat('d M Y H:i') }}</p>
                                                                            @endif
                                                                            @if($activity->registration_deadline)
                                                                                <p><strong>ปิดรับสมัคร:</strong> {{ \Carbon\Carbon::parse($activity->registration_deadline)->translatedFormat('d M Y H:i') }}</p>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                {{-- Participant Count --}}
                                                                <div class="flex items-center pt-2">
                                                                    <svg class="w-5 h-5 mr-3 text-green-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0 1.113.285 2.16.786 3.07M15 19.128c.501.91.786 1.957.786 3.07M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9 9.563C9 8.24 10.24 7.125 11.7 7.125S14.4 8.24 14.4 9.563c0 .856-.44 1.61-1.112 2.052l-.002.002c-.015.01-.03.02-.044.03-.504.29-1.012.42-1.54.42s-1.036-.13-1.54-.42c-.015-.01-.03-.02-.044-.03l-.002-.002A2.7 2.7 0 019 9.563z" /></svg>
                                                                    <strong>ผู้เข้าร่วม:</strong>
                                                                    <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-green-700 dark:text-green-200">
                                                                        {{ $activity->participants_count }} / {{ $activity->max_participants ?? 'ไม่จำกัด' }}
                                                                    </span>
                                                                </div>
                                                                {{-- Staff Count (อาจจะไม่แสดงสำหรับ Guest) --}}
                                                            </div>
                                                        </div>
                                                        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 text-center">
                                                            <button type="button"
                                                                    x-on:click.prevent="$dispatch('open-modal', 'login-required-modal')"
                                                                    class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                                                                ดูรายละเอียด
                                                            </button>
                                                        </div>
                                                    </div> {{-- ปิด activity-card --}}
                                                </div> {{-- ปิด w-full lg:w-1/3 --}}
                                            @endforeach
                                        </div> {{-- ปิด flex -mx-4 --}}
                                    </div> {{-- ปิด relative overflow-hidden --}}

                                    {{-- Buttons --}}
                                    <div class="hidden md:block" x-show="totalItems > itemsPerPage">
                                        <button @click="prev()" x-show="activeSlide > 0"
                                                class="absolute top-1/2 left-0 -translate-x-1/2 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                        </button>
                                        <button @click="next()" x-show="activeSlide < maxSlide"
                                                class="absolute top-1/2 right-0 translate-x-1/2 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                        </button>
                                    </div>

                                    {{-- Dots --}}
                                    <div class="mt-6 flex justify-center space-x-2" x-show="totalItems > itemsPerPage">
                                        <template x-for="i in (maxSlide + 1)" :key="i-1">
                                            <button @click="goTo(i - 1)"
                                                    :class="{ 'bg-green-500 scale-110': activeSlide === (i - 1), 'bg-gray-300/70 dark:bg-gray-600/70': activeSlide !== (i - 1) }"
                                                    class="w-3 h-3 rounded-full transform transition-all duration-300 hover:scale-125 hover:bg-green-400"></button>
                                        </template>
                                    </div>
                                </div> {{-- ปิด div x-data slider --}}

                                {{-- Empty State --}}
                                @if($upcomingActivities->isEmpty())
                                     <div class="md:col-span-3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                                         <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                         <p class="text-lg font-semibold">ยังไม่มีกิจกรรมที่กำลังจะมาถึง</p>
                                         <p class="mt-1">โปรดติดตามกิจกรรมใหม่ๆ ของเราในเร็วๆ นี้</p>
                                     </div>
                                @endif
                            @else
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                                     <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                     <p class="text-lg font-semibold">ไม่สามารถโหลดข้อมูลกิจกรรมได้</p>
                                </div>
                            @endisset
                        </div> {{-- ปิด mb-12 ของ Upcoming Activities --}}
                    </div> {{-- ปิด max-w-7xl --}}
                 </div> {{-- ปิด py-12 --}}
            </main>

            {{-- Modal แจ้งเตือนให้ Login --}}
            <x-modal name="login-required-modal" focusable>
                 <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow-xl">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('กรุณาเข้าสู่ระบบ') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('คุณต้องเข้าสู่ระบบหรือสมัครสมาชิกก่อน จึงจะสามารถเข้าถึงส่วนนี้ได้') }}
                    </p>
                    <div class="mt-6 flex justify-end space-x-3">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            {{ __('ปิด') }}
                        </x-secondary-button>
                        <a href="{{ route('login') }}">
                            <x-primary-button>
                                {{ __('เข้าสู่ระบบ') }}
                            </x-primary-button>
                        </a>
                    </div>
                </div>
            </x-modal>

        </div> {{-- ปิด min-h-screen --}}

        {{-- JavaScript สำหรับดักจับการคลิก --}}
        <script>
            document.addEventListener('alpine:init', () => { // [แก้ไข] ใช้ alpine:init
                // ดักจับ Nav Links
                const guestNavLinks = [
                    'nav-activities-guest',
                    'nav-history-guest',
                    'nav-activities-guest-mobile',
                    'nav-history-guest-mobile'
                ];
                guestNavLinks.forEach(id => {
                    const element = document.getElementById(id);
                    if (element) {
                        element.addEventListener('click', function(event) {
                            event.preventDefault();
                            // [แก้ไข] ใช้ $dispatch แทน store สำหรับ Modal มาตรฐานของ Breeze/Jetstream
                            const modalEvent = new CustomEvent('open-modal', { detail: 'login-required-modal' });
                            window.dispatchEvent(modalEvent);
                        });
                    }
                });

                // ปุ่ม "ดูรายละเอียด / ลงทะเบียน" ในการ์ด ถูกจัดการโดย x-on:click ใน HTML แล้ว
            });

             // [ลบ] ไม่จำเป็นต้องสร้าง Store เอง ถ้าใช้ Modal มาตรฐาน
            // document.addEventListener('alpine:init', () => {
            //      Alpine.store('openModal', (modalName) => {
            //          const event = new CustomEvent('open-modal', { detail: modalName });
            //          window.dispatchEvent(event);
            //      });
            //  });
        </script>

    </body>
</html>

