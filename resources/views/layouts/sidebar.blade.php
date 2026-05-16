<div class="bg-dark text-white p-3" style="width:280px; min-height:100vh;">
    <h4 class="text-center mb-4">🎮 TopUp Store</h4>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="/topup" class="nav-link text-white">
                📊 Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="/topup/create" class="nav-link text-white">
                ➕ Tambah Top Up
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="/laporan" class="nav-link text-white">
                📄 Laporan
            </a>
        </li>
    </ul>
    <hr>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            🚪 Logout
        </button>
    </form>
</div>