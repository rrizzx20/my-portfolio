<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak</title>
</head>
<body>

<h1>Kontak</h1>

<p><strong>Nama:</strong> {{ $nama ?? 'Rizky Ramadhan' }}</p>
<p><strong>Email:</strong> {{ $email ?? 'rizky6765@gmail.com' }}</p>
<p><strong>No. HP:</strong> {{ $hp ?? '082220184632' }}</p>

<a href="{{ url('/') }}">Kembali</a>

</body>
</html>
