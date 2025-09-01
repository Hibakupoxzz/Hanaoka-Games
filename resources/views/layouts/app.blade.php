<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    <script src="https://kit.fontawesome.com/e16c014aae.js" crossorigin="anonymous"></script>
    {{-- Pixel/Brutal Fonts (boleh ganti kapan-kapan) --}}
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg:#d5dce7;
            --ink:#000000;
            --yuzu-pink:#ff9999;      /* Yuzu's salmon pink */
            --yuzu-orange:#ff8c42;    /* Yuzu's halo orange */
            --midori-green:#4ade80;   /* Midori's green theme */
            --momoi-red:#ef4444;      /* Momoi's red theme */
            --alice-blue:#60a5fa;     /* Alice's blue theme */
            --millennium-yellow:#fbbf24; /* Millennium accent */
            --acc:#ff9999;            /* Primary: Yuzu pink */
            --acc-2:#ff8c42;          /* Secondary: Yuzu orange */
            --muted:#e6e6e6;
            --card:#ffffff;
        }
        * { box-sizing: border-box; }
        html,body{ height:100%; }
        body{
            margin:0;
            background:var(--bg);
            color:var(--ink);
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }

        /* Enhanced brutalism with Game Dev Department styling */
        .brut{
            border:4px solid var(--ink);
            box-shadow: 6px 6px 0 var(--ink);
        }
        .btn{
            display:inline-block;
            padding:12px 45px;
            border:4px solid var(--ink);
            background:#fff;
            text-decoration:none;
            color:var(--ink);
            font-weight:800;
            letter-spacing:.3px;
            box-shadow: 4px 4px 0 var(--ink);
            transition: transform .05s ease-in-out;
            margin: 3px;
            cursor: pointer;
        }
        .btn:hover{ transform: translate(-2px,-2px); }
        .btn.acc{ background:var(--acc); color:#fff; }
        .btn.ghost{ background:#fff

            ; }
        .chip{
            display:inline-block; padding:6px 10px; border:3px solid var(--ink);
            background:var(--acc-2); color:#000; font-weight:800; box-shadow:3px 3px 0 var(--ink);
        }

        /* Game Dev Department themed elements */
        .dev-badge {
            display:inline-block; padding:4px 8px; border:2px solid var(--ink);
            font-size:10px; font-weight:800; margin:2px;
            box-shadow:2px 2px 0 var(--ink);
        }
        .yuzu-badge { background:var(--yuzu-pink); }
        .midori-badge { background:var(--midori-green); }
        .momoi-badge { background:var(--momoi-red); color:#fff; }
        .alice-badge { background:var(--alice-blue); }

        /* Layout with sidebar */
        .wrap{ display:flex; min-height:100dvh; }
        .sidebar{
            width:280px; min-width:280px; padding:20px; background:#fff;
            border-right:4px solid var(--ink);
            position:sticky; top:0; align-self:flex-start; height:100dvh; overflow:auto;
        }
        .brand{
            font-family:"Press Start 2P", monospace;
            font-size:16px; line-height:1.2; margin:0 0 6px 0;
            color:var(--yuzu-pink);
        }
        .tagline{
            font-size:11px; margin:0 0 16px 0; color:#222;
            font-weight:600;
        }
        .nav a{
            display:block; padding:10px 12px; margin-bottom:8px; border:3px solid var(--ink);
            text-decoration:none; color:var(--ink); background:var(--card); font-weight:800;
        }
        .nav a:hover{ background:var(--muted); }

        .main{
            flex:1; padding:24px;
        }

        /* Card daftar game */
        .grid{ display:grid; grid-template-columns: repeat(auto-fill, minmax(295px,1fr)); gap:16px; }
        .card{
            background:var(--card); padding:12px; border:4px solid var(--ink); box-shadow:5px 5px 0 var(--ink);
        }
        .card .cover{
            aspect-ratio: 16/9; background: repeating-linear-gradient(45deg, #000 0 8px, #111 8px 16px);
            display:flex; align-items:center; justify-content:center; color:#fff; font-family:"Press Start 2P";
            margin-bottom:10px;
        }
        .card h3{ margin:6px 0 4px 0; font-size:18px; }
        .card .meta{ font-size:12px; opacity:.9; }

        /* Header top bar (opsional) */
        .topbar{
            display:flex; align-items:center; gap:10px; margin-bottom:16px;
        }
        .topbar input[type="search"]{
            flex:1; padding:12px; border:4px solid var(--ink); background:#fff; font-weight:700;
        }

        .nav-link {
            display:block; padding:6px 8px; margin-bottom:4px;
            border:2px solid var(--ink); text-decoration:none; color:var(--ink);
            background:var(--card); font-size:15px; font-weight:600;
        }

        .nav-link:hover { background:var(--muted); }

        /* Department member themed nav links */
        .nav-link.yuzu:hover { background:var(--yuzu-pink); }
        .nav-link.midori:hover { background:var(--midori-green); }
        .nav-link.momoi:hover { background:var(--momoi-red); color:#fff; }
        .nav-link.alice:hover { background:var(--alice-blue); }

        @media (max-width: 900px){
            .sidebar{ position:static; height:auto; width:100%; }
            .wrap{ flex-direction:column; }
        }
    </style>
    @stack('head')
</head>
<body>
<div class="wrap">
{{-- sidebar --}}
    <aside class="sidebar">
        <h1 class="brand">HANAOKA GAME</h1>
        <p class="tagline">Deploy your favorite game here.</p>

        <div style="margin-bottom:16px;">
            <span class="dev-badge yuzu-badge">YUZU - HEAD <i class="fa-solid fa-robot"></i> </span>
            <span class="dev-badge midori-badge">MIDORI - ART <i class="fa-solid fa-palette"></i></span>
            <span class="dev-badge momoi-badge">MOMOI - STORY <i class="fa-solid fa-book"></i></span>
            <span class="dev-badge alice-badge">ALICE - CODE <i class="fa-solid fa-code"></i></span>
        </div>

        <nav class="nav">
            @auth
                <div class="card" style="margin-top:16px; padding:10px; background:var(--yuzu-pink); border:3px solid var(--ink);">
                    <i class="fa-solid fa-user"></i>
                    <strong>{{ auth()->user()->name }}</strong>
                    <p style="margin:0; font-size:12px;">{{ auth()->user()->email }}</p>
                    <span class="dev-badge alice-badge" style="margin-top:4px;">DEVELOPER</span>
                </div>
            @endauth
                <a href="{{ route('home') }}" style="margin-top: 20px"><i class="fa-solid fa-store"></i> Dashboard</a>
            @auth
                <a href="{{ route('games.create') }}"><i class="fa-solid fa-upload"></i> Deploy Game</a>
                <a href="{{ route('logout') }}"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
            @else
                <a href="{{ route('auth.login') }}"><i class="fa-solid fa-circle-user"></i> Dev Login</a>
                <a href="{{ route('auth.register') }}"><i class="fa-solid fa-right-to-bracket"></i> Join Team</a>
            @endauth

        {{-- Game Development Department categories --}}
        <div class="card" style="margin-top:16px; padding:10px;">
            <h3 style="margin:0 0 8px 0; font-family:'Press Start 2P'; font-size:12px;"> TOP GAMES
            </h3>
            <a href="#" class="nav-link yuzu">RPG</a>
            <a href="#" class="nav-link midori">Platformer</a>
            <a href="#" class="nav-link momoi">Horor</a>
            <a href="#" class="nav-link alice">Sport</a>
            {{-- <a href="#" class="nav-link">🐛 Debug Zone</a>
            <a href="#" class="nav-link">🚀 Beta Testing</a> --}}
        </div>

        {{-- Millennium Academy reference --}}
        <div class="card" style="margin-top:16px; padding:8px; background:var(--millennium-yellow); border:3px solid var(--ink);">
            <p style="margin:0; font-family:'Press Start 2P'; font-size:10px; text-align:center;">
                {{-- MILLENNIUM<br>SCIENCE SCHOOL<br> --}}
                <span style="font-size:10px;">KICAU_ORGSPARK</span>
            </p>
        </div>
        </nav>
    </aside>

    {{-- Flash Messages --}}
    {{-- @if(session('success'))
        <div class="card" style="background:var(--midori-green); margin-bottom:16px; border:4px solid #000; padding:12px; font-weight:800;">
            ✅ {{ session('success') }}
        </div>
    @endif --}}

    @if(session('error'))
        <div class="card" style="background:var(--momoi-red); color:#fff; margin-bottom:16px; border:4px solid #000; padding:12px; font-weight:800;">
             {{ session('error') }}
        </div>
    @endif

    {{-- Konten utama --}}
    <main class="main">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
