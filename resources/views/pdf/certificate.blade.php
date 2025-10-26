<!DOCTYPE html>
<html lang="th">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>ใบรับรองการเข้าร่วมกิจกรรม</title>
    
    <style>
        /* (สไตล์ CSS เหมือนเดิม) */
        @font-face {
            font-family: 'Sarabun';
            font-style: normal;
            font-weight: normal;
            src: url("{{ storage_path('fonts/Sarabun-Regular.ttf') }}") format('truetype');
        }
        @font-face {
            font-family: 'Sarabun';
            font-style: normal;
            font-weight: bold;
            src: url("{{ storage_path('fonts/Sarabun-Bold.ttf') }}") format('truetype');
        }

        body {
            font-family: 'Sarabun', sans-serif;
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }

        .container {
            width: 90%;
            margin: 0 auto;
            padding: 25px;
            border: 8px solid #4CAF50;
            border-radius: 10px;
            background-color: #fcfcfc;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }

        .club-name {
            font-size: 24px;
            font-weight: bold;
            color: #2e7d32;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            margin-top: 5px;
        }

        .content {
            margin-top: 30px;
        }

        .line-separator {
            border: 0;
            height: 1px;
            background-color: #ccc;
            margin: 25px 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 6px 0;
            vertical-align: top;
        }

        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
            color: #555;
        }

        .status {
            margin-top: 25px;
            font-size: 18px;
        }

        .status-approved {
            color: #4CAF50; /* สีเขียว */
            font-weight: bold;
        }

        .status-pending {
            color: #db4437; /* สีแดง (ตอนนี้ไม่ได้ใช้แล้ว) */
            font-weight: bold;
        }

        .footer {
            text-align: right;
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            {{-- โลโก้ Base64 --}}
            <img src="{{ $logoBase64 }}" alt="Club Logo" class="logo">
            <div class="club-name">ชมรมรักษ์สิ่งแวดล้อม</div>
            <div class="title">ใบรับรองการเข้าร่วมกิจกรรม</div>
        </div>

        <div class="content">
            {{-- ข้อมูลผู้ใช้ --}}
            <table class="info-table">
                <tr>
                    <td>ชื่อ-นามสกุล:</td>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <td>รหัสนักศึกษา:</td>
                    <td>{{ $user->student_id ?? 'ไม่พบข้อมูล' }}</td>
                </tr>
                <tr>
                    <td>คณะ:</td>
                    <td>{{ $user->faculty ?? 'ไม่พบข้อมูล' }}</td>
                </tr>
            </table>

            <hr class="line-separator">

            {{-- ข้อมูลกิจกรรม --}}
            <table class="info-table">
                <tr>
                    <td>ชื่อกิจกรรม:</td>
                    <td><strong>{{ $activity->name }}</strong></td>
                </tr>
                <tr>
                    <td>จัดขึ้นเมื่อวันที่:</td>
                    <td>{{ \Carbon\Carbon::parse($activity->start_datetime)->translatedFormat('l ที่ d F Y') }}</td>
                </tr>
                <tr>
                    <td>สถานที่:</td>
                    <td>{{ $activity->location }}</td>
                </tr>
                <tr>
                    <td>ชั่วโมงที่ได้รับ:</td>
                    <td><strong>{{ $activity->activity_hours }} ชั่วโมง</strong></td>
                </tr>
            </table>

            <hr class="line-separator">

            {{-- =========================================== --}}
            {{-- [นี่คือส่วนที่แก้ไข V3 - ตามคำขอ] --}}
            {{-- ลบ Logic การเช็คสถานะออก --}}
            {{-- ใส่ข้อความ "อนุมัติแล้ว" แบบถาวร --}}
            {{-- =========================================== --}}
            <div class="status">
                <strong>สถานะการเข้าร่วม:</strong>
                <span class="status-approved">เข้าร่วมกิจกรรมเรียบร้อยแล้ว</span>
            </div>
            {{-- =========================================== --}}
            {{-- จบส่วนที่แก้ไข --}}
            {{-- =========================================== --}}
        </div>

        <div class="footer">
            ออกให้ ณ วันที่ {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>
    </div>
</body>
</html>

