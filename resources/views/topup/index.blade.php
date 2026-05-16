@extends('layouts.app')

@section('content')
<h3>📊 Dashboard Top Up Game</h3>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Total Transaksi</h5>
                <h3>{{ $topups->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5>Pending</h5>
                <h3>{{ $topups->where('status','pending')->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Sukses</h5>
                <h3>{{ $topups->where('status','sukses')->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5>Gagal</h5>
                <h3>{{ $topups->where('status','gagal')->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">
        <h5>Data Transaksi Top Up</h5>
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
                        <th>Waktu</th>
                        <th>Aksi</th>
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
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                            @elseif($item->status == 'sukses')
                                <span class="badge bg-success">✅ Sukses</span>
                            @else
                                <span class="badge bg-danger">❌ Gagal</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="/topup/{{ $item->id }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="/topup/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                            <form action="/topup/{{ $item->id }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada data top up</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection