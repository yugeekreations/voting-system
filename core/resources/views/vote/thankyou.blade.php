@extends('layouts.app')

@section('content')
<div class="container text-center">
    <h2>Thank you, {{ $vote->voter_name }}!</h2>
    <p>Your vote for contestant ID {{ $vote->contestant_id }} has been recorded.</p>
    <p>You cast <strong>{{ $vote->number_of_votes }}</strong> votes.</p>
    <p>A confirmation email has been sent to {{ $vote->voter_email }}.</p>
</div>
@endsection
