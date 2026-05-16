@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4>➕ Tambah Top Up Baru</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="/topup">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nama Game</label>
                <select name="nama_game" class="form-control" required>
                    <option value="">Pilih Game</option>
                    <option value="Mobile Legends">Mobile Legends</option>
                    <option value="Free Fire">Free Fire</option>
                    <option value="PUBG Mobile">PUBG Mobile</option>
                    <option value="Genshin Impact">Genshin Impact</option>
                    <option value="Call of Duty">Call of Duty</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Player</label>
                <input type="text" name="id_player" class="form-control" placeholder="Masukkan ID Player" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="number" name="nomor_hp" class="form-control" placeholder="081234567890" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Diamond</label>
                <select name="jumlah_diamond" class="form-control" required>
                    <option value="50">50 Diamond (Rp 10.000)</option>
                    <option value="100">100 Diamond (Rp 20.000)</option>
                    <option value="250">250 Diamond (Rp 50.000)</option>
                    <option value="500">500 Diamond (Rp 100.000)</option>
                    <option value="1000">1000 Diamond (Rp 200.000)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="/topup" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection