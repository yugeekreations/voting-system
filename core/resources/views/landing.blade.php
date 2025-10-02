<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Youth Ambassador</title>
    <script src="https://cdn.tailwindcss.com"></script>
        <link rel="shortcut icon" href="{{ asset('storage/images/chc-logo.png') }}" type="image/x-icon">

</head>
<body class="bg-gray-100 text-gray-800">

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif
<!-- Header -->
<!-- Header -->
<header class="bg-white shadow py-4 px-6">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center space-x-2">
            <img src="{{ asset('storage/images/chc-logo.png') }}" alt="Logo" class="h-10 w-auto">
            <span class="text-2xl font-bold text-gray-800">Youth Ambassador</span>
        </div>

      

        <!-- Admin Login Icon -->
        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5.121 17.804A4 4 0 011 14V6a2 2 0 012-2h7m13 7h-6m0 0l3-3m-3 3l3 3" />
            </svg>
        </a>
    </div>

    <!-- Banner Title -->
    <div class="mt-6 text-center bg-blue-50 rounded-lg py-4 px-4">
        <h1 class="text-3xl font-bold text-gray-800">Voting Platform</h1>
        <p class="text-sm text-gray-600 mt-1">Select a contestant to vote for</p>
    </div>

</header>



<!-- Section 2: Statistics – Single Row Modern Style -->
<section class="bg-gradient-to-r from-blue-100 via-white to-blue-100 py-16">
    <h2 class="text-3xl font-bold text-center text-blue-900 mb-12">📊 Live Voting Statistics</h2>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 px-6 text-center">
        <!-- Total Votes -->
        <div class="flex flex-col items-center border-b-4 border-blue-500 pb-4">
            <div class="text-4xl text-blue-600 animate-pulse mb-2">🗳️</div>
            <p class="text-sm uppercase tracking-wider text-gray-500">Total Votes</p>
            <h3 class="text-4xl font-bold text-blue-900">{{ $totalVotes }}</h3>
        </div>

        <!-- Total Contestants -->
        <div class="flex flex-col items-center border-b-4 border-green-500 pb-4">
            <div class="text-4xl text-green-600 animate-bounce mb-2">👥</div>
            <p class="text-sm uppercase tracking-wider text-gray-500">Total Contestants</p>
            <h3 class="text-4xl font-bold text-green-900">{{ $contestants->count() }}</h3>
        </div>

        <!-- Top 3 -->
        <div class="flex flex-col items-center border-b-4 border-yellow-400 pb-4">
            <div class="text-4xl text-yellow-500 animate-spin-slow mb-2">🏆</div>
            <p class="text-sm uppercase tracking-wider text-gray-500 mb-2">Top 3</p>
            <ol class="text-gray-800 text-left list-decimal space-y-1 text-sm">
                @foreach($topContestants as $contestant)
                    <li><strong>{{ $contestant->name }}</strong> – {{ $contestant->votes_sum_number_of_votes ?? 0 }}</li>
                @endforeach

                @for($i = count($topContestants); $i < 3; $i++)
                    <li><strong>N/A</strong> – 0</li>
                @endfor
            </ol>
        </div>
    </div>
</section>

<style>
@keyframes spin-slow {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.animate-spin-slow {
    animation: spin-slow 6s linear infinite;
}
</style>




<section class="py-12 max-w-7xl mx-auto px-4">
    <h2 class="text-2xl font-semibold mb-6">Meet the Contestants</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($contestants as $contestant)
            <div class="relative group rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300">
                <!-- Full Image -->
                <img src="{{ asset('storage/contestant-pictures/' . $contestant->picture) }}"
                     alt="{{ $contestant->name }}"
                     class="w-full h-80 object-cover">

                <!-- Overlay Info -->
                <div class="absolute bottom-0 w-full bg-black/50 backdrop-blur-sm text-white p-4">
                    <h3 class="text-lg font-bold">{{ $contestant->name }}</h3>
                    <p class="text-sm text-gray-200">Supretendency: {{ $contestant->supretendency_code }}</p>
                    <p class="text-sm text-gray-200">Country: {{ $contestant->country }}</p>
                    <div class="flex items-center justify-between mt-2">
                        <p class="text-sm text-blue-300 font-semibold">Votes: {{ $contestant->votes()->where('payment_status', 'success')->sum('number_of_votes') }}
</p>
                        <a href="{{ route('vote.page', $contestant->id) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded">Vote Now</a>
                    </div>
                </div>

                <!-- Zoom Button -->
                <button onclick="openImageModal('{{ asset('storage/contestant_pictures/' . $contestant->picture) }}')"
                    class="absolute top-2 right-2 bg-black/50 p-2 rounded-full opacity-0 group-hover:opacity-100 transition">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 10l4.553 4.553M17.553 17.553L13 13M10 15H6a2 2 0 01-2-2V6a2 2 0 012-2h7a2 2 0 012 2v4" />
                    </svg>
                </button>
            </div>
        @endforeach
    </div>
</section>


<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
    <img id="modalImage" src="" class="max-w-full max-h-full rounded-lg shadow-lg">
    <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl">&times;</button>
</div>




<!-- Section 3: How to Vote -->
<section class="py-12 max-w-5xl mx-auto px-4">
    <h2 class="text-2xl font-semibold text-center mb-6">How to Vote</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-bold text-lg mb-2">1. Select Contestant</h3>
            <p class="text-gray-600">Browse the contestants and pick your favorite.</p>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-bold text-lg mb-2">2. Fill Voting Form</h3>
            <p class="text-gray-600">Enter your name, email, and number of votes.</p>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-bold text-lg mb-2">3. Pay & Submit</h3>
            <p class="text-gray-600">Make payment via Paystack and your vote is counted.</p>
        </div>
    </div>
</section>

<section class="bg-gray-100 text-center py-4 mt-10">
    <p class="text-sm text-gray-600">
        &copy; {{ date('Y') }} Youth Ambassador Voting Platform. All rights reserved. |
        powered by
        <a href="https://yugeekreations.tech" target="_blank" rel="noopener noreferrer">
    <img src="{{ asset('storage/images/logo.svg') }}" alt="Yugee" class="inline h-4 ml-1">
</a>

    </p>
</section>


<!-- image zoom -->
<script>
    function openImageModal(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
    }
</script>


</body>
</html>
