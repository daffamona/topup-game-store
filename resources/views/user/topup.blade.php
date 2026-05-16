@extends('layouts.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white text-center">
                <i class="fas fa-diamond fa-2x"></i>
                <h3 class="mt-2">Top Up Diamond</h3>
                <p class="mb-0">Isi form berikut untuk top up</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data" id="topupForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Game</label>
                        <select name="nama_game" class="form-control" id="nama_game" required>
                            <option value="">-- Pilih Game --</option>
                            <option value="Mobile Legends">🎮 Mobile Legends</option>
                            <option value="Free Fire">🔥 Free Fire</option>
                            <option value="PUBG Mobile">🪂 PUBG Mobile</option>
                            <option value="Genshin Impact">⚔️ Genshin Impact</option>
                            <option value="Call of Duty">🔫 Call of Duty</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ID Player</label>
                        <input type="text" name="id_player" class="form-control" placeholder="Masukkan ID game Anda" required>
                        <small class="text-muted">Contoh: 12345678 (Mobile Legends/FF)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor HP</label>
                        <input type="number" name="nomor_hp" class="form-control" placeholder="081234567890" required>
                        <small class="text-muted">Untuk konfirmasi pembayaran</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Diamond</label>
                        <select name="jumlah_diamond" class="form-control" id="jumlah_diamond" required>
                            <option value="50">💎 50 Diamond - Rp 10.000</option>
                            <option value="100">💎 100 Diamond - Rp 20.000</option>
                            <option value="250">💎 250 Diamond - Rp 50.000</option>
                            <option value="500">💎 500 Diamond - Rp 100.000</option>
                            <option value="1000">💎 1000 Diamond - Rp 200.000</option>
                            <option value="2000">💎 2000 Diamond - Rp 400.000</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <div class="row">
                            <div class="col-6">
                                <div class="border rounded p-3 text-center payment-method" onclick="selectPayment('qris')" id="pay-qris">
                                    <i class="fas fa-qrcode fa-2x text-success mb-2"></i>
                                    <h6 class="mb-0">QRIS</h6>
                                    <small>Scan QR Code</small>
                                    <input type="radio" name="metode_pembayaran" value="qris" class="d-none" id="qris">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-3 text-center payment-method" onclick="selectPayment('bca')" id="pay-bca">
                                    <i class="fas fa-university fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-0">BCA Transfer</h6>
                                    <small>Bank BCA</small>
                                    <input type="radio" name="metode_pembayaran" value="bca" class="d-none" id="bca">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Bukti Pembayaran -->
                    <div class="mb-3" id="buktiUpload" style="display: none;">
                        <label class="form-label fw-bold">📸 Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" accept="image/*">
                        <small class="text-muted">Upload screenshot bukti transfer (format JPG/PNG, maks 2MB)</small>
                        <div id="previewBukti" class="mt-2"></div>
                    </div>

                    <!-- Modal QR Code -->
                    <div class="modal fade" id="qrModal" tabindex="-1">
                        <div class="modal-dialog modal-sm modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title"><i class="fas fa-qrcode me-2"></i> Scan QR Code</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <div id="qrCodeContainer"></div>
                                    <p class="mt-3 mb-2"><strong>Total Pembayaran: <span id="totalHargaModal">Rp 0</span></strong></p>
                                    <p class="small text-muted">Scan QR Code di atas menggunakan aplikasi bank atau e-wallet</p>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-1"></i> Setelah bayar, screenshot bukti dan upload di form!
                                    </div>
                                    <button type="button" class="btn btn-success w-100" id="selesaiBayarBtn" data-bs-dismiss="modal">
                                        <i class="fas fa-check-circle me-2"></i> Selesai Bayar & Upload Bukti
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary w-100 py-2" id="lanjutBayarBtn">
                        <i class="fas fa-rocket me-2"></i> Lanjut ke Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    let selectedPayment = '';
    
    function selectPayment(method) {
        document.querySelectorAll('.payment-method').forEach(el => {
            el.classList.remove('selected');
            el.style.border = '1px solid #ddd';
        });
        
        if (method === 'qris') {
            document.getElementById('pay-qris').classList.add('selected');
            document.getElementById('pay-qris').style.border = '2px solid #4CAF50';
            document.getElementById('qris').checked = true;
            selectedPayment = 'qris';
        } else {
            document.getElementById('pay-bca').classList.add('selected');
            document.getElementById('pay-bca').style.border = '2px solid #4CAF50';
            document.getElementById('bca').checked = true;
            selectedPayment = 'bca';
        }
        
        // Tampilkan upload bukti setelah pilih metode
        document.getElementById('buktiUpload').style.display = 'block';
    }
    
    function getHargaFromDiamond() {
        const select = document.getElementById('jumlah_diamond');
        const value = select.value;
        let harga = 0;
        switch(value) {
            case '50': harga = 10000; break;
            case '100': harga = 20000; break;
            case '250': harga = 50000; break;
            case '500': harga = 100000; break;
            case '1000': harga = 200000; break;
            case '2000': harga = 400000; break;
        }
        return harga;
    }
    
    // Preview bukti pembayaran
    document.getElementById('bukti_pembayaran')?.addEventListener('change', function(e) {
        const preview = document.getElementById('previewBukti');
        preview.innerHTML = '';
        if (e.target.files && e.target.files[0]) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(e.target.files[0]);
            img.style.maxWidth = '200px';
            img.style.maxHeight = '150px';
            img.style.borderRadius = '10px';
            img.style.border = '1px solid #ddd';
            preview.appendChild(img);
        }
    });
    
    document.getElementById('lanjutBayarBtn').addEventListener('click', function() {
        const metode = document.querySelector('input[name="metode_pembayaran"]:checked');
        if (!metode) {
            alert('Silakan pilih metode pembayaran terlebih dahulu!');
            return;
        }
        
        const namaGame = document.getElementById('nama_game').value;
        if (!namaGame) {
            alert('Silakan pilih game terlebih dahulu!');
            return;
        }
        
        const idPlayer = document.querySelector('input[name="id_player"]').value;
        if (!idPlayer) {
            alert('Silakan masukkan ID Player!');
            return;
        }
        
        const nomorHp = document.querySelector('input[name="nomor_hp"]').value;
        if (!nomorHp) {
            alert('Silakan masukkan Nomor HP!');
            return;
        }
        
        const totalHarga = getHargaFromDiamond();
        document.getElementById('totalHargaModal').innerText = 'Rp ' + totalHarga.toLocaleString('id-ID');
        
        // Generate QR Code untuk QRIS
        if (metode.value === 'qris') {
            const qrData = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=TopUpStore|${namaGame}|${idPlayer}|${totalHarga}`;
            document.getElementById('qrCodeContainer').innerHTML = `<img src="${qrData}" width="200" height="200" alt="QR Code">`;
        } else {
            document.getElementById('qrCodeContainer').innerHTML = `
                <div class="text-start">
                    <p><strong>Bank BCA</strong></p>
                    <p>No. Rekening: <strong>123 456 7890</strong></p>
                    <p>Atas Nama: <strong>TopUp Store</strong></p>
                    <hr>
                    <p class="text-success">Total Transfer: <strong>Rp ${totalHarga.toLocaleString('id-ID')}</strong></p>
                </div>
            `;
        }
        
        const modal = new bootstrap.Modal(document.getElementById('qrModal'));
        modal.show();
    });
    
    document.getElementById('selesaiBayarBtn').addEventListener('click', function() {
        const buktiFile = document.getElementById('bukti_pembayaran').files[0];
        if (!buktiFile) {
            alert('Silakan upload bukti pembayaran terlebih dahulu!');
            return;
        }
        document.getElementById('topupForm').submit();
    });
</script>

<style>
    .payment-method {
        cursor: pointer;
        transition: all 0.3s;
    }
    .payment-method:hover {
        background: #e8f5e9;
        transform: translateY(-3px);
    }
    .payment-method.selected {
        background: #e8f5e9;
    }
</style>
@endsection