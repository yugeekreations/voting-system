<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vote for {{ $contestant->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="shortcut icon" href="{{ asset('storage/images/chc-logo.png') }}" type="image/x-icon">

</head>
<body>
<div class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
    <div class="bg-white shadow-lg rounded-lg w-full max-w-2xl p-6">
        <!-- Error Messages -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Back Navigation -->
        <div class="mb-4">
            <a href="{{ url()->previous() }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                Back
            </a>
        </div>
        
        <div class="text-center mb-6">
            <img src="{{ asset('storage/contestant-pictures/' . $contestant->picture) }}" 
                 alt="{{ $contestant->name }}" 
                 class="w-32 h-32 rounded-full mx-auto object-cover">
            <h2 class="text-2xl font-bold mt-4">{{ $contestant->name }}</h2>
            <p class="text-sm text-gray-500">Supretendency: {{ $contestant->supretendency_code }}</p>
        </div>

        <form method="POST" action="{{ route('votes.store') }}" onsubmit="return showReminder(event)" class="space-y-4">
            @csrf
            <input type="hidden" name="contestant_id" value="{{ $contestant->id }}">

            <div>
                <label class="block text-gray-700 mb-1">Full Name</label>
                <input type="text" name="voter_name" 
                       value="{{ old('voter_name') }}"
                       placeholder="Enter Your Full Name" 
                       class="w-full border rounded p-2 @error('voter_name') border-red-500 @enderror" 
                       required>
                @error('voter_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Email</label>
                <input type="email" name="voter_email" 
                       value="{{ old('voter_email') }}"
                       placeholder="Enter your email address" 
                       class="w-full border rounded p-2 @error('voter_email') border-red-500 @enderror" 
                       required>
                @error('voter_email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Number of Votes (₦250 per vote)</label>
                <input type="number" id="number_of_votes" name="number_of_votes" 
                       value="{{ old('number_of_votes', 0) }}"
                       placeholder="0" 
                       class="w-full border rounded p-2 @error('number_of_votes') border-red-500 @enderror" 
                       min="1" max="100" required>
                @error('number_of_votes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-2">
                <label>Total Amount to Pay:</label>
                <p id="voteAmount" class="text-primary font-weight-bold">₦0</p>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition w-full">
                Proceed to Paystack
            </button>
        </form>

        <section class=" text-center py-4 mt-10">
    <p class="text-sm text-gray-600">
        &copy; {{ date('Y') }} Youth Ambassador Voting Platform. All rights reserved. |
        powered by
        <a href="https://yugeekreations.tech" target="_blank" rel="noopener noreferrer">
    <img src="{{ asset('storage/images/logo.svg') }}" alt="Yugee" class="inline h-4 ml-1">
</a>

    </p>
</section>
    </div>
</div>

<script>
    const voteInput = document.getElementById('number_of_votes');
    const voteAmount = document.getElementById('voteAmount');

    voteInput.addEventListener('input', function () {
        const votes = parseInt(this.value) || 0;
        const amount = votes * 250;
        voteAmount.textContent = '₦' + amount.toLocaleString();
    });

    function showReminder(event) {
        event.preventDefault(); // stop form for now

        const votes = parseInt(document.getElementById('number_of_votes').value) || 0;
        const amount = votes * 250;

        if (votes < 1) {
            Swal.fire('Oops!', 'Please enter at least 1 vote.', 'warning');
            return false;
        }

        Swal.fire({
            title: 'Payment Reminder',
            html: `You are voting <strong>${votes}</strong> time(s).<br><br>
                   The total amount is <strong>₦${amount.toLocaleString()}</strong>.<br><br>
                   Please ensure this amount matches what you input during payment.`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Continue to Payment',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit(); // submit form
            }
        });

        return false; // prevent form until user confirms
    }
</script>

</body>
</html>