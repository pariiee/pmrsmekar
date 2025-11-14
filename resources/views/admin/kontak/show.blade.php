<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesan Kontak</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
  <a href="{{ route('admin.kontak.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

  <div class="bg-white p-6 rounded-lg shadow-md max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Detail Pesan</h1>

    <p><strong>Nama:</strong> {{ $item->nama }}</p>
    <p><strong>Email:</strong> {{ $item->email }}</p>
    <p class="mt-4"><strong>Pesan:</strong></p>
    <p class="bg-gray-100 p-3 rounded mt-2">{{ $item->pesan }}</p>
  </div>
</body>
</html>
