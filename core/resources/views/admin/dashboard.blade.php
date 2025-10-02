@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Admin Dashboard</h1>
    </div>

    <div class="row">
        <!-- Total Contestants -->
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Contestants</h5>
                    <p class="card-text">{{ $contestantCount }}</p>
                </div>
            </div>
        </div>

        <!-- Total Votes -->
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Votes</h5>
                    <p class="card-text">{{ $totalVotes }}</p>
                </div>
            </div>
        </div>

       
        @if ($topVoter)
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Top Contestant</h5>
                <p class="card-text">{{ $topVoter->name }} ({{ $topVoter->votes_sum_number_of_votes ?? 0 }} votes)</p>
            </div>
        </div>
    </div>
    @endif

@endsection
