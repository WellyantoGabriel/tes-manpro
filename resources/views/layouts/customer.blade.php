<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supermarket X</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .customer-nav-link.active {
            @apply border-b-2 border-blue-600 text-blue-600 font-semibold;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Header & Navbar --}}
    <div id="customerDashboard" class="hidden"></div>
     <header class="bg-white shadow-md sticky top-0 z-10">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                 <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <h1 class="text-xl font-bold text-gray-800">Supermarket X</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Halo, {{ Auth::user()->name }}!</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">Logout</button>
                    </form>
                </div>
            </div>
            <nav class="bg-gray-50">
                 <div class="container mx-auto px-6 flex space-x-8">
                    <button onclick="showCustomerContent('profil')" class="customer-nav-link active py-3 px-1 border-b-2 border-blue-600 text-blue-600 font-semibold">Profil Saya</button>
                    <button onclick="showCustomerContent('riwayat')" class="customer-nav-link py-3 px-1 border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium">Riwayat Belanja</button>
                    <button onclick="showCustomerContent('promo')" class="customer-nav-link py-3 px-1 border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium">Poin & Promo</button>
                    <button onclick="showCustomerContent('feedback')" class="customer-nav-link py-3 px-1 border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 font-medium">Feedback & Keluhan</button>
                </div>
            </nav>
        </header>

    {{-- Content --}}
    <main class="container mx-auto p-6">
        @yield('content')
    </main>

    {{-- Script --}}

    <script>
        function showCustomerContent(contentId) {
            document.querySelectorAll('.customer-content').forEach(el => el.classList.add('hidden'));
            document.getElementById(contentId).classList.remove('hidden');

            document.querySelectorAll('.customer-nav-link').forEach(link => {
                link.classList.remove('active', 'border-blue-600', 'text-blue-600', 'font-semibold');
                link.classList.add('border-transparent', 'text-gray-500', 'font-medium');
            });

            const activeLink = document.querySelector(`.customer-nav-link[onclick="showCustomerContent('${contentId}')"]`);
            activeLink.classList.add('active', 'border-blue-600', 'text-blue-600', 'font-semibold');
            activeLink.classList.remove('border-transparent', 'text-gray-500', 'font-medium');
        }
    </script>
</body>
</html>
