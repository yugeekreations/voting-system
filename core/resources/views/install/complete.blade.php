<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 flex items-center justify-center px-4">
    <div class="bg-white max-w-md w-full rounded-2xl shadow-xl p-8 text-center">
        <div class="flex justify-center mb-4">
            <div class="bg-green-100 text-green-600 rounded-full p-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Installation Successful!</h1>
        <p class="text-gray-600 mb-6">Your voting system is now ready to use.</p>
        <div class="flex justify-center gap-4">
            <a href="{{ url('/') }}" class="bg-green-600 hover:bg-green-700 transition text-white px-6 py-2 rounded-lg shadow">
                Go to Frontend
            </a>
            <a href="{{ route('admin.login') }}" class="bg-blue-600 hover:bg-blue-700 transition text-white px-6 py-2 rounded-lg shadow">
                Go to Admin
            </a>
        </div>
    </div>
</div>
