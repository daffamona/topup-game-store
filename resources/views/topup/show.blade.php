@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white">
        <h4>📋 Detail Top Up</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th width="200">Nama Game</th><td>{{ $topup->nama_game }}</td></tr>
            <tr><th>ID Player</th><td>{{ $topup->id_player }}</td></tr>
            <tr><th>Nomor HP</th><td>{{ $topup->nomor_hp }}</td></tr>
            <tr><th>Jumlah Diamond</th><td>{{ number_format($topup->jumlah_diamond) }} 💎</td></tr>
            <tr><th>Harga</th><td>Rp {{ number_format($topup->harga, 0, ',', '.') }}</td></tr>
            <tr><th>Status</th>
                <td>
                    @if($topup->status == 'pending')
                        <span class="badge bg-warning text-dark">⏳ Pending</span>
                    @elseif($topup->status == 'sukses')
                        <span class="badge bg-success">✅ Sukses</span>
                    @else
                        <span class="badge bg-danger">❌ Gagal</span>
                    @endif
                </td>
            </tr>
            <tr><th>Tanggal Dibuat</th><td>{{ $topup->created_at->format('d/m/Y H:i:s') }}</td></tr>
            <tr><th>Terakhir Update</th><td>{{ $topup->updated_at->format('d/m/Y H:i:s') }}</td></tr>
        </table>
        <a href="/topup" class="btn btn-secondary">Kembali</a>
        <a href="/topup/{{ $topup->id }}/edit" class="btn btn-warning">Edit</a>
    </div>
</div>
@endsection