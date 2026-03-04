@extends('layouts.app')

@section('content')
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffe6f0;
        }

        .container {
            max-width: 800px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h1, h3 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f3f3f3;
        }
    </style>

    <div class="container">
        <h1>{{ $owner->name }} {{ $owner->surname }}</h1>

        <h3>Cars</h3>

        @if($owner->cars->count())
            <table>
                <thead>
                <tr>
                    <th>Registration number</th>
                    <th>Brand</th>
                    <th>Model</th>
                </tr>
                </thead>
                <tbody>
                @foreach($owner->cars as $car)
                    <tr>
                        <td>{{ $car->reg_number }}</td>
                        <td>{{ $car->brand }}</td>
                        <td>{{ $car->model }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align:center;margin-top:20px;">No cars assigned</p>
        @endif
    </div>
@endsection
