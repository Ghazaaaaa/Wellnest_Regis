<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Email</title>
</head>
<body>
    <h2>Halo, {{ $user->name }}</h2>
    <p>Klik tombol di bawah untuk verifikasi email kamu:</p>
    <a href="{{ $url }}" style="padding: 10px 20px; background: blue; color: white; text-decoration: none;">
        Verifikasi Email
    </a>
    <p>Terima kasih telah bergabung dengan kami!</p>
</body>
</html>
