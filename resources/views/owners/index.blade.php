@extends('layouts.app')

@section('content')
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffe6f0;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .btn {
            border-radius: 6px;
            border: none;
            padding: 10px 20px;
            font-size: 15px;
            transition: 0.3s;
        }

        .btn-primary {
            background-color: #999999;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #777777;
        }

        .btn-warning {
            background-color: #cccccc;
            color: #333;
        }

        .btn-warning:hover {
            background-color: #aaaaaa;
        }

        .btn-danger {
            background-color: #e0e0e0;
            color: #333;
        }

        .btn-danger:hover {
            background-color: #c0c0c0;
        }

        .btn-success {
            background-color: #999999;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #777777;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        table th {
            background-color: #f8f8f8;
            color: #555;
            font-weight: 600;
            padding: 12px;
            border-radius: 6px;
        }

        table td {
            background-color: #fdfdfd;
            padding: 12px;
            color: #555;
            border-radius: 6px;
        }

        table tr {
            transition: 0.3s;
        }

        table tr:hover td {
            background-color: #ffe6f0;
        }

        .alert-success {
            text-align: center;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 20px;
        }

        form input {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 100%;
        }
    </style>

    <div class="container">
        <h1>Car Owners</h1>

        <a href="{{ route('owners.create') }}" class="btn btn-success mb-3">Add Owner</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($owners as $owner)
                <tr>
                    <td>{{ $owner->id }}</td>
                    <td>{{ $owner->name }}</td>
                    <td>{{ $owner->surname }}</td>
                    <td>
                        <a href="{{ route('owners.edit', $owner->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this owner?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
