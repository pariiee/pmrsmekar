<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Gallery</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
  <h1 class="text-xl font-bold mb-4">Edit Gallery</h1>

  <form action="{{ route('admin.galeri.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <p class="mb-4"><strong>Kategori:</strong> {{ ucfirst($item->category) }}</p>

    <label class="block mb-2">Judul</label>
    <input type="text" name="title" value="{{ $item->title }}" class="border p-2 w-full mb-4">

    <label class="block mb-2">Deskripsi Singkat</label>
    <textarea name="short_desc" class="border p-2 w-full mb-4">{{ $item->short_desc }}</textarea>

    <label class="block mb-2">Gambar</label>
    <input type="file" name="image" class="mb-4">
    @if($item->image)
      <img src="{{ asset('storage/'.$item->image) }}" class="w-32 mb-4">
    @endif

    <div id="category-fields" class="mb-4">
      @php $details = $item->details ?? []; @endphp

      @if($item->category === 'prestasi')
        <label>Penerima</label>
        <input type="text" name="penerima" value="{{ $details['penerima'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Asal</label>
        <input type="text" name="asal" value="{{ $details['asal'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ $details['tanggal'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Tingkat</label>
        <input type="text" name="tingkat" value="{{ $details['tingkat'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Tempat Lomba</label>
        <input type="text" name="tempat_lomba" value="{{ $details['tempat_lomba'] ?? '' }}" class="border p-2 w-full mb-2">
      @elseif($item->category === 'event')
        <label>Tanggal & Waktu</label>
        <input type="datetime-local" name="tanggal_waktu" value="{{ $details['tanggal_waktu'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Lokasi</label>
        <input type="text" name="lokasi" value="{{ $details['lokasi'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Penyelenggara</label>
        <input type="text" name="penyelenggara" value="{{ $details['penyelenggara'] ?? '' }}" class="border p-2 w-full mb-2">
      @elseif($item->category === 'rutin')
        <label>Jadwal</label>
        <input type="text" name="jadwal" value="{{ $details['jadwal'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Tempat</label>
        <input type="text" name="tempat" value="{{ $details['tempat'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Peserta</label>
        <input type="text" name="peserta" value="{{ $details['peserta'] ?? '' }}" class="border p-2 w-full mb-2">
      @elseif($item->category === 'dokumentasi')
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ $details['tanggal'] ?? '' }}" class="border p-2 w-full mb-2">
        <label>Tempat</label>
        <input type="text" name="tempat" value="{{ $details['tempat'] ?? '' }}" class="border p-2 w-full mb-2">
      @endif
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
  </form>
</div>

</body>
</html>
