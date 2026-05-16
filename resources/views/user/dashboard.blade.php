@extends('layouts.user')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-diamond fa-4x text-primary mb-3"></i>
                <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-muted">Top up diamond game favoritmu di sini</p>
                <a href="{{ route('user.topup') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket me-2"></i> Top Up Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <h4>Game Populer</h4>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card game-card text-center" onclick="selectGame('Mobile Legends')">
            <div class="card-body">
                <i class="fas fa-gamepad fa-3x text-primary"></i>
                <h6 class="mt-2">Mobile Legends</h6>
                <small>Diamond termurah</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card game-card text-center" onclick="selectGame('Free Fire')">
            <div class="card-body">
                <i class="fas fa-fire fa-3x text-warning"></i>
                <h6 class="mt-2">Free Fire</h6>
                <small>Diamond termurah</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card game-card text-center" onclick="selectGame('PUBG Mobile')">
            <div class="card-body">
                <i class="fas fa-skull fa-3x text-success"></i>
                <h6 class="mt-2">PUBG Mobile</h6>
                <small>UC termurah</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card game-card text-center" onclick="selectGame('Genshin Impact')">
            <div class="card-body">
                <i class="fas fa-star fa-3x text-info"></i>
                <h6 class="mt-2">Genshin Impact</h6>
                <small>Genesis Crystal</small>
            </div>
        </div>
    </div>
</div>

<script>
    function selectGame(gameName) {
        window.location.href = "{{ route('user.topup') }}?game=" + encodeURIComponent(gameName);
    }
</script>
@endsection