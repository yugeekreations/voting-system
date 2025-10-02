@extends('admin.layouts.app')



@section('content')
<div class="container mt-4">
    <h4>Contestants</h4>
    <a href="{{ route('admin.contestants.create') }}" class="btn btn-primary mb-3">Add Contestant</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Suptcy</th>
                <th>Country</th>
                <th>Votes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contestants as $contestant)
                <tr>
                    <td>
                        @if($contestant->image)
                            <img src="{{ asset('storage/' . $contestant->image) }}" width="60">
                        @endif
                    </td>
                    <td>{{ $contestant->name }}</td>
                    <td>{{ $contestant->supretendency_code }}</td>
                    <td>{{ $contestant->country ?? 'N/A' }}</td>

                    <td>{{ $contestant->votes_count }}</td>
                    <td>
                        <a href="{{ route('admin.contestants.edit', $contestant) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.contestants.destroy', $contestant) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
