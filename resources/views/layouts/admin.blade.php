<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Supermarket X</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="min-h-screen flex bg-gray-100">
  <!-- Sidebar -->
  <aside class="w-60 bg-[#1e40af] text-gray-200 flex flex-col shadow-lg">
    <!-- Logo / Brand -->
    <div class="p-6 pb-0 text-2xl font-bold text-center">
      Admin Panel
    </div>
    <div class="pb-5 text-center border-b border-[#1D4ED8]">
      Supermarket X
    </div>

    <!-- Navigation -->
    <nav class=" p-4 space-y-1 max-w-svh sticky">
      <a href="{{ route('admin') }}"
        class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition">
        <i class="fa-solid fa-house"></i> <span class="ml-3">Dashboard</span>
      </a>
      <a href="{{ route('admin.pelanggan') }}"
        class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition">
        <i class="fa-solid fa-users"></i> <span class="ml-3">Manajemen Pelanggan</span>
      </a>
       <a href="{{ route('admin.promo') }}"
        class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition">
        <i class="fa-solid fa-ticket"></i> <span class="ml-3">Manajemen Promo</span>
      </a>
      <a href="{{ route('admin.feedback') }}"
        class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition">
        <i class="fa-solid fa-comments"></i><span class="ml-3">Feedback</span>
      </a>
      <a href="{{ route('admin.analitik') }}"
        class="flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition">
        <i class="fa-solid fa-chart-simple"></i></i><span class="ml-3">Analitik</span>
      </a

    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-[#1D4ED8]">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="w-full flex items-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white transition">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="ml-3">Logout</span>
            </button>

      </form>
    </div>
  </aside>

  <!-- Konten -->
  <main class="flex-1 p-6">
    @yield('content')
  </main>
</body>
</html>
