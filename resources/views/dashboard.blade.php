<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Learning</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f3f4f6; /* Warna latar belakang umum */
        }
        /* Custom scrollbar for sidebar */
        aside::-webkit-scrollbar {
            width: 8px;
        }
        aside::-webkit-scrollbar-track {
            background: #e5e7eb; /* bg-gray-200 */
            border-radius: 10px;
        }
        aside::-webkit-scrollbar-thumb {
            background: #9ca3af; /* bg-gray-400 */
            border-radius: 10px;
        }
        aside::-webkit-scrollbar-thumb:hover {
            background: #6b7280; /* bg-gray-500 */
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <!-- Header / Navbar -->
    <header class="bg-gray-800 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo dan Nama Aplikasi -->
            <div class="flex items-center space-x-3">
                <img src="https://placehold.co/40x40/ffffff/000000?text=Logo" alt="LiST" class="rounded-full">
                <span class="text-xl font-semibold">E-List</span>
                <span class="text-sm text-gray-400 hidden sm:block">M-LIST ALL</span>
            </div>

            <!-- Navigasi Utama -->
            <nav class="hidden md:flex space-x-6">
                <a href="#" class="hover:text-gray-300">HOME</a>
                {{-- <a href="#" class="hover:text-gray-300">FTIIK</a>
                <a href="#" class="hover:text-gray-300">TEKNIK MESIN</a>
                <a href="#" class="hover:text-gray-300">INFORMATIKA</a>
                <a href="#" class="hover:text-gray-300">KIMIA SIPIL</a>
                <a href="#" class="hover:text-gray-300">ARSITEKTUR</a>
                <a href="#" class="hover:text-gray-300">TEKNOLOGI INFORMASI</a> --}}
            </nav>

            <!-- Info Pengguna dan Pencarian -->
            <div class="flex items-center space-x-4">
                <span class="hidden lg:block text-sm">C2C023029 Reg A- Hanif Putra Indrayana -</span>
                <button class="p-2 rounded-full hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    <!-- Icon Profil -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </button>
                <button class="p-2 rounded-full hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    <!-- Icon Pencarian -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="flex flex-1">
        <!-- Sidebar / Navigasi Kiri -->
        <aside class="w-64 bg-gray-100 p-4 shadow-lg overflow-y-auto border-r border-gray-200">
            <div class="mb-6">
                <button class="bg-blue-500 text-white py-2 px-4 rounded-md w-full hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    Customize this page
                </button>
            </div>

            <!-- Bagian Dashboard dan Navigasi -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2">Dashboard</h3>
                <ul class="space-y-1">
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Site home</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Site pages</a></li>
                </ul>
            </div>

            <!-- Bagian My Courses -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2">My courses</h3>
                <ul class="space-y-1">
                    <!-- Contoh item kursus dengan sub-item -->
                    <li>
                        <details class="group">
                            <summary class="flex justify-between items-center p-2 rounded-md hover:bg-gray-200 cursor-pointer text-gray-800">
                                Praktikum Analisis dan Desain Perangkat Lunak
                                <svg class="w-4 h-4 transform group-open:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </summary>
                            <ul class="ml-4 mt-1 space-y-1">
                                <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-700 text-sm">Praktikum Pemrograman Berbasis Web</a></li>
                                <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-700 text-sm">Praktikum Pengolahan Citra Digital</a></li>
                            </ul>
                        </details>
                    </li>
                    <!-- Tambahkan lebih banyak item kursus sesuai kebutuhan -->
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Aplikasi dan Desain Perangkat Lunak</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Pemrograman Berbasis Web</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Pengolahan Citra Digital</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Internet of Things</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Komputasi Algoritma</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Interaksi Manusia dan Komputer</a></li>
                    <li><a href="#" class="block p-2 rounded-md hover:bg-gray-200 text-gray-800">Al Islam dan Kemuhammadiyahan</a></li>
                </ul>
            </div>

            <!-- Bagian Recently accessed courses -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-2">Recently accessed courses</h3>
                <div class="grid grid-cols-1 gap-4">
                    <div class="bg-gray-200 h-24 rounded-md flex items-center justify-center text-gray-600">
                        <!-- Placeholder Gambar Kursus -->
                        <img src="https://placehold.co/100x80/e0e0e0/555555?text=Kursus+1" alt="Kursus 1" class="rounded-md">
                    </div>
                    <div class="bg-gray-200 h-24 rounded-md flex items-center justify-center text-gray-600">
                        <!-- Placeholder Gambar Kursus -->
                        <img src="https://placehold.co/100x80/e0e0e0/555555?text=Kursus+2" alt="Kursus 2" class="rounded-md">
                    </div>
                    <div class="bg-gray-200 h-24 rounded-md flex items-center justify-center text-gray-600">
                        <!-- Placeholder Gambar Kursus -->
                        <img src="https://placehold.co/100x80/e0e0e0/555555?text=Kursus+3" alt="Kursus 3" class="rounded-md">
                    </div>
                </div>
            </div>
        </aside>

        <!-- Konten Utama (Main Content) -->
        <main class="flex-1 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri Konten Utama -->
                <div class="md:col-span-1">
                    <!-- Timeline Block -->
                    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-gray-800">Timeline</h2>
                            <div class="flex space-x-2">
                                <button class="p-1 rounded-full bg-gray-200 hover:bg-gray-300">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2"></path></svg>
                                </button>
                                <button class="p-1 rounded-full bg-gray-200 hover:bg-gray-300">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 8a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V8zM3 12a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"></path></svg>
                                </button>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">Wednesday, 30 July 2025</p>
                        <div class="border-l-2 border-green-500 pl-3 mb-4">
                            <p class="font-medium text-gray-800">UAS Ganjil</p>
                            <p class="text-sm text-gray-600">Praktikum Pemrograman Berbasis Web</p>
                            <p class="text-xs text-gray-500">22/07/2025, 10:00 AM</p>
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <label for="show-timeline" class="text-sm text-gray-600">Show:</label>
                            <select id="show-timeline" class="border rounded-md p-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option>25-</option>
                                <option>50-</option>
                                <option>All</option>
                            </select>
                        </div>
                    </div>

                    <!-- Private Files Block -->
                    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Private files</h2>
                        <p class="text-sm text-gray-600 mb-2">No files available</p>
                        <a href="#" class="text-blue-600 hover:underline text-sm">Manage private files...</a>
                    </div>
                </div>

                <!-- Kolom Kanan Konten Utama -->
                <div class="md:col-span-1">
                    <!-- Online Users Block -->
                    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Online users</h2>
                        <p class="text-sm text-gray-600 mb-2">8 online users (last 5 minutes)</p>
                        <ul class="space-y-1 text-sm text-gray-700">
                            <li>C2C023029 Reg A- Hanif Putra Indrayana</li>
                            <li>Other U(17)</li>
                            <!-- Ini biasanya akan diisi secara dinamis oleh JavaScript/backend -->
                        </ul>
                    </div>

                    <!-- Latest Badges Block -->
                    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Latest badges</h2>
                        <p class="text-sm text-gray-600">No badges available</p>
                        <!-- Ini biasanya akan diisi secara dinamis -->
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>