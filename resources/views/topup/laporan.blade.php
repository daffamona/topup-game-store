@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4>📄 Laporan Top Up Game</h4>
    </div>
    <div class="mb-3">
    <a href="{{ route('export.excel') }}" class="btn btn-success">
        📊 Export Excel
    </a>
    <button onclick="window.print()" class="btn btn-primary">
        🖨️ Print
    </button>
</div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Game</th>
                        <th>ID Player</th>
                        <th>No HP</th>
                        <th>Diamond</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topups as $key => $item)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $item->nama_game }}</td>
                        <td>{{ $item->id_player }}</td>
                        <td>{{ $item->nomor_hp }}</td>
                        <td>{{ number_format($item->jumlah_diamond) }} 💎</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($item->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($item->status == 'sukses')
                                <span class="badge bg-success">Sukses</span>
                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data</td>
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
        .sidebar, .card-header, .btn, .alert {
            display: none !important;
        }
    }
</style>
@endsection