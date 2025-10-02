<?php

namespace App\Http\Controllers;

use App\Models\Contestant;
use App\Models\Vote;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $contestants = Contestant::with('votes')->get(); // eager load votes
        $topContestants = Contestant::withSum(['votes as successful_votes_sum' => function ($query) {
            $query->where('payment_status', 'success');
        }], 'number_of_votes')->orderByDesc('successful_votes_sum')->take(3)->get();

        $totalVotes = Vote::where('payment_status', 'success')->sum('number_of_votes');

        return view('landing', [
            'contestants' => $contestants,
            'totalVotes' => $totalVotes,
            'topContestants' => $topContestants,
        ]);
    }
}
