<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contestant;
use Illuminate\Support\Facades\DB;
use App\Models\Vote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $contestantCount = Contestant::count();

        $totalVotes = DB::table('votes')->sum('number_of_votes');

        $topVoter = Contestant::withSum('votes', 'number_of_votes')
    ->orderByDesc('votes_sum_number_of_votes')
    ->first();


        return view('admin.dashboard', [
            'contestantCount' => $contestantCount,
            'totalVotes' => $totalVotes,
            'topVoter' => $topVoter,
        ]);
    }
}
