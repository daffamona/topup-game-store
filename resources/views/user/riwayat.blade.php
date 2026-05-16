@extends('layouts.user')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i> Riwayat Transaksi Top Up</h5>
        <div>
            <button onclick="window.print()" class="btn btn-light btn-sm me-2">
                <i class="fas fa-print me-1 text-primary"></i> Print
            </button>
            <a href="{{ route('user.exportExcel') }}" class="btn btn-success btn-sm me-2">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
            <a href="{{ route('user.exportPdf') }}" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive" id="printArea">
            <!-- Header untuk Print/PDF/Excel -->
            <div class="text-center mb-4" id="reportHeader">
                <h3>TOPGAME STORE</h3>
                <h5>Laporan Riwayat Transaksi Top Up</h5>
                <p>Nama Pelanggan: <strong>{{ Auth::user()->name }}</strong></p>
                <p>Email: <strong>{{ Auth::user()->email }}</strong></p>
                <p>Tanggal: <strong>{{ date('d/m/Y H:i:s') }}</strong></p>
                <hr>
            </div>

            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Game</th>
                        <th>ID Player</th>
                        <th>No HP</th>
                        <th>Diamond</th>
                        <th>Harga</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topups as $key => $item)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td><strong>{{ $item->nama_game }}</strong></td>
                        <td>{{ $item->id_player }}</td>
                        <td>{{ $item->nomor_hp }}</td>
                        <td>{{ number_format($item->jumlah_diamond) }} 💎</td>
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
                        <td>
                            @if($item->status == 'pending')
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @elseif($item->status == 'sukses')
                                <span class="badge bg-success">✅ Sukses</span>
                            @else
                                <span class="badge bg-danger">❌ Gagal</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                            Belum ada transaksi top up
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="5" class="text-end">Total Pendapatan:</th>
                        <th colspan="4">Rp {{ number_format($topups->sum('harga'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="text-center mt-3">
            <a href="{{ route('user.topup') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i> Top Up Lagi
            </a>
        </div>
    </div>
</div>

<style>
    @media print {
        .sidebar, .card-header .btn, .btn-primary, .navbar, .btn, .alert {
            display: none !important;
        }
        #printArea {
            margin: 0;
            padding: 0;
        }
        #reportHeader {
            display: block !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection