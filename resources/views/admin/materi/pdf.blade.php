<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $materi->judul }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { text-align: center; font-size: 18px; margin-bottom: 10px; }
    p { text-align: justify; line-height: 1.5; }
  </style>
</head>
<body>
  <h1>{{ $materi->judul }}</h1>
  <hr>
  <p>{!! nl2br(e($materi->isi)) !!}</p>
</body>
</html>
