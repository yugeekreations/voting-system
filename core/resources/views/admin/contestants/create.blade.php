@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Add Contestant</h4>
    <form method="POST" action="{{ route('admin.contestants.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Suptcy</label>
            <input name="supretendency_code" class="form-control">
        </div>

        <div class="mb-3">
            <label>Country</label>
            <input name="country" class="form-control">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="picture" class="form-control">
        </div>

        <button class="btn btn-success">Add Contestant</button>
    </form>
</div>
@endsection
