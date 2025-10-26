{{--
|--------------------------------------------------------------------------
| ECP Dashboard View (อัปเกรด v5 - เพิ่ม Image Preview)
|--------------------------------------------------------------------------
|
| อัปเกรดโดย Gemini:
| 1. [ใหม่] เพิ่ม Image Preview ในฟอร์ม Admin
|    - ใช้ Alpine.js @change และ FileReader เพื่อแสดงรูปที่เลือก
|    - เพิ่ม <img> tag สำหรับแสดงผล Preview
| 2. รวมการแก้ไขจากขั้นตอนก่อนหน้าทั้งหมด
|
--}}

<x-app-layout>
    {{--
      หมายเหตุ: หน้านี้ใช้ Alpine.js
      <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    --}}

    {{-- Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <span class="text-green-800 dark:text-green-300 font-bold">{{ __('หน้าแรก') }}</span>
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="py-12 bg-gradient-to-b from-green-50 to-gray-50 dark:from-gray-900 dark:to-gray-800 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-700 dark:border-green-600 dark:text-green-100" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                 <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-700 dark:border-red-600 dark:text-red-100" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
             @error('image')
                 <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-700 dark:border-red-600 dark:text-red-100" role="alert">
                    <span class="block sm:inline">{{ $message }}</span>
                </div>
            @enderror
             @error('link_url_activity')
                 <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-700 dark:border-red-600 dark:text-red-100" role="alert">
                    <span class="block sm:inline">{{ $message }}</span>
                </div>
            @enderror
             @error('link_url_external')
                 <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-700 dark:border-red-600 dark:text-red-100" role="alert">
                    <span class="block sm:inline">{{ $message }}</span>
                </div>
            @enderror


            {{-- Welcome Banner --}}
            <div class="group bg-gradient-to-r from-green-600 to-green-800 dark:from-green-700 dark:to-green-900 overflow-hidden shadow-2xl sm:rounded-lg mb-8 text-white transform transition-all duration-500 hover:scale-[1.01] hover:shadow-green-200/20">
                <div class="p-8 md:p-12 flex flex-col items-center text-center">
                    <div class="transform transition-transform duration-500 group-hover:scale-105">
                        <h1 class="text-4xl font-extrabold text-white dark:text-green-100 tracking-tight">
                            ยินดีต้อนรับสู่ชมรมรักษ์สิ่งแวดล้อม!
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

                {{-- Admin Form --}}
                @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
                    {{-- [ใหม่] เพิ่ม x-data สำหรับ image preview --}}
                    <div x-data="{ imagePreview: null }" class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm mb-4 border border-green-200 dark:border-gray-700">
                        <h4 class="font-bold text-lg text-gray-700 dark:text-gray-200 mb-3">จัดการสไลด์โชว์ (สำหรับผู้ดูแล)</h4>
                        <form action="{{ route('carousel.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                                {{-- ส่วน Input ไฟล์ --}}
                                <div class="flex-grow">
                                    <label for="carousel_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">อัปโหลดรูปภาพใหม่ (แนะนำ 1200x500px)</label>
                                    <input type="file" name="image" id="carousel_image" required accept="image/*" {{-- [ใหม่] เพิ่ม accept="image/*" --}}
                                           {{-- [ใหม่] เพิ่ม @change event listener --}}
                                           @change="
                                                const reader = new FileReader();
                                                reader.onload = (e) => {
                                                    imagePreview = e.target.result;
                                                };
                                                reader.readAsDataURL($event.target.files[0]);
                                           "
                                           class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 @error('image') border-red-500 @enderror">
                                </div>
                                {{-- ส่วน Input คำบรรยาย --}}
                                <div class="flex-grow">
                                    <label for="carousel_caption" class="block text-sm font-medium text-gray-700 dark:text-gray-300">คำบรรยาย (ไม่บังคับ)</label>
                                    <input type="text" name="caption" id="carousel_caption" placeholder="เช่น: กิจกรรมปลูกป่าชายเลน 2568" value="{{ old('caption') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>
                            </div>

                            {{-- [ใหม่] ส่วนแสดงภาพ Preview --}}
                            <div x-show="imagePreview" class="mt-4 border rounded-lg overflow-hidden dark:border-gray-600" style="display: none;">
                                <img :src="imagePreview" alt="Image Preview" class="max-w-xs max-h-32 object-contain mx-auto">
                                {{-- ปรับ max-w-xs max-h-32 ได้ตามต้องการ --}}
                                <p class="text-center text-xs text-gray-500 dark:text-gray-400 p-1">ตัวอย่างรูปภาพ</p>
                            </div>

                            {{-- ส่วนจัดการลิงก์ (จากขั้นตอนที่ 4) --}}
                            <div x-data="{ linkType: '{{ old('link_type', 'none') }}' }"
                                 class="flex flex-col sm:flex-row sm:items-end gap-4 w-full mt-4 border-t pt-4 border-gray-200 dark:border-gray-700">
                                {{-- (โค้ดส่วนลิงก์เหมือนเดิม) --}}
                                {{-- 1. Dropdown เลือกประเภทลิงก์ --}}
                                <div class="flex-shrink-0 sm:w-1/4">
                                    <label for="link_type_select" class="block text-sm font-medium text-gray-700 dark:text-gray-300">ประเภทลิงก์</label>
                                    <select name="link_type" id="link_type_select" x-model="linkType"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <option value="none">ไม่มีลิงก์</option>
                                        <option value="activity">ลิงก์ไปหน้ากิจกรรม</option>
                                        <option value="external">ลิงก์ภายนอก (URL)</option>
                                    </select>
                                </div>
                                {{-- 2. Dropdown เลือกกิจกรรม --}}
                                <div x-show="linkType === 'activity'" class="flex-grow" style="display: none;">
                                    <label for="activity_id_select" class="block text-sm font-medium text-gray-700 dark:text-gray-300">เลือกกิจกรรม</label>
                                    <select name="link_url_activity" id="activity_id_select" :disabled="linkType !== 'activity'"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('link_url_activity') border-red-500 @enderror">
                                        <option value="">-- กรุณาเลือก --</option>
                                        @isset($allActivities)
                                            @foreach($allActivities as $act)
                                                <option value="{{ $act->id }}" @selected(old('link_url_activity') == $act->id && old('link_type') == 'activity')>{{ $act->name }} (ID: {{ $act->id }})</option>
                                            @endforeach
                                        @else
                                            <option value="" disabled>ไม่พบข้อมูลกิจกรรม</option>
                                        @endisset
                                    </select>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">เลือกกิจกรรมที่ต้องการให้รูปภาพนี้ลิงก์ไป</p>
                                </div>
                                {{-- 3. ช่องกรอก URL --}}
                                <div x-show="linkType === 'external'" class="flex-grow" style="display: none;">
                                    <label for="external_url_input" class="block text-sm font-medium text-gray-700 dark:text-gray-300">URL ลิงก์ภายนอก</label>
                                    <input type="url" name="link_url_external" id="external_url_input" placeholder="https://example.com/news" :disabled="linkType !== 'external'" value="{{ old('link_url_external') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('link_url_external') border-red-500 @enderror">
                                     <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">ใส่ URL เต็ม (ต้องขึ้นต้นด้วย http:// หรือ https://)</p>
                                </div>
                                {{-- 4. ข้อความ ไม่มีลิงก์ --}}
                                <div x-show="linkType === 'none'" class="flex-grow text-sm text-gray-500 dark:text-gray-400 self-center pt-6" style="display: none;">
                                    รูปภาพนี้จะไม่มีลิงก์เชื่อมโยง
                                </div>
                                {{-- ปุ่ม Submit --}}
                                <div class="flex-shrink-0">
                                    <button type="submit"
                                            class="mt-1 sm:mt-6 w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg transition-all duration-300 shadow-md hover:shadow-xl hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                                        เพิ่มรูปภาพ
                                    </button>
                                </div>
                            </div> {{-- ปิด div x-data linkType --}}
                        </form>
                    </div> {{-- ปิด div Admin Form --}}
                @endif {{-- ปิด @if Admin/Staff --}}

                {{-- Carousel (Alpine.js) - ส่วนแสดงผล --}}
                {{-- (โค้ดส่วนนี้เหมือนเดิมจากขั้นตอนที่ 7) --}}
                @if(isset($carouselImages) && $carouselImages->count() > 0)
                    <div x-data="{ activeSlide: 0, slideCount: {{ $carouselImages->count() }}, autoplay: null }"
                         x-init="autoplay = setInterval(() => { activeSlide = (activeSlide + 1) % slideCount }, 5000)"
                         @mouseover="clearInterval(autoplay)"
                         @mouseout="autoplay = setInterval(() => { activeSlide = (activeSlide + 1) % slideCount }, 5000)"
                         class="relative bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden border dark:border-gray-700">

                        <div class="relative h-64 md:h-96 overflow-hidden">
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

                                    @php
                                        $imageUrl = '/storage/' . $image->path;
                                        $linkHref = null;
                                        $linkTarget = null;

                                        if ($image->link_type === 'activity' && !empty($image->link_url)) {
                                            try {
                                                if (is_numeric($image->link_url)) {
                                                     $linkHref = route('activities.show', $image->link_url);
                                                }
                                            } catch (\Exception $e) { report($e); $linkHref = '#'; }
                                        } elseif ($image->link_type === 'external' && !empty($image->link_url)) {
                                            if (filter_var($image->link_url, FILTER_VALIDATE_URL)) {
                                                $linkHref = $image->link_url;
                                                $linkTarget = '_blank';
                                            } else { $linkHref = '#'; }
                                        }
                                    @endphp

                                    @if($linkHref)
                                        <a href="{{ $linkHref }}"
                                           @if($linkTarget) target="{{ $linkTarget }}" rel="noopener noreferrer" @endif
                                           class="block w-full h-full">
                                            <img src="{{ $imageUrl }}" alt="{{ $image->caption ?? 'Carousel Image' }}" class="w-full h-full object-cover">
                                        </a>
                                    @else
                                        <img src="{{ $imageUrl }}" alt="{{ $image->caption ?? 'Carousel Image' }}" class="w-full h-full object-cover">
                                    @endif

                                    @if($image->caption)
                                        <div class="absolute bottom-0 left-0 w-full p-4 bg-black bg-opacity-60 backdrop-blur-sm">
                                            <p class="text-white text-lg font-semibold">{{ $image->caption }}</p>
                                        </div>
                                    @endif

                                    @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
                                        <form action="{{ route('carousel.destroy', ['carouselImage' => $image->id]) }}" method="POST" class="absolute top-2 right-2 z-10">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 bg-red-600 hover:bg-red-700 rounded-full text-white shadow-lg transition-all duration-300 hover:scale-110"
                                                    onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรูปภาพนี้?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        {{-- Buttons --}}
                        <button @click="activeSlide = (activeSlide - 1 + slideCount) % slideCount; clearInterval(autoplay);"
                                class="absolute top-1/2 left-2 md:left-4 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button @click="activeSlide = (activeSlide + 1) % slideCount; clearInterval(autoplay);"
                                class="absolute top-1/2 right-2 md:right-4 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </button>

                        {{-- Dots --}}
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2 z-10">
                            @foreach($carouselImages as $index => $image)
                                <button @click="activeSlide = {{ $index }}; clearInterval(autoplay);"
                                        :class="{ 'bg-green-500 scale-110': activeSlide === {{ $index }}, 'bg-gray-300/70 dark:bg-gray-600/70': activeSlide !== {{ $index }} }"
                                        class="w-3 h-3 rounded-full transform transition-all duration-300 hover:scale-125 hover:bg-green-400"></button>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- Empty State Carousel --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                        <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                        <p class="text-lg font-semibold">ยังไม่มีรูปภาพในสไลด์โชว์</p>
                        @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
                            <p class="mt-1">คุณสามารถเพิ่มรูปภาพได้จากฟอร์มด้านบน</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- ส่วนกิจกรรมที่เปิดลงทะเบียน --}}
            {{-- (ส่วนนี้เหมือนเดิม) --}}
            <div class="mb-12">
                <h3 class="text-3xl font-bold text-green-800 dark:text-green-300 mb-6 px-4 sm:px-0 pb-2 border-b-4 border-green-200 dark:border-green-700">
                    กิจกรรมที่เปิดลงทะเบียน
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @isset($openActivities)
                        @forelse ($openActivities as $activity)
                            <div class="activity-card group bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg flex flex-col border-b-4 border-green-500 dark:border-green-600 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl h-full">
                                <div class="p-6 flex-grow">
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $activity->name }}</h4>
                                    <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                        {{-- Activity Details --}}
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                            <span><strong>จัดวันที่:</strong> {{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                            <span><strong>ชั่วโมง:</strong> {{ $activity->activity_hours }} ชั่วโมง</span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-green-500 shrink-0 transition-colors duration-300 group-hover:text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                            <span><strong>สถานที่:</strong> {{ $activity->location }}</span>
                                        </div>
                                        <div class="flex items-center pt-2">
                                            <svg class="w-5 h-5 mr-3 text-green-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0 1.113.285 2.16.786 3.07M15 19.128c.501.91.786 1.957.786 3.07M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9 9.563C9 8.24 10.24 7.125 11.7 7.125S14.4 8.24 14.4 9.563c0 .856-.44 1.61-1.112 2.052l-.002.002c-.015.01-.03.02-.044.03-.504.29-1.012.42-1.54.42s-1.036-.13-1.54-.42c-.015-.01-.03-.02-.044-.03l-.002-.002A2.7 2.7 0 019 9.563z" /></svg>
                                            <strong>ผู้เข้าร่วม:</strong>
                                            <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-green-700 dark:text-green-200">
                                                {{ $activity->participants_count }} / {{ $activity->max_participants ?? 'ไม่จำกัด' }}
                                            </span>
                                        </div>
                                        @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 mr-3 text-blue-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                <strong>สตาฟ:</strong>
                                                <span class="ml-2 bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-blue-700 dark:text-blue-200">
                                                    {{ $activity->staff_count }} / {{ $activity->max_staff ?? 'ไม่จำกัด' }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="p-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 text-center">
                                    <a href="{{ route('activities.show', $activity) }}"
                                       class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                                        ดูรายละเอียด / ลงทะเบียน
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="md:col-span-3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                                <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                <p class="text-lg font-semibold">ยังไม่มีกิจกรรมที่เปิดลงทะเบียนในขณะนี้</p>
                            </div>
                        @endforelse
                    @else
                        <div class="md:col-span-3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                             <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                             <p class="text-lg font-semibold">ไม่สามารถโหลดข้อมูลกิจกรรมที่เปิดลงทะเบียนได้</p>
                        </div>
                    @endisset
                </div>
            </div>

            {{-- ส่วนกิจกรรมที่กำลังจะมาถึง (Slider เลื่อนทีละ 1) --}}
            {{-- (ส่วนนี้ไม่มีการเปลี่ยนแปลง) --}}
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
                         x-show="totalItems > 0"
                         >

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
                                                    {{-- Staff Count (Admin/Staff only) --}}
                                                    @if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->role == 'staff'))
                                                        <div class="flex items-center">
                                                            <svg class="w-5 h-5 mr-3 text-blue-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                            <strong>สตาฟ:</strong>
                                                            <span class="ml-2 bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-blue-700 dark:text-blue-200">
                                                                {{ $activity->staff_count ?? 0 }} / {{ $activity->max_staff ?? 'ไม่จำกัด' }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 text-center">
                                                <a href="{{ route('activities.show', $activity) }}"
                                                class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                                                    ดูรายละเอียด
                                                </a>
                                            </div>
                                        </div> {{-- ปิด activity-card --}}
                                    </div> {{-- ปิด w-full lg:w-1/3 --}}
                                @endforeach
                            </div> {{-- ปิด flex -mx-4 --}}
                        </div> {{-- ปิด relative overflow-hidden --}}

                        {{-- ปุ่มควบคุมสไลด์ (Prev/Next) --}}
                        <div class="hidden md:block" x-show="totalItems > itemsPerPage">
                            <button @click="prev()" x-show="activeSlide > 0"
                                    class="absolute top-1/2 left-0 -translate-x-1/2 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button @click="next()" x-show="activeSlide < maxSlide"
                                    class="absolute top-1/2 right-0 translate-x-1/2 -translate-y-1/2 bg-white/70 dark:bg-gray-800/70 hover:bg-white dark:hover:bg-gray-800 p-2 rounded-full text-green-700 dark:text-green-300 shadow-md transform transition-all duration-300 hover:scale-110 hover:shadow-lg z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        {{-- ปุ่มจุด (Dots) --}}
                        <div class="mt-6 flex justify-center space-x-2" x-show="totalItems > itemsPerPage">
                            <template x-for="i in (maxSlide + 1)" :key="i-1">
                                <button @click="goTo(i - 1)"
                                        :class="{ 'bg-green-500 scale-110': activeSlide === (i - 1), 'bg-gray-300/70 dark:bg-gray-600/70': activeSlide !== (i - 1) }"
                                        class="w-3 h-3 rounded-full transform transition-all duration-300 hover:scale-125 hover:bg-green-400"></button>
                            </template>
                        </div>

                    </div> {{-- ปิด div x-data slider --}}

                    {{-- Empty State สำหรับ $upcomingActivities --}}
                    @if($upcomingActivities->isEmpty())
                        <div class="md:col-span-3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                            <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <p class="text-lg font-semibold">ยังไม่มีกิจกรรมที่กำลังจะมาถึง</p>
                            <p class="mt-1">โปรดติดตามกิจกรรมใหม่ๆ ของเราในเร็วๆ นี้</p>
                        </div>
                    @endif
                @else
                     {{-- Empty State ถ้า $upcomingActivities ไม่มีค่า --}}
                     <div class="md:col-span-3 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500 dark:text-gray-400">
                          <svg class="w-16 h-16 text-green-300 dark:text-green-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                          <p class="text-lg font-semibold">ไม่สามารถโหลดข้อมูลกิจกรรมที่กำลังจะมาถึงได้</p>
                     </div>
                @endisset
            </div> {{-- ปิด mb-12 ของ Upcoming Activities --}}

        </div> {{-- ปิด max-w-7xl --}}
    </div> {{-- ปิด py-12 --}}
</x-app-layout>

