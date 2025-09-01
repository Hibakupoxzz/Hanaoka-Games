<?php

namespace App\Http\Controllers;

use ZipArchive;
use App\Models\Game;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class GameController extends Controller
{
    /**
     * List semua game
     */
    public function index(Request $request)
    {
        $query = Game::with('user')->latest();

        if ($request->has('q') && $request->q != '') {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $games = $query->get();

        // Ubah ini sesuai dengan lokasi view file Anda
        return view('index', compact('games')); // atau tetap 'index' jika file ada
    }
    /* Form upload game */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Simpan game baru (upload & ekstrak ZIP)
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'file' => 'required|mimes:zip|max:512000', // max 500MB
            'cover' => 'nullable|image|mimes:jpg,png,gif|max:2048'
        ]);

        // buat folder unik untuk game
        $folder = Str::slug($request->title) . '-' . time();
        $publicPath = public_path("games/{$folder}");
        File::makeDirectory($publicPath, 0755, true, true);

        // ekstrak ZIP
        $zip = new ZipArchive;
        if ($zip->open($request->file('file')->getRealPath()) === true) {
            $zip->extractTo($publicPath);
            $zip->close();
        } else {
            return back()->withErrors(['file' => 'Gagal membuka ZIP file']);
        }

        // hapus file PHP (keamanan)
        foreach (File::allFiles($publicPath) as $f) {
            if (in_array($f->getExtension(), ['php', 'phtml'])) {
                File::delete($f->getPathname());
            }
        }

        // upload cover (opsional)
        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        // simpan ke database
        $game = Game::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'folder' => $folder,
            'cover_path' => $coverPath
        ]);

        return redirect()->route('home')->with('success', 'Game berhasil diupload!');
    }

    /**
     * Form edit game
     */
    public function edit(Game $game)
    {
        if ($game->user_id != Auth::id()) {
            abort(403);
        }

        return view('games.edit', compact('game'));
    }

    /**
     * Update game
     */
    public function update(Request $request, Game $game)
    {
        if ($game->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'file' => 'nullable|mimes:zip|max:512000',
            'cover' => 'nullable|image|mimes:jpg,png,gif|max:2048'
        ]);

        $folder = $game->folder;

        // kalau ada file ZIP baru, replace folder
        if ($request->hasFile('file')) {
            $folder = Str::slug($request->title) . '-' . time();
            $publicPath = public_path("games/{$folder}");
            File::makeDirectory($publicPath, 0755, true, true);

            $zip = new ZipArchive;
            if ($zip->open($request->file('file')->getRealPath()) === true) {
                $zip->extractTo($publicPath);
                $zip->close();
            }

            foreach (File::allFiles($publicPath) as $f) {
                if (in_array($f->getExtension(), ['php', 'phtml'])) {
                    File::delete($f->getPathname());
                }
            }
        }

        $coverPath = $game->cover_path;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $game->update([
            'title' => $request->title,
            'description' => $request->description,
            'folder' => $folder,
            'cover_path' => $coverPath
        ]);

        return redirect()->route('home')->with('success', 'Game berhasil diupdate!');
    }

    /**
     * Hapus game
     */
    public function destroy(Game $game)
    {
        if ($game->user_id != Auth::id()) {
            abort(403);
        }

        $publicPath = public_path("games/{$game->folder}");
        if (File::exists($publicPath)) {
            File::deleteDirectory($publicPath);
        }

        $game->delete();
        return redirect()->route('home')->with('success', 'Game berhasil dihapus!');
    }

    /**
     * Mainkan game via iframe
     */
    public function play(Game $game)
    {
        return view('games.play', compact('game'));
    }
}
