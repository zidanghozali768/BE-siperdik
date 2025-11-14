<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .code-box {
            background-color: #f4f4f4;
            border: 2px dashed #007bff;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Halo {{ $userName }},</h2>
        <p>Terima kasih telah mendaftar di SIPERDIK. Untuk menyelesaikan registrasi Anda, silakan verifikasi email Anda dengan kode berikut:</p>
        
        <div class="code-box">
            <div class="code">{{ $verificationCode }}</div>
        </div>
        
        <p><strong>Kode verifikasi ini akan kadaluarsa dalam 10 menit.</strong></p>
        
        <p>Jika Anda tidak melakukan registrasi, abaikan email ini.</p>
        
        <p>Terima kasih,<br>
        Tim SIPERDIK</p>
    </div>
</body>
</html>
