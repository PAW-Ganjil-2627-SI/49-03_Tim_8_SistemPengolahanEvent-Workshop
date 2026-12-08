
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Peserta</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        table { width: 100%; }
        th, td {
            padding: 10px;
            border: 1px solid black;
            text-align: center;
        }
    </style>
</head>
<body class="bg-gray-200 min-h-screen flex items-center justify-center p-4 sm:p-8">

    <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg overflow-hidden my-auto">
        
        <div class="bg-blue-400 p-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-white">List Peserta</h1>
        </div>

        <div class="p-6 sm:p-8">
            
            <div class="flex flex-wrap justify-between items-center gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
                <span class="text-gray-700 text-sm sm:text-base">
                    Halo, <strong>{{ Auth::user()->name }}</strong> 
                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full ml-1">{{ Auth::user()->role ?? (Auth::user()->is_admin ? 'admin' : 'user') }}</span>
                </span>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="bg-gray-200 hover:bg-gray-300 transition px-3 py-2 rounded-lg text-gray-800 text-sm font-medium">
                        Home
                    </a>
                    @if (Auth::user()->is_admin || Auth::user()->role === 'admin')
                        <a href="{{ route('speakers.index') }}" class="bg-blue-600 hover:bg-blue-700 transition px-3 py-2 rounded-lg text-white text-sm font-medium">
                            Pembicara
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 transition px-4 py-2 rounded-lg text-white text-sm font-medium shadow-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <img src="{{ asset('images/profile.png') }}"
                 alt="Avatar"
                 class="rounded-full w-20 h-20 object-cover mx-auto mb-6 shadow-sm">

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-sm uppercase border-b border-gray-200">
                            <th class="py-3 px-4 font-semibold">No</th>
                            <th class="py-3 px-4 font-semibold">Nama</th>
                            <th class="py-3 px-4 font-semibold">Asal</th>
                            <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm sm:text-base">
                        @forelse ($peserta as $index => $p)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 px-4">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-medium text-gray-800">{{ $p->nama }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $p->asal }}</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('peserta.show', $p->id) }}"
                                           class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                            Detail
                                        </a>
                                        
                                        {{-- <a href="{{ route('peserta.edit', $p->id) }}"
                                           class="text-amber-600 hover:text-amber-800 hover:underline font-medium">
                                            Edit
                                        </a> --}}

                                        <form action="{{ route('peserta.destroy', $p->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 hover:underline font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-500">
                                    Belum ada data peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('peserta.create') }}"
                   class="inline-block bg-green-500 hover:bg-green-600 transition text-white font-medium px-6 py-3 rounded-lg shadow">
                    + Tambah Data Peserta
                </a>
            </div>

        </div>
    </div>

</body> 
</html>
