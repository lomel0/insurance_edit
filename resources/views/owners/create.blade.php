@extends('layouts.app')

@section('content')
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffe6f0;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .btn {
            border-radius: 6px;
            border: none;
            padding: 10px 20px;
            font-size: 15px;
            transition: 0.3s;
        }

        .btn-success {
            background-color: #999999;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #777777;
        }

        .btn-secondary {
            background-color: #cccccc;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #aaaaaa;
        }

        input {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 100%;
            margin-bottom: 15px;
        }
    </style>

    <div class="container">
        <h1>{{ isset($owner) ? 'Edit Owner' : 'Add Owner' }}</h1>

        <form action="{{ isset($owner) ? route('owners.update', $owner->id) : route('owners.store') }}" method="POST">
            @csrf
            @if(isset($owner))
                @method('PUT')
            @endif
            <input type="text" name="name" placeholder="Name" value="{{ $owner->name ?? '' }}" required>
            <input type="text" name="surname" placeholder="Surname" value="{{ $owner->surname ?? '' }}" required>
            <button type="submit" class="btn btn-success">{{ isset($owner) ? 'Update' : 'Add' }}</button>
            <a href="{{ route('owners.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
