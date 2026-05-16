@extends('layouts.admin')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white border-0">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-file-alt me-2 text-primary"></i> Laporan Transaksi (Sukses)</h5>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm me-2">
                    <i class="fas fa-print me-1"></i> Print
                </button>
                <a href="{{ route('admin.export') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            Menampilkan <strong>{{ $topups->count() }}</strong> transaksi dengan status <strong>SUKSES</strong>
        </div>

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
                        <th>Metode</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topups as $key => $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->nama_game }}</strong></td>
                        <td>{{ $item->id_player }}</td>
                        <td>{{ $item->nomor_hp }}</td>
                        <td class="text-center">{{ number_format($item->jumlah_diamond) }} 💎</td>
                        <td class="text-success fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($item->metode_pembayaran == 'qris')
                                <span class="badge bg-success">📱 QRIS</span>
                            @elseif($item->metode_pembayaran == 'bca')
                                <span class="badge bg-primary">🏦 BCA</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                            Belum ada transaksi dengan status SUKSES
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="5" class="text-end">Total Pendapatan:</th>
                        <th colspan="3">Rp {{ number_format($topups->sum('harga'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .sidebar, .card-header .btn, .btn, .alert {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
    }
</style>
@endsection