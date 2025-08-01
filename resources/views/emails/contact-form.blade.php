<!DOCTYPE html>
<html>
<head>
    <title>Pesan Baru dari Floweet</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Anda Menerima Pesan Baru dari Form Kontak Floweet</h2>
    <hr>
    <p><strong>Nama Pengirim:</strong> {{ $data['name'] }}</p>
    <p><strong>Email Pengirim:</strong> {{ $data['email'] }}</p>
    <hr>
    <h3>Isi Pesan:</h3>
    <p>
        {!! nl2br(e($data['pesan'])) !!}
    </p>
</body>
</html>