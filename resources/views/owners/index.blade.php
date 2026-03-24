@extends('layouts.app')

@section('content')
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #ffe6f0; }
        .page-box { max-width: 900px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-gray { background-color: #999; color: #fff; border: none; border-radius: 6px; }
        .btn-gray:hover { background-color: #777; color: #fff; }
    </style>

    <div class="page-box">
        <h2 class="mb-4">Owners</h2>

        @auth
            @if(auth()->user()->role === 'editor')
                <div class="mb-3 d-flex gap-2">
                    <a href="{{ route('owners.create') }}" class="btn btn-gray">Add Owner</a>
                    <a href="{{ route('cars.create') }}" class="btn btn-gray">Add Car</a>
                </div>
            @endif
        @endauth

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
            <tr>
                <th width="80">ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th width="240">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($owners as $owner)
                <tr>
                    <td>{{ $owner->id }}</td>
                    <td>{{ $owner->name }}</td>
                    <td>{{ $owner->surname }}</td>
                    <td>
                        <a href="{{ route('owners.show', $owner) }}" class="btn btn-sm btn-info">View</a>

                        @if(auth()->user()->role === 'editor')
                            <a href="{{ route('owners.edit', $owner) }}" class="btn btn-sm btn-secondary">Edit</a>

                            <form action="{{ route('owners.destroy', $owner) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this owner?')">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
