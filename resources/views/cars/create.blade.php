@extends('layouts.app')

@section('content')
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #ffe6f0; }
        .page-box { max-width: 500px; margin: 60px auto; background: #fff; padding: 30px 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 25px; color: #333; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 6px; border: 1px solid #ccc; }
        .btn-gray { width: 100%; background-color: #999; color: #fff; border: none; border-radius: 6px; padding: 10px; font-size: 15px; transition: .3s; }
        .btn-gray:hover { background-color: #777; }
    </style>

    <div class="page-box">
        <h1>Add Car</h1>

        <form method="POST" action="{{ route('cars.store') }}">
            @csrf

            <input type="text" name="reg_number" placeholder="Registration number" required>
            <input type="text" name="brand" placeholder="Brand" required>
            <input type="text" name="model" placeholder="Model" required>

            <select name="owner_id" required>
                <option value="">Select owner</option>
                @foreach($owners as $owner)
                    <option value="{{ $owner->id }}">{{ $owner->name }} {{ $owner->surname }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-gray">Create Car</button>
        </form>
    </div>
@endsection
