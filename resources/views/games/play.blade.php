@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-2">{{ $game->title }}</h1>
    <p class="mb-4">{{ $game->description }}</p>

    <div class="w-full" style="height: 80vh;">
        <iframe src="{{ url('games/'.$game->folder.'/index.html') }}"
            style="width:100%; height:100%; border:0;" allowfullscreen></iframe>
    </div>
</div>
@endsection
