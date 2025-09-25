<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mingguan</title>
    <style>
        body { font-family: sans-serif; }
        h2 { text-align: center; margin-bottom: 20px; }
        .summary { margin: 20px 0; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Laporan Sapi Mingguan</h2>
    <div class="summary">
        <p><strong>Total sapi minggu ini:</strong> {{ $total }}</p>
        <p><strong>Sehat:</strong> {{ $sehat }}</p>
        <p><strong>Suspect:</strong> {{ $suspect }}</p>
    </div>
</body>
</html>
