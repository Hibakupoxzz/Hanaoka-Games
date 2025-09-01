@extends('layouts.app', ['title' => 'Upload Game'])

@section('content')
<div class="card" style="max-width:500px; margin:auto;">
    <h2 style="margin-bottom:16px;">⏫ Upload Game</h2>

    @if ($errors->any())
        <div class="card" style="background:#ffe6e6; margin-bottom:12px;">
            <strong>Error:</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
        @csrf

        <label>Judul Game *</label>
        <input type="text"
               name="title"
               value="{{ old('title') }}"
               required
               maxlength="200"
               style="width:100%;padding:10px;border:3px solid #000;margin-bottom:10px;"
               placeholder="Masukkan judul game">

        <label>Deskripsi</label>
        <textarea name="description"
                  maxlength="1000"
                  style="width:100%;padding:10px;border:3px solid #000;margin-bottom:10px;"
                  placeholder="Deskripsi game (opsional)">{{ old('description') }}</textarea>

        <label>File ZIP Game * (Max 500MB)</label>
        <input type="file"
               name="file"
               accept=".zip"
               required
               style="margin-bottom:10px;">
        <small style="color:#666;">Hanya file ZIP yang diizinkan</small>

        <label>Cover (Opsional - Max 2MB)</label>
        <input type="file"
               name="cover"
               accept="image/jpeg,image/png,image/gif"
               style="margin-bottom:10px;">
        <small style="color:#666;">Format: JPG, PNG, GIF</small>

        <button class="btn acc" type="submit" id="submitBtn">Upload</button>
    </form>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '⏳ Uploading...';

    // Re-enable button after 30 seconds (in case of error)
    setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Upload';
    }, 30000);
});
</script>
@endsection
