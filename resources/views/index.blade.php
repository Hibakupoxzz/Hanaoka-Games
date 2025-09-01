@extends('layouts.app', ['title' => 'Hanaoka Games'])

@section('content')
    @if(session('success'))
        <div class="card" style="background:#e6ffe6; margin-bottom:16px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="topbar">
        <form action="{{ route('home') }}" method="GET" style="flex:1; display:flex; gap:10px;">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari game..." style="flex:1; padding:12px; border:4px solid #000;">
            <button class="btn ghost" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>
    </div>

    <div class="grid">
        @forelse($games as $game)
            <div class="card" style="">
                <div class="cover" style="background:#333 url('{{ $game->cover_path ? asset('storage/'.$game->cover_path) : '' }}') center/cover;">
                    @if(!$game->cover_path)
                        NO COVER
                    @endif
                </div>
                <h3 style="font-family:'Press Start 2P', monospace; font-size:14px; line-height:1.4;">
                    {{ $game->title }}
                </h3>
                <div class="meta">by {{ $game->user->name }}</div>
                <p style="font-size:14px;">{{ Str::limit($game->description, 100) }}</p>

                {{-- Tombol mainkan game --}}
                <a style="padding: 12px 52px; background-color: #ef4444; color: #fff"" class="btn" href="{{ route('games.play', $game) }}"><i class="fa-solid fa-gamepad"></i> Play</a>

                {{-- Tombol download ZIP --}}
                <a style="padding: 12px 30px; background-color: #4ade80; color: #fff" class="btn ghost" href="{{ asset('storage/'.$game->file_path) }}" download><i class="fa-solid fa-download"></i> Download</a>

                @auth
                    @if($game->user_id === auth()->id())

                        <a style="padding: 12px 54px; background-color: #60a5fa; color: #fff" class="btn" href="{{ route('games.edit', $game) }}"><i class="fa-solid fa-pen"></i> Edit</a>
                        <form action="{{ route('games.destroy', $game) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button style="padding: 12px 49px;" class="btn acc" type="submit" onclick="return confirm('Yakin hapus game ini?')"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <p>Belum ada game yang diupload.</p>
        @endforelse
    </div>
@endsection
