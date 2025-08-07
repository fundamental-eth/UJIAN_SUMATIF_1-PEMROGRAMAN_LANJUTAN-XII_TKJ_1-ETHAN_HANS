<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="flex flex-col items-center bg-white shadow-lg rounded-xl p-8 max-w-md w-full">

        <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" 
             class="w-48 h-48 object-cover rounded-full mb-6">

        <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">{{ $student['nama'] }}</h2>
        <p class="text-gray-600 text-center">Kelas: {{ $student['kelas'] }}</p>
        <p class="text-gray-600 text-center mb-6">Hobi: {{ $student['hobi'] }}</p>
        <p class="text-gray-600 text-center mb-6">" {{ $student['deskripsi'] }} "</p>

        <a href="/students" 
           class="text-blue-500 hover:underline text-center">
            &larr; Kembali ke Daftar Siswa
        </a>
        
    </div>
</body>
</html>