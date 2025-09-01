@extends('layouts.app', ['title' => 'Mainkan Game 1'])

@section('content')
<div style="width:100%; height:100vh; display:flex; justify-content:center; align-items:center; background:#111;">
    <iframe src="{{ asset('unity/game1/index.html') }}"
            style="width:100%; height:100%; max-width:1280px; max-height:720px; border:none; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.5);">
    </iframe>
</div>
@endsection
