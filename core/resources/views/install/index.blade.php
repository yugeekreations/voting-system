<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Install Voting System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center px-4">

    <form action="{{ route('install.run') }}" method="POST" class="w-full max-w-2xl bg-white p-8 rounded-2xl shadow-xl">
        @csrf
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">🔧 Install Voting System</h2>
            <p class="text-sm text-gray-500 mt-1">Fill in the details to set up your application</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">App Name</label>
                <input name="app_name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Voting App" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">DB Host</label>
                <input name="db_host" value="127.0.0.1" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">DB Name</label>
                <input name="db_name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">DB Username</label>
                <input name="db_user" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">DB Password</label>
                <input name="db_pass" type="password" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200">
            </div>
        </div>

        <hr class="my-6">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Email</label>
                <input name="admin_email" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="admin@example.com" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Password</label>
                <input name="admin_password" type="password" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" required>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 transition text-white font-medium px-6 py-2 rounded-lg shadow">
                🚀 Install Now
            </button>
        </div>
    </form>

</body>
</html>
