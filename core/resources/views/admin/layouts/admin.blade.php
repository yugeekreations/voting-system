<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white h-screen shadow-md fixed top-0 left-0 z-10 flex flex-col">
        <div class="px-6 py-4 border-b">
            <h2 class="text-xl font-bold text-indigo-600">Admin Panel</h2>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-indigo-50 rounded-md transition">
                📊 <span class="ml-2">Dashboard</span>
            </a>
            <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-indigo-50 rounded-md transition">
                👤 <span class="ml-2">Manage Users</span>
            </a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                🔓 Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 w-full min-h-screen">
        <!-- Top Header -->
        <header class="bg-white shadow flex items-center justify-between px-8 py-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Admin Dashboard</h1>
            </div>
            <div class="relative">
                <button class="flex items-center space-x-2 bg-gray-100 px-3 py-1.5 rounded hover:bg-gray-200">
                    <img src="{{ asset('images/admin-avatar.png') }}" alt="Admin" class="w-8 h-8 rounded-full object-cover">
                    <span class="text-sm text-gray-700">Admin</span>
                </button>
            </div>
        </header>

        <!-- Content Section -->
        <section class="p-8">
            @yield('content')
        </section>
    </main>

</body>
</html>
