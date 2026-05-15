<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Terblokir - Telkom School</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .blocked-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            border-top: 8px solid #dc3545;
        }
        .icon-blocked {
            font-size: 60px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        h2 { color: #333; margin-bottom: 10px; }
        p { color: #666; line-height: 1.6; font-size: 14px; }
        .contact-info {
            background: #fff5f5;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border: 1px solid #ffe5e5;
        }
        .btn-back {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 25px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-back:hover { background-color: #5a6268; }
    </style>
</head>
<body>

<div class="blocked-card">
    <div class="icon-blocked">🚫</div>
    <h2>Akses Ditangguhkan</h2>
    <p>Mohon maaf, akun Anda saat ini sedang ditangguhkan atau diblokir oleh Super Admin karena alasan keamanan atau pelanggaran kebijakan.</p>
    
    <div class="contact-info">
        <p style="margin: 0; font-weight: bold; color: #dc3545;">Butuh Bantuan?</p>
        <p style="margin: 5px 0 0 0;">Silakan hubungi bagian IT/Administrator untuk memulihkan akses akun Anda.</p>
    </div>

    <a href="index.php" class="btn-back">Kembali ke Login</a>
</div>

</body>
</html>