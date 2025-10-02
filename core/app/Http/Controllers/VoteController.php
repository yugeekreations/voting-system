<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Contestant;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class VoteController extends Controller
{
    public function showVoteForm(Contestant $contestant)
    {
        return view('vote', compact('contestant'));
    }

    public function store(Request $request)
    {
        \Log::debug('Form submission data:', $request->all());
        
        $validatedData = $request->validate([
            'contestant_id' => 'required|exists:contestants,id',
            'voter_name' => 'required|string|max:255',
            'voter_email' => 'required|email|max:255',
            'number_of_votes' => 'required|integer|min:1|max:100',
        ]);

        try {
            $amount = $validatedData['number_of_votes'] * 250;
            $reference = 'VOTE-' . Str::uuid();

            $vote = Vote::create([
                'contestant_id' => $validatedData['contestant_id'],
                'voter_name' => $validatedData['voter_name'],
                'voter_email' => $validatedData['voter_email'],
                'number_of_votes' => $validatedData['number_of_votes'],
                'amount_paid' => $amount,
                'payment_reference' => $reference,
                'payment_status' => 'pending',
            ]);

            Session::put('vote_id', $vote->id);

            $paystackParams = [
                'email' => $validatedData['voter_email'],
                'amount' => $amount * 100,
                'reference' => $reference,
                'callback_url' => route('payment.callback'),
                'metadata' => json_encode([
                    'vote_id' => $vote->id,
                    'contestant_id' => $validatedData['contestant_id'],
                    'voter_name' => $validatedData['voter_name'],
                    'number_of_votes' => $validatedData['number_of_votes']
                ])
            ];

            return redirect()->away('https://paystack.com/pay/youth-ambassador?' . http_build_query($paystackParams));

        } catch (\Exception $e) {
            \Log::error('Vote processing error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

   public function handleCallback(Request $request)
    {
        $reference = $request->query('reference');

        if (!$reference) {
            return redirect()->route('home')->with('error', 'Payment reference not found');
        }

        try {
            $vote = Vote::where('payment_reference', $reference)->firstOrFail();
            
            $vote->update([
                'payment_status' => 'success',
                'paid_at' => now(),
            ]);

            Mail::to($vote->voter_email)->send(new \App\Mail\VoteSuccessMail($vote));

            // Redirect to landing page with success message
            return redirect()->route('landing')->with('success', 'Payment successful! Thank you for voting.');

        } catch (\Exception $e) {
            Log::error('Payment callback error: ' . $e->getMessage());
            return redirect()->route('landing')->with('error', 'Error processing your payment. Please contact support.');
        }
    }

    public function thankYou()
    {
        if (!Session::has('vote_id')) {
            return redirect()->route('landing');
        }

        $vote = Vote::find(Session::get('vote_id'));

        if (!$vote) {
            return redirect()->route('landing');
        }

        Session::forget('vote_id');

        // Redirect to landing page instead of showing thank you page
        return redirect()->route('landing')->with('success', 'Thank you for voting!');
    }
}