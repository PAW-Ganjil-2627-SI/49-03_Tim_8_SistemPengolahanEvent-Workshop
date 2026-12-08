
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-200">
<div style="
    border-radius: 10px;
    box-shadow: 5px 5px 15px 0px rgba(0, 0, 0, 0.2);
    width: 500px;
    height: 700px;
    position: absolute;
    top: 10%;
    left: 35%;
    background-color: white; ">
    <div class="bg-blue-400 p-3 rounded-t-xl">
     <a href="{{ route('peserta.show', $peserta->id) }}" class="text-white"><- Back</a>
    <h1 class="text-center text-2xl mb-2 text-white">Edit Biodata Peserta</h1>
    </div>
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
<div class="" style="width: 90%; margin-left: 5%;">
    <form action="{{ route('peserta.update', $peserta->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block mb-1 mt-2">Nama</label>
        <input name="nama" value="{{ old('nama', $peserta->nama) }}" required
               class="border p-2 w-full mb-4 rounded">

        <label class="block mb-1">Tempat, Tanggal Lahir</label>
        <input name="ttl" value="{{ old('ttl', $peserta->ttl) }}" required
               class="border p-2 w-full mb-4 rounded">

        <label class="block mb-1">Asal</label>
        <input name="asal" value="{{ old('asal', $peserta->asal) }}" required
               class="border p-2 w-full mb-4 rounded">

        <label class="block mb-1">Nomor Telepon</label>
        <input name="nomor" value="{{ old('nomor', $peserta->nomor) }}" required
               class="border p-2 w-full mb-4 rounded">

        <label class="block mb-1">Email</label>
        <input type="email" name="email"
               value="{{ old('email', $peserta->email) }}" required
               class="border p-2 w-full mb-4 rounded">

        <label class="block mb-1">Gender</label>
        <select name="gender" required class="border p-2 w-full mb-6 rounded">
            <option value="Laki-laki"
                @selected(old('gender', $peserta->gender) == 'Laki-laki')>
                Laki-laki
            </option>
            <option value="Perempuan"
                @selected(old('gender', $peserta->gender) == 'Perempuan')>
                Perempuan
            </option>
        </select>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan Perubahan
        </button>

        {{-- <a href="{{ route('peserta.show', $peserta->id) }}"
           class="ml-3 text-blue-600 underline">
            Batal
        </a> --}}
    </form>
</div>

</body>
</html>
