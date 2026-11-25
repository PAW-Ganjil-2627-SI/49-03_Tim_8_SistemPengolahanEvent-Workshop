<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peserta</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        table,
        th,
        td {
            width: 450px;
            height: 50px;
            border: 1px solid black;
        }
    </style>
</head>

<body class="bg-gray-200">
    <div
        style="
        border-radius: 10px;
        box-shadow: 5px 5px 15px 0px rgba(0, 0, 0, 0.2);
        width: 500px;
        height: 700px;
        position: absolute;
        top: 10%;
        left: 35%;
        background-color: white;">

        <div class="bg-blue-400 p-3 rounded-t-xl">
            <a href="{{ route('peserta.index') }}" class="text-white"><- Back</a>
                    <h1 class="text-center text-2xl mb-2 text-white">Profile lengkap peserta</h1>
        </div>
        @if (session('success'))
            <p class="mx-auto bg-green-100 text-green-700 p-3 mb-4 rounded">
                {{ session('success') }}
            </p>
        @endif
        <div class="text-center mt-6">
            <img src="{{ asset('images/profile.png') }}" alt="Avatar" class="rounded-[50%] w-20 mx-auto" />


            <div class="w-[90%] ml-[5%] mt-5">
                <table>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $peserta->nama }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $peserta->ttl }}</td>
                    </tr>
                    <tr>
                        <th>Asal Instansi/Kampus</th>
                        <td>{{ $peserta->asal }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Telepon</th>
                        <td>{{ $peserta->nomor }}</td>
                    </tr>
                    <tr>
                        <th>Email Aktif</th>
                        <td>{{ $peserta->email }}</td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td>{{ $peserta->gender }}</td>
                    </tr>
                </table>


                {{-- <p><strong>Nama:</strong> {{ $peserta->nama }}</p>
        <p><strong>Tempat, Tanggal Lahir:</strong> {{ $peserta->ttl }}</p>
        <p><strong>Asal:</strong> {{ $peserta->asal }}</p>
        <p><strong>Nomor Telepon:</strong> {{ $peserta->nomor }}</p>
        <p><strong>Email:</strong> {{ $peserta->email }}</p>
        <p><strong>Gender:</strong> {{ $peserta->gender }}</p> --}}
            </div>

            <div class="mt-6 flex">
                <a class="mx-auto pt-1 w-25 h-8.75 text-white px-4 py-2 rounded bg-yellow-500 shadow-lg" href="{{ route('peserta.edit', $peserta->id) }}">
                    Edit
                </a>
            </div>
        </div>
</body>

</html>
