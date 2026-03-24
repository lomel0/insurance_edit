@extends('layouts.app')

@section('content')
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #ffe6f0; }
        .page-box { max-width: 900px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-gray { background-color: #999; color: #fff; border: none; border-radius: 6px; }
        .btn-gray:hover { background-color: #777; color: #fff; }
    </style>

    <div class="page-box">
        <h2 class="mb-4">Cars</h2>

        @auth
            @if(auth()->user()->role === 'editor')
                <a href="{{ route('cars.create') }}" class="btn btn-gray mb-3">Add Car</a>
            @endif
        @endauth

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Reg Number</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Owner</th>
                <th width="200">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($cars as $car)
                <tr>
                    <td>{{ $car->reg_number }}</td>
                    <td>{{ $car->brand }}</td>
                    <td>{{ $car->model }}</td>
                    <td>{{ $car->owner->name }} {{ $car->owner->surname }}</td>
                    <td>
                        @if(auth()->user()->role === 'editor')
                            <a href="{{ route('cars.edit', $car) }}" class="btn btn-sm btn-secondary">Edit</a>

                            <form action="{{ route('cars.destroy', $car) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this car?')">Delete</button>
                            </form>
                        @else
                            <span class="text-muted">View only</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
