<form method="GET" action="{{ route('mahasiswa.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari Mahasiswa..." value="{{ request('q') }}">
        <button class="btn btn-primary" type="submit">Cari</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
