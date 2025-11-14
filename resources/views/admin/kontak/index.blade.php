<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Kontak - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">

  <h1 class="text-3xl font-bold mb-6 text-gray-800">📨 Pesan dari Form Kontak</h1>

  @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
      {{ session('success') }}
    </div>
  @endif

  <div class="overflow-x-auto bg-white rounded-lg shadow-lg">
    <table class="min-w-full text-left text-gray-700">
      <thead class="bg-gray-100 border-b">
        <tr>
          <th class="py-3 px-4 font-semibold">#</th>
          <th class="py-3 px-4 font-semibold">Nama</th>
          <th class="py-3 px-4 font-semibold">Email</th>
          <th class="py-3 px-4 font-semibold">Pesan</th>
          <th class="py-3 px-4 font-semibold text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pesan as $index => $item)
          <tr class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">{{ $pesan->firstItem() + $index }}</td>
            <td class="py-3 px-4 font-medium">{{ $item->nama }}</td>
            <td class="py-3 px-4">{{ $item->email }}</td>
            <td class="py-3 px-4">{{ Str::limit($item->pesan, 60) }}</td>
            <td class="py-3 px-4 text-center flex gap-2 justify-center">
              <a href="{{ route('admin.kontak.show', $item->id) }}" 
                 class="text-blue-600 hover:underline">Lihat</a>
              <form action="{{ route('admin.kontak.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center py-6 text-gray-500">Belum ada pesan masuk.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $pesan->links() }}
  </div>

</body>
</html>
