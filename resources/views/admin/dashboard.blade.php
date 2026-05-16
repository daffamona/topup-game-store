@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Total Transaksi</small>
                        <h2 class="mt-2 mb-0 fw-bold">{{ $topups->count() }}</h2>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Pending</small>
                        <h2 class="mt-2 mb-0 fw-bold">{{ $topups->where('status','pending')->count() }}</h2>
                    </div>
                    <i class="fas fa-clock fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Sukses</small>
                        <h2 class="mt-2 mb-0 fw-bold">{{ $topups->where('status','sukses')->count() }}</h2>
                    </div>
                    <i class="fas fa-check-circle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white" style="background: linear-gradient(135deg, #fa709a, #fee140);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Gagal</small>
                        <h2 class="mt-2 mb-0 fw-bold">{{ $topups->where('status','gagal')->count() }}</h2>
                    </div>
                    <i class="fas fa-times-circle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-chart-bar me-2 text-primary"></i> Statistik</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Total Transaksi: <strong>{{ $topups->count() }}</strong> |
                    Pending: <strong>{{ $topups->where('status','pending')->count() }}</strong> |
                    Sukses: <strong>{{ $topups->where('status','sukses')->count() }}</strong> |
                    Gagal: <strong>{{ $topups->where('status','gagal')->count() }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow border-0">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-primary"></i> Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Game</th>
                                <th>ID Player</th>
                                <th>Diamond</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topups->take(5) as $item)
                            <tr>
                                <td>{{ $item->nama_game }}</td>
                                <td>{{ $item->id_player }}</td>
                                <td>{{ number_format($item->jumlah_diamond) }} 💎</td>
                                <td class="text-success fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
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
                                <td>
                                    <a href="{{ route('admin.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal{{ $item->id }}">Update Status</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Status -->
@foreach($topups as $item)
<div class="modal fade" id="statusModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Update Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.updateStatus', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Game: <strong>{{ $item->nama_game }}</strong></label>
                    </div>
                    <div class="mb-3">
                        <label>ID Player: <strong>{{ $item->id_player }}</strong></label>
                    </div>
                    <div class="mb-3">
                        <label>Harga: <strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></label>
                    </div>
                    <div class="mb-3">
                        <label>Ubah Status Menjadi</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="sukses" {{ $item->status == 'sukses' ? 'selected' : '' }}>Sukses</option>
                            <option value="gagal" {{ $item->status == 'gagal' ? 'selected' : '' }}>Gagal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection