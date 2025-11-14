<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen User</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen py-4 sm:py-8 px-3 sm:px-4">

  <div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-6 sm:mb-8">
      <h1 class="text-2xl sm:text-3xl font-bold text-slate-800 mb-2">Manajemen Pengguna</h1>
      <p class="text-sm sm:text-base text-slate-600">Kelola pengguna dan peran mereka dalam sistem</p>
    </div>

    <!-- Card Container -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden">
      <!-- Table Header -->
      <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-4 sm:px-6 py-3 sm:py-4">
        <div class="flex items-center justify-between flex-wrap gap-2">
          <h2 class="text-white font-semibold text-base sm:text-lg">Daftar Pengguna</h2>
          <div class="flex items-center gap-2 bg-white/20 rounded-lg px-3 py-1.5 sm:py-2">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="text-white text-sm font-medium">Total: {{ count($users) }}</span>
          </div>
        </div>
      </div>

      <!-- Desktop Table View (hidden on mobile) -->
      <div class="hidden lg:block overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200">
              <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                Pengguna
              </th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                Role
              </th>
              <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            @foreach($users as $user)
              <tr class="hover:bg-slate-50 transition-colors duration-150">
                <!-- User Info -->
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-sm shadow-md">
                      {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                      <div class="font-semibold text-slate-800">{{ $user->name }}</div>
                      <div class="text-sm text-slate-500">{{ $user->email }}</div>
                    </div>
                  </div>
                </td>

                <!-- Role Selector -->
                <td class="px-6 py-4">
                  @php
                    $authRole = auth()->user()->role;
                    $isSuperAdmin = $authRole === 'super-admin';
                    $isAdmin = $authRole === 'admin';
                  @endphp

                  @if($isSuperAdmin || ($isAdmin && $user->role !== 'super-admin'))
                    <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="flex items-center gap-2">
                      @csrf
                      @method('PUT')
                      <select name="role" class="block w-full max-w-xs border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 bg-white hover:border-blue-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md appearance-none bg-gradient-to-r from-white to-slate-50" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23475569%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25em; padding-right: 2.5rem;">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>👤 User</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>⭐ Admin</option>

                        @if($isSuperAdmin)
                          <option value="super-admin" {{ $user->role === 'super-admin' ? 'selected' : '' }}>👑 Super Admin</option>
                        @endif
                      </select>
                      <button type="submit" class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                        Ubah
                      </button>
                    </form>
                  @else
                    <div class="text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                      Tidak dapat mengubah peran
                    </div>
                  @endif
                </td>

                <!-- Actions -->
                <td class="px-6 py-4">
                  <div class="flex justify-center">
                    @if($isSuperAdmin)
                      @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus
                          </button>
                        </form>
                      @else
                        <div class="flex items-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                          </svg>
                          Akun Anda
                        </div>
                      @endif
                    @elseif($isAdmin)
                      @if($user->role === 'super-admin')
                        <div class="flex items-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                          </svg>
                          Tidak dapat menghapus Super Admin
                        </div>
                      @elseif(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus
                          </button>
                        </form>
                      @else
                        <div class="flex items-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                          </svg>
                          Akun Anda
                        </div>
                      @endif
                    @else
                      <div class="flex items-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Akses Terbatas
                      </div>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile Card View (visible on mobile/tablet) -->
      <div class="lg:hidden divide-y divide-slate-200">
        @foreach($users as $user)
          <div class="p-4 hover:bg-slate-50 transition-colors duration-150">
            @php
              $authRole = auth()->user()->role;
              $isSuperAdmin = $authRole === 'super-admin';
              $isAdmin = $authRole === 'admin';
            @endphp

            <!-- User Info -->
            <div class="flex items-center gap-3 mb-4">
              <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold shadow-md flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="font-semibold text-slate-800 truncate">{{ $user->name }}</div>
                <div class="text-sm text-slate-500 truncate">{{ $user->email }}</div>
              </div>
            </div>

            <!-- Role Selector -->
            <div class="mb-3">
              <label class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2 block">Role</label>
              @if($isSuperAdmin || ($isAdmin && $user->role !== 'super-admin'))
                <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="space-y-2">
                  @csrf
                  @method('PUT')
                  <select name="role" class="block w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 bg-white hover:border-blue-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md appearance-none bg-gradient-to-r from-white to-slate-50" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23475569%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25em; padding-right: 2.5rem;">
                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>👤 User</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>⭐ Admin</option>

                    @if($isSuperAdmin)
                      <option value="super-admin" {{ $user->role === 'super-admin' ? 'selected' : '' }}>👑 Super Admin</option>
                    @endif
                  </select>
                  <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                    Ubah Role
                  </button>
                </form>
              @else
                <div class="text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                  Tidak dapat mengubah peran
                </div>
              @endif
            </div>

            <!-- Actions -->
            <div>
              <label class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2 block">Aksi</label>
              @if($isSuperAdmin)
                @if(auth()->id() !== $user->id)
                  <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                      Hapus Pengguna
                    </button>
                  </form>
                @else
                  <div class="flex items-center justify-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Akun Anda
                  </div>
                @endif
              @elseif($isAdmin)
                @if($user->role === 'super-admin')
                  <div class="flex items-center justify-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Tidak dapat menghapus Super Admin
                  </div>
                @elseif(auth()->id() !== $user->id)
                  <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium text-sm px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                      Hapus Pengguna
                    </button>
                  </form>
                @else
                  <div class="flex items-center justify-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Akun Anda
                  </div>
                @endif
              @else
                <div class="flex items-center justify-center gap-2 text-slate-400 text-sm italic bg-slate-100 px-4 py-2 rounded-lg">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  Akses Terbatas
                </div>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <!-- Empty State -->
      @if(count($users) === 0)
        <div class="py-12 sm:py-16 text-center px-4">
          <svg class="w-12 h-12 sm:w-16 sm:h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
          <h3 class="text-base sm:text-lg font-semibold text-slate-600 mb-1">Tidak ada pengguna</h3>
          <p class="text-slate-500 text-sm">Belum ada data pengguna yang tersedia</p>
        </div>
      @endif
    </div>
  </div>

</body>
</html>