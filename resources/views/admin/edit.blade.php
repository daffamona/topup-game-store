@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i> Edit Transaksi Top Up</h5>
                <span class="badge bg-light text-dark">ID: {{ $topup->id }}</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.update', $topup->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Game</label>
                        <select name="nama_game" class="form-control" required>
                            <option value="Mobile Legends" {{ $topup->nama_game == 'Mobile Legends' ? 'selected' : '' }}>🎮 Mobile Legends</option>
                            <option value="Free Fire" {{ $topup->nama_game == 'Free Fire' ? 'selected' : '' }}>🔥 Free Fire</option>
                            <option value="PUBG Mobile" {{ $topup->nama_game == 'PUBG Mobile' ? 'selected' : '' }}>🪂 PUBG Mobile</option>
                            <option value="Genshin Impact" {{ $topup->nama_game == 'Genshin Impact' ? 'selected' : '' }}>⚔️ Genshin Impact</option>
                            <option value="Call of Duty" {{ $topup->nama_game == 'Call of Duty' ? 'selected' : '' }}>🔫 Call of Duty</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ID Player</label>
                        <input type="text" name="id_player" class="form-control" value="{{ $topup->id_player }}" required>
                        <small class="text-muted">Masukkan ID game player</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor HP</label>
                        <input type="number" name="nomor_hp" class="form-control" value="{{ $topup->nomor_hp }}" required>
                        <small class="text-muted">Untuk konfirmasi pembayaran</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Diamond</label>
                        <select name="jumlah_diamond" class="form-control" id="jumlah_diamond" required>
                            <option value="50" {{ $topup->jumlah_diamond == 50 ? 'selected' : '' }}>💎 50 Diamond - Rp 10.000</option>
                            <option value="100" {{ $topup->jumlah_diamond == 100 ? 'selected' : '' }}>💎 100 Diamond - Rp 20.000</option>
                            <option value="250" {{ $topup->jumlah_diamond == 250 ? 'selected' : '' }}>💎 250 Diamond - Rp 50.000</option>
                            <option value="500" {{ $topup->jumlah_diamond == 500 ? 'selected' : '' }}>💎 500 Diamond - Rp 100.000</option>
                            <option value="1000" {{ $topup->jumlah_diamond == 1000 ? 'selected' : '' }}>💎 1000 Diamond - Rp 200.000</option>
                            <option value="2000" {{ $topup->jumlah_diamond == 2000 ? 'selected' : '' }}>💎 2000 Diamond - Rp 400.000</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Transaksi</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $topup->status == 'pending' ? 'selected' : '' }}>⏳ Pending (Menunggu)</option>
                            <option value="sukses" {{ $topup->status == 'sukses' ? 'selected' : '' }}>✅ Sukses (Berhasil)</option>
                            <option value="gagal" {{ $topup->status == 'gagal' ? 'selected' : '' }}>❌ Gagal (Batal)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <div class="row">
                            <div class="col-6">
                                <div class="border rounded p-3 text-center {{ $topup->metode_pembayaran == 'qris' ? 'bg-success text-white' : '' }}">
                                    <i class="fas fa-qrcode fa-2x mb-2"></i>
                                    <h6 class="mb-0">QRIS</h6>
                                    <small>Scan QR Code</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-3 text-center {{ $topup->metode_pembayaran == 'bca' ? 'bg-primary text-white' : '' }}">
                                    <i class="fas fa-university fa-2x mb-2"></i>
                                    <h6 class="mb-0">BCA Transfer</h6>
                                    <small>Bank BCA</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Harga akan dihitung otomatis: <strong>1 Diamond = Rp 200</strong>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <div>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i> Update Data
                            </button>
                            
                            <!-- TOMBOL HAPUS -->
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus transaksi ini?</p>
                <hr>
                <div class="mb-2">
                    <strong>Game:</strong> {{ $topup->nama_game }}
                </div>
                <div class="mb-2">
                    <strong>ID Player:</strong> {{ $topup->id_player }}
                </div>
                <div class="mb-2">
                    <strong>Harga:</strong> Rp {{ number_format($topup->harga, 0, ',', '.') }}
                </div>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Data yang dihapus tidak dapat dikembalikan!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form action="{{ route('admin.destroy', $topup->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Ya, Hapus!
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto update harga preview (opsional)
    document.getElementById('jumlah_diamond')?.addEventListener('change', function() {
        let diamond = this.value;
        let harga = diamond * 200;
        console.log('Harga: Rp ' + harga.toLocaleString('id-ID'));
    });
</script>
@endsection