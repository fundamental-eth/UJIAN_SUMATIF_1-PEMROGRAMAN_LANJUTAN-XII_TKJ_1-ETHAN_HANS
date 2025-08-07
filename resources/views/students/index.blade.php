<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold mb-8 text-center">Daftar Siswa</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($students as $student)
                <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                    <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" class="w-full h-48 object-cover">

                    <div class="p-4">
                        <p class="text-sm text-gray-500">{{ $student['username'] }}</p>
                        <h2 class="text-xl font-bold text-gray-800">{{ $student['nama'] }}</h2>

                        <a href="/students/{{ $student['id'] }}" class="inline-block mt-4 px-4 py-2 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 transition">
                            Lihat Profil
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>