<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Youth Ambassador</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
        <link rel="shortcut icon" href="{{ asset('storage/images/chc-logo.png') }}" type="image/x-icon">

</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-xl shadow-md p-8">
        <div class="text-center mb-6">
            <img src="{{ asset('storage/images/chc-logo.png') }}" alt="Logo" class="h-12 mx-auto mb-2">
            <h1 class="text-2xl font-bold text-gray-800">Login to Admin Panel</h1>
            <p class="text-sm text-gray-500">Enter your credentials to continue</p>
        </div>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring focus:ring-indigo-300">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring focus:ring-indigo-300">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" name="remember"
                           class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition">
                Log In
            </button>
        </form>

        <div class=" text-center py-4 mt-10">
    <p class="text-sm text-gray-600">
        &copy; {{ date('Y') }} Voting System. All rights reserved. |
        powered by
        <a href="https://yugeekreations.tech" target="_blank" rel="noopener noreferrer">
            <img src="{{ asset('storage/images/logo.svg') }}" alt="Yugee" class="inline h-4 ml-1">
        </a>

    </p>
        </div>
    </div>

</body>
</html>
