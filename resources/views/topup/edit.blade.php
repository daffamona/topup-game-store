@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <h4>✏️ Edit Top Up</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="/topup/{{ $topup->id }}">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Nama Game</label>
                <select name="nama_game" class="form-control" required>
                    <option value="Mobile Legends" {{ $topup->nama_game == 'Mobile Legends' ? 'selected' : '' }}>Mobile Legends</option>
                    <option value="Free Fire" {{ $topup->nama_game == 'Free Fire' ? 'selected' : '' }}>Free Fire</option>
                    <option value="PUBG Mobile" {{ $topup->nama_game == 'PUBG Mobile' ? 'selected' : '' }}>PUBG Mobile</option>
                    <option value="Genshin Impact" {{ $topup->nama_game == 'Genshin Impact' ? 'selected' : '' }}>Genshin Impact</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Player</label>
                <input type="text" name="id_player" class="form-control" value="{{ $topup->id_player }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="number" name="nomor_hp" class="form-control" value="{{ $topup->nomor_hp }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Diamond</label>
                <select name="jumlah_diamond" class="form-control" required>
                    <option value="50" {{ $topup->jumlah_diamond == 50 ? 'selected' : '' }}>50 Diamond (Rp 10.000)</option>
                    <option value="100" {{ $topup->jumlah_diamond == 100 ? 'selected' : '' }}>100 Diamond (Rp 20.000)</option>
                    <option value="250" {{ $topup->jumlah_diamond == 250 ? 'selected' : '' }}>250 Diamond (Rp 50.000)</option>
                    <option value="500" {{ $topup->jumlah_diamond == 500 ? 'selected' : '' }}>500 Diamond (Rp 100.000)</option>
                    <option value="1000" {{ $topup->jumlah_diamond == 1000 ? 'selected' : '' }}>1000 Diamond (Rp 200.000)</option>
                </select>
            </div>

            <!-- PENTING: Field Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" {{ $topup->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="sukses" {{ $topup->status == 'sukses' ? 'selected' : '' }}>✅ Sukses</option>
                    <option value="gagal" {{ $topup->status == 'gagal' ? 'selected' : '' }}>❌ Gagal</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">Update</button>
            <a href="/topup" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection