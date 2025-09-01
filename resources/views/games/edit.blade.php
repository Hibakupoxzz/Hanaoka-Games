@extends('layouts.app')

@section('content')
<style>
    /* Game Development Department themed form styling */
    .brutal-box {
        background: var(--card);
        border: 4px solid var(--ink);
        box-shadow: 8px 8px 0 var(--ink);
        padding: 24px;
        margin: 0 auto;
        max-width: 600px;
    }

    .pixel-title {
        font-family: "Press Start 2P", monospace;
        font-size: 24px;
        margin: 0 0 20px 0;
        text-align: center;
        color: var(--yuzu-pink);
        text-shadow: 2px 2px 0 var(--ink);
    }

    .brutal-form {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .brutal-form label {
        font-weight: 800;
        font-size: 14px;
        margin-bottom: 6px;
        display: block;
        color: var(--ink);
    }

    .brutal-form input[type="text"],
    .brutal-form textarea,
    .brutal-form input[type="file"] {
        padding: 12px;
        border: 3px solid var(--ink);
        background: #fff;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 3px 3px 0 var(--ink);
        width: 100%;
    }

    .brutal-form input[type="text"]:focus,
    .brutal-form textarea:focus {
        outline: none;
        background: var(--yuzu-pink);
        color: #fff;
    }

    .brutal-form textarea {
        resize: vertical;
        min-height: 120px;
        font-family: inherit;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
        justify-content: center;
    }

    .btn {
        display: inline-block;
        padding: 12px 20px;
        border: 4px solid var(--ink);
        background: #fff;
        text-decoration: none;
        color: var(--ink);
        font-weight: 800;
        font-size: 14px;
        box-shadow: 4px 4px 0 var(--ink);
        transition: transform 0.1s ease;
        cursor: pointer;
    }

    .btn:hover {
        transform: translate(-2px, -2px);
    }

    .btn.acc {
        background: var(--momoi-red);
        color: #fff;
    }

    /* Department member themed elements */
    .dev-section {
        border: 2px solid var(--ink);
        padding: 12px;
        margin: 16px 0;
        background: #f9f9f9;
    }

    .dev-tips {
        font-size: 12px;
        color: #666;
        font-style: italic;
        margin-top: 4px;
    }
</style>

<div class="main brutal-box">
    {{-- Game Development Department themed title --}}
    <h1 class="pixel-title">🛠️ Edit Game Project</h1>

    {{-- Department workflow reference --}}
    <div class="dev-section" style="background: var(--alice-blue); color: #000; margin-bottom: 20px;">
        <strong>💻 ALICE'S CODING WORKFLOW:</strong> Update → Test → Debug → Deploy
    </div>

    <form action="{{ route('games.update', $game) }}" method="POST" enctype="multipart/form-data" class="brutal-form">
        @csrf
        @method('PUT')

        {{-- Yuzu (Head) section for game title --}}
        <div class="dev-section" style="border-color: var(--yuzu-orange);">
            <label for="title">🎯 Game Title (Yuzu's Project Management)</label>
            <input type="text" id="title" name="title" value="{{ old('title', $game->title) }}" required
                   placeholder="Enter your indie game title...">
            <div class="dev-tips">💡 Yuzu says: Keep it catchy and memorable for players!</div>
            @error('title')
                <p style="color: var(--momoi-red); font-weight: 800; margin-top: 4px;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Momoi (Story) section for description --}}
        <div class="dev-section" style="border-color: var(--momoi-red);">
            <label for="description">📝 Game Description (Momoi's Scenario Writing)</label>
            <textarea id="description" name="description" rows="5" required
                      placeholder="Describe your game's story, mechanics, and what makes it special...">{{ old('description', $game->description) }}</textarea>
            <div class="dev-tips">📖 Momoi says: Tell a compelling story that hooks players from the start!</div>
            @error('description')
                <p style="color: var(--momoi-red); font-weight: 800; margin-top: 4px;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Alice (Programming) section for file upload --}}
        <div class="dev-section" style="border-color: var(--alice-blue);">
            <label for="file">📦 Update Game Build (Alice's Code Deployment)</label>
            <input type="file" id="file" name="file" accept=".zip">
            <div class="dev-tips">💻 Alice says: Make sure your build is tested and optimized before deployment!</div>
            @error('file')
                <p style="color: var(--momoi-red); font-weight: 800; margin-top: 4px;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Midori (Art) inspired visual section --}}
        <div class="dev-section" style="border-color: var(--midori-green); background: var(--midori-green); color: #000;">
            <strong>🎨 MIDORI'S ART TIP:</strong> Don't forget to update your game's visual assets and screenshots after code changes!
        </div>

        <div class="form-actions">
            <button type="submit" class="btn" style="background: var(--yuzu-pink); color: #fff;">
                💾 Deploy Changes
            </button>
            <a href="{{ route('games.index') }}" class="btn acc">
                ❌ Cancel & Return
            </a>
        </div>
    </form>

    {{-- Department collaboration footer --}}
    <div style="margin-top: 24px; text-align: center; font-size: 12px; color: #666;">
        <p>🤝 <strong>Millennium Game Development Department</strong></p>
        <p>Yuzu • Midori • Momoi • Alice - Working together to create amazing games!</p>
    </div>
</div>
@endsection
