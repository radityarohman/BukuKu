<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kontak BukuKu</title>
</head>

<body>
    <h1>Pesan Kontak Baru</h1>
    <p><strong>Nama:</strong> {{ $data['nama'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Pesan:</strong></p>
    <p>{!! nl2br(e($data['pesan'])) !!}</p>
</body>

</html>
