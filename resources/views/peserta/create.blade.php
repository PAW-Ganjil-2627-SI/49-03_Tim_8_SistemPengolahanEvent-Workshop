<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-200 min-h-screen p-6">
    <div
        style="
    border-radius: 10px;
    box-shadow: 5px 5px 15px 0px rgba(0, 0, 0, 0.2);
    width: 500px;
    height: 700px;
    position: absolute;
    top: 10%;
    left: 35%;
    background-color: white; ">
        <div class="bg-blue-400 p-3 rounded-t-xl">
            <a href="{{ route('peserta.index') }}" class="text-white"><- Back</a>
                    <h1 class="text-center text-2xl mb-2 text-white">Tambah Data Peserta</h1>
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
            <div class="text-center mt-6">
    </div>
    <div class="" style="width: 90%; margin-left: 5%;">
        <form action="{{ route('peserta.store') }}" method="POST">
            @csrf

            <label class="block mb-1">Nama</label>
            <input name="nama" value="{{ old('nama') }}" required class="border p-2 w-full mb-4 rounded">

            <label class="block mb-1">Tempat, Tanggal Lahir</label>
            <input name="ttl" value="{{ old('ttl') }}" required class="border p-2 w-full mb-4 rounded">

            <label class="block mb-1">Asal</label>
            <input name="asal" value="{{ old('asal') }}" required class="border p-2 w-full mb-4 rounded">

            <label class="block mb-1">Nomor Telepon</label>
            <input name="nomor" value="{{ old('nomor') }}" required class="border p-2 w-full mb-4 rounded">

            <label class="block mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="border p-2 w-full mb-4 rounded">

            <label class="block mb-1">Gender</label>
            <select name="gender" required class="border p-2 w-full mb-6 rounded">
                <option value="">Pilih gender</option>
                <option value="Laki-laki" @selected(old('gender') == 'Laki-laki')>Laki-laki</option>
                <option value="Perempuan" @selected(old('gender') == 'Perempuan')>Perempuan</option>
            </select>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
    </div>
</body>

</html>
