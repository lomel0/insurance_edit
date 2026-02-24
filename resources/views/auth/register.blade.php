@extends('layouts.app')

@section('content')
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #ffe6f0;
        }

        .container {
            max-width: 450px;
            margin: 80px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .btn-primary {
            background-color: #999999;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            width: 100%;
            color: #fff;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #777777;
        }

        input {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 100%;
            margin-bottom: 15px;
        }

        .top-nav {
            text-align: center;
            margin-bottom: 30px;
        }

        .top-nav a {
            color: #333;
            font-weight: 600;
            text-decoration: none;
        }

        .top-nav a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="container">
        <div class="top-nav">
            <a href="{{ url('/owners') }}">Laravel</a>
        </div>

        <h2>Register</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input id="name" type="text" name="name" placeholder="Name" required autofocus>
            <input id="email" type="email" name="email" placeholder="Email Address" required>
            <input id="password" type="password" name="password" placeholder="Password" required>
            <input id="password-confirm" type="password" name="password_confirmation" placeholder="Confirm Password" required>

            <button type="submit" class="btn-primary">Register</button>
        </form>
    </div>
@endsection
