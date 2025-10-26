{{--
|--------------------------------------------------------------------------
| Admin Check-in Scanner View (Lightweight Version)
|--------------------------------------------------------------------------
|
| อัปเดต:
| 1. [ดีไซน์] คง Layout และสีสันตามธีมเขียวเหมือนเดิม
| 2. [ดีไซน์] คงการแสดงผลสถานะ (Processing, Success, Error) พร้อมไอคอน
| 3. [UX] คงปุ่ม "กลับ" แบบลิงก์ไอคอน
| 4. [Optimization] ลบ Alpine.js และแอนิเมชั่น Transition ออก
| 5. [Optimization] เปลี่ยน JavaScript กลับไปใช้การกำหนด className โดยตรง
|
--}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    <span class="text-green-800 dark:text-green-300 font-bold">{{ __('เช็คชื่อสำหรับกิจกรรม: ') }} {{ $activity->name }}</span>
                </h2>
            </div>
            
            <a href="{{ route('admin.checkin.index') }}" 
               class="inline-flex items-center text-gray-700 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400 font-semibold text-sm transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                กลับไปหน้ารายการกิจกรรม
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-green-50 to-white dark:from-gray-900 dark:to-gray-800">
         
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            {{-- ลดการใช้ JS ลง โดยเอา x-data/x-init ออก --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                 
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    
                    <div class="border border-gray-300 dark:border-gray-700 rounded-lg p-4 mb-6 text-center bg-gray-50 dark:bg-gray-700/50">
                        <p class="text-gray-600 dark:text-gray-300 text-sm">วาง QR Code ของผู้เข้าร่วมให้อยู่ในกรอบด้านล่าง</p>
                    </div>

                    {{-- ส่วนแสดงผลกล้อง --}}
                    <div id="qr-reader" class="w-full max-w-md mx-auto aspect-square border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden relative">
                        <div id="qr-loading-spinner" class="absolute inset-0 flex items-center justify-center bg-gray-100 dark:bg-gray-700">
                            <svg class="animate-spin h-10 w-10 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="ml-3 text-gray-600 dark:text-gray-300">กำลังเปิดกล้อง...</span>
                        </div>
                    </div>
                    
                    {{-- ส่วนแสดงผลสถานะ (ใช้ className แทน Alpine) --}}
                    <div id="qr-reader-results" 
                         class="mt-6 p-4 rounded-lg text-center font-bold text-lg" 
                         style="display: none;"> {{-- เริ่มต้นซ่อนไว้ --}}
                         <div class="flex items-center justify-center">
                            {{-- ไอคอนจะถูกเติมโดย JavaScript --}}
                            <span id="qr-result-icon" class="mr-3"></span> 
                            <span id="qr-result-message"></span>
                         </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- подключаем библиотеку -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            const resultElement = document.getElementById('qr-reader-results');
            const resultIconElement = document.getElementById('qr-result-icon');
            const resultMessageElement = document.getElementById('qr-result-message');
            const loadingSpinner = document.getElementById('qr-loading-spinner');

            // --- ฟังก์ชันสำหรับตั้งค่าการแสดงผลสถานะ ---
            function setResultState(status, message) {
                // กำหนดข้อความ
                resultMessageElement.textContent = message;

                // กำหนด className และ ไอคอน ตามสถานะ
                let baseClasses = 'mt-6 p-4 rounded-lg text-center font-bold text-lg';
                let statusClasses = '';
                let iconHtml = '';

                switch (status) {
                    case 'processing':
                        statusClasses = 'bg-yellow-100 dark:bg-yellow-700/50 text-yellow-700 dark:text-yellow-200 border border-yellow-300 dark:border-yellow-600';
                        iconHtml = `<svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;
                        break;
                    case 'success':
                        statusClasses = 'bg-green-100 dark:bg-green-700/50 text-green-700 dark:text-green-100 border border-green-300 dark:border-green-600';
                        iconHtml = `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;
                        break;
                    case 'error':
                        statusClasses = 'bg-red-100 dark:bg-red-700/50 text-red-700 dark:text-red-100 border border-red-300 dark:border-red-600';
                        iconHtml = `<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;
                        break;
                }
                
                resultElement.className = `${baseClasses} ${statusClasses}`;
                resultIconElement.innerHTML = iconHtml;

                // แสดงผล
                resultElement.style.display = 'block';
            }
            // ------------------------------------------

            function onScanSuccess(decodedText, decodedResult) {
                if (html5QrcodeScanner.getState() === 2) { 
                    html5QrcodeScanner.pause(true); 
                }
                
                setResultState('processing', 'กำลังประมวลผล...');

                fetch('{{ route("admin.checkin.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json', 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                    },
                    body: JSON.stringify({ 
                        qr_data: decodedText, 
                        activity_id: {{ $activity->id }} 
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Server error: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if(data.success) {
                        setResultState('success', data.message);
                    } else {
                        setResultState('error', data.message || 'เกิดข้อผิดพลาดไม่ทราบสาเหตุ');
                    }
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    setResultState('error', 'เกิดข้อผิดพลาดในการเชื่อมต่อ');
                })
                .finally(() => {
                    setTimeout(() => {
                        resultElement.style.display = 'none'; // ซ่อนข้อความสถานะ
                        if (html5QrcodeScanner.getState() !== 2) { 
                            try { html5QrcodeScanner.resume(); } catch(e) { console.warn("Could not resume scanner:", e); }
                        }
                    }, 3000); // Wait 3 seconds before hiding and resuming
                });
            }

            function onScanFailure(error) {
                 // console.warn(`Code scan error = ${error}`);
            }
            
            let html5QrcodeScanner = new Html5QrcodeScanner(
                "qr-reader", 
                { 
                    fps: 10, 
                    qrbox: (viewfinderWidth, viewfinderHeight) => {
                        let minEdge = Math.min(viewfinderWidth, viewfinderHeight);
                        let qrboxSize = Math.floor(minEdge * (window.innerWidth < 640 ? 0.8 : 0.6)); 
                        return { width: qrboxSize, height: qrboxSize };
                    },
                    facingMode: "environment", 
                    showTorchButtonIfSupported: true,
                },
                /* verbose= */ false);
                
            html5QrcodeScanner.render(
                (decodedText, decodedResult) => {
                    if(loadingSpinner) loadingSpinner.style.display = 'none'; 
                    onScanSuccess(decodedText, decodedResult);
                }, 
                (errorMessage) => {
                    if(loadingSpinner) loadingSpinner.style.display = 'none'; 
                    setResultState('error', 'ไม่สามารถเปิดกล้องได้: ' + errorMessage);
                    console.error("Camera Error:", errorMessage);
                }
            );

            window.addEventListener('focus', () => {
                if (html5QrcodeScanner && html5QrcodeScanner.getState() !== 2) {
                     try { html5QrcodeScanner.resume(); } catch(e) { console.warn("Could not resume scanner on focus:", e); }
                }
            });

            window.addEventListener('blur', () => {
                 if (html5QrcodeScanner && html5QrcodeScanner.getState() === 2) {
                     try { html5QrcodeScanner.pause(true); } catch(e) { console.warn("Could not pause scanner on blur:", e); }
                }
            });
            
        }); // End DOMContentLoaded
    </script>
</x-app-layout>

