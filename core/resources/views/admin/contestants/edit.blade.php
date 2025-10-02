@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Edit Contestant</h4>
    <form method="POST" action="{{ route('admin.contestants.update', $contestant) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input name="name" value="{{ $contestant->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Suptcy</label>
            <input name="supretendency_code" value="{{ $contestant->supretendency_code }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Country</label>
            <input name="country" value="{{ $contestant->country }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            @if($contestant->picture)
                <img src="{{ asset('storage/contestant_pictures/' . $contestant->picture) }}" width="100">
            @endif
        </div>

        <div class="mb-3">
            <label>Change Image (optional)</label>
            <input type="file" name="picture" class="form-control">
        </div>


        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
