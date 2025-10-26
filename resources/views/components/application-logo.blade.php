<a href="{{ route('dashboard') }}" wire:navigate>
    {{-- [อัปเดต] แก้ไข path ให้ตรงกับไฟล์จริงของคุณ 'public/images/epc.jpg' --}}
    <img src="{{ asset('images/epc.jpg') }}" 
         alt="ECP Club Logo" 
         {{ 
            /* เราใช้ merge() เพื่อรับ 'class' ใดๆ ที่ถูกส่งมาจากข้างนอก 
              และกำหนดขนาดเริ่มต้น (w-16 h-16) และทำให้เป็นวงกลม
            */
            $attributes->merge(['class' => 'w-16 h-16 rounded-full object-cover shadow-sm']) 
         }}
         onerror="this.style.display='none'">
</a>

