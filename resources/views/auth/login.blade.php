@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="card" style="max-width:400px; margin:auto;">
    <h2 style="margin:0 0 16px 0;">🔑 Login</h2>

    @if ($errors->any())
        <div class="card" style="background:#ffe6e6; margin-bottom:12px;">
            <strong>Error:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('auth.login.post') }}" method="POST">
        @csrf
        <label>Email</label>
        <input type="email" name="email" required style="width:100%;padding:10px;border:3px solid #000;margin-bottom:10px;">

        <label>Password</label>
        <input type="password" name="password" required style="width:100%;padding:10px;border:3px solid #000;margin-bottom:10px;">

        <button class="btn acc" type="submit">Login</button>
    </form>
</div>
@endsection
