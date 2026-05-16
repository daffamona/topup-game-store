@extends('layouts.admin')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-database me-2 text-primary"></i> Semua Data Transaksi</h5>
        <a href="{{ route('admin.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus-circle me-1"></i> Tambah Transaksi
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Game</th>
                        <th>ID Player</th>
                        <th>No HP</th>
                        <th>Diamond</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Metode</th>
                        <th>Bukti</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topups as $key => $item)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td><strong>{{ $item->nama_game }}</strong></td>
                        <td>{{ $item->id_player }}</td>
                        <td>{{ $item->nomor_hp }}</td>
                        <td class="text-center">{{ number_format($item->jumlah_diamond) }} 💎</td>
                        <td class="text-success fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($item->status == 'pending')
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @elseif($item->status == 'sukses')
                                <span class="badge bg-success">✅ Sukses</span>
                            @else
                                <span class="badge bg-danger">❌ Gagal</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item->metode_pembayaran == 'qris')
                                <span class="badge bg-success">📱 QRIS</span>
                            @elseif($item->metode_pembayaran == 'bca')
                                <span class="badge bg-primary">🏦 BCA</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item->bukti_pembayaran)
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#buktiModal{{ $item->id }}">
                                    <i class="fas fa-image me-1"></i> Lihat Bukti
                                </button>
                            @else
                                <span class="badge bg-secondary">Belum upload</span>
                            @endif
                        </td>
                        <td class="text-center small">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal{{ $item->id }}" title="Update Status">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                                <form action="{{ route('admin.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                            Belum ada data top up. Silakan tambah transaksi baru!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL UPDATE STATUS -->
@foreach($topups as $item)
<div class="modal fade" id="statusModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i> Update Status Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.updateStatus', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Game</label>
                        <input type="text" class="form-control" value="{{ $item->nama_game }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">ID Player</label>
                        <input type="text" class="form-control" value="{{ $item->id_player }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Total Bayar</label>
                        <input type="text" class="form-control" value="Rp {{ number_format($item->harga, 0, ',', '.') }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Saat Ini</label>
                        <div>
                            @if($item->status == 'pending')
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @elseif($item->status == 'sukses')
                                <span class="badge bg-success">✅ Sukses</span>
                            @else
                                <span class="badge bg-danger">❌ Gagal</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ubah Status Menjadi</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="sukses" {{ $item->status == 'sukses' ? 'selected' : '' }}>✅ Sukses</option>
                            <option value="gagal" {{ $item->status == 'gagal' ? 'selected' : '' }}>❌ Gagal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- MODAL LIHAT BUKTI PEMBAYARAN -->
@foreach($topups as $item)
@if($item->bukti_pembayaran)
<div class="modal fade" id="buktiModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-image me-2"></i> Bukti Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('uploads/bukti/' . $item->bukti_pembayaran) }}" class="img-fluid" alt="Bukti Pembayaran" style="max-height: 400px; border-radius: 10px;">
                <hr>
                <div class="text-start">
                    <p><strong>🎮 Game:</strong> {{ $item->nama_game }}</p>
                    <p><strong>🆔 ID Player:</strong> {{ $item->id_player }}</p>
                    <p><strong>📱 No HP:</strong> {{ $item->nomor_hp }}</p>
                    <p><strong>💎 Diamond:</strong> {{ number_format($item->jumlah_diamond) }}</p>
                    <p><strong>💰 Total Bayar:</strong> <span class="text-success fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</span></p>
                    <p><strong>💳 Metode:</strong> {{ strtoupper($item->metode_pembayaran) }}</p>
                    <p><strong>📅 Tanggal:</strong> {{ $item->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <a href="{{ asset('uploads/bukti/' . $item->bukti_pembayaran) }}" class="btn btn-primary" download>
                    <i class="fas fa-download me-1"></i> Download Bukti
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

<style>
    .table td, .table th {
        vertical-align: middle;
    }
    .btn-group .btn {
        margin: 0 2px;
    }
    .table-bordered {
        border-radius: 10px;
        overflow: hidden;
    }
</style>
@endsection