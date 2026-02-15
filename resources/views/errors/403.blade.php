<!DOCTYPE html>
<html>
<head>
    <title>403 - Akses Ditolak</title>
</head>
<body>
    <h1>403 - Akses Ditolak</h1>
    <p>{{ $exception->getMessage() ?? 'Anda tidak memiliki akses ke halaman ini.' }}</p>
    <a href="{{ url('/') }}">Kembali ke Beranda</a>
</body>
</html>