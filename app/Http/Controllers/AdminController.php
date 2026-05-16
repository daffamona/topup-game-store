<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Cek apakah user adalah admin
    private function checkAdmin()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        if (Auth::user()->role != 'admin') {
            return redirect('/user/dashboard')->with('error', 'Anda bukan admin! Akses ditolak.');
        }
        
        return null;
    }

    // DASHBOARD ADMIN (SEMUA STATUS)
    public function dashboard()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topups = Topup::orderBy('created_at', 'desc')->get(); // SEMUA STATUS
        return view('admin.dashboard', compact('topups'));
    }

    // DATA TRANSAKSI (SEMUA STATUS)
    public function index()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topups = Topup::orderBy('created_at', 'desc')->get();
        return view('admin.index', compact('topups'));
    }

    // LAPORAN (HANYA SUKSES)
    public function laporan()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topups = Topup::where('status', 'sukses')->orderBy('created_at', 'desc')->get();
        return view('admin.laporan', compact('topups'));
    }

    // EXPORT EXCEL (HANYA SUKSES)
    public function exportExcel()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topups = Topup::where('status', 'sukses')->orderBy('created_at', 'desc')->get();
        
        $filename = 'laporan-topup-sukses-' . date('Y-m-d-H-i-s') . '.xls';
        
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        echo '<table border="1">';
        echo '<tr>';
        echo '<th>No</th>';
        echo '<th>Nama Game</th>';
        echo '<th>ID Player</th>';
        echo '<th>Nomor HP</th>';
        echo '<th>Jumlah Diamond</th>';
        echo '<th>Harga</th>';
        echo '<th>Metode Pembayaran</th>';
        echo '<th>Status</th>';
        echo '<th>Tanggal</th>';
        echo '</tr>';
        
        foreach($topups as $key => $item) {
            echo '｜｜DSML｜｜';
            echo '<td>' . ($key + 1) . '</td>';
            echo '<td>' . $item->nama_game . '</td>';
            echo '<td>' . $item->id_player . '</td>';
            echo '<td>' . $item->nomor_hp . '</td>';
            echo '<td>' . $item->jumlah_diamond . '</td>';
            echo '<td>' . $item->harga . '</td>';
            echo '<td>' . ($item->metode_pembayaran == 'qris' ? 'QRIS' : 'BCA Transfer') . '</td>';
            echo '<td>Sukses</td';
            echo '<td>' . $item->created_at->format('d/m/Y H:i') . '</td>';
            echo '</tr>';
        }
        
        echo '</table';
        exit;
    }

    // CREATE, STORE, EDIT, UPDATE, DESTROY, UPDATE STATUS
    public function create()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $request->validate([
            'nama_game' => 'required',
            'id_player' => 'required',
            'nomor_hp' => 'required',
            'jumlah_diamond' => 'required|numeric|min:1',
        ]);

        $harga = $request->jumlah_diamond * 200;
        
        Topup::create([
            'nama_game' => $request->nama_game,
            'id_player' => $request->id_player,
            'nomor_hp' => $request->nomor_hp,
            'jumlah_diamond' => $request->jumlah_diamond,
            'harga' => $harga,
            'status' => 'pending',
        ]);
        
        return redirect()->route('admin.index')->with('success', 'Top up berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topup = Topup::findOrFail($id);
        return view('admin.edit', compact('topup'));
    }

    public function update(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topup = Topup::findOrFail($id);
        
        $request->validate([
            'nama_game' => 'required',
            'id_player' => 'required',
            'nomor_hp' => 'required',
            'jumlah_diamond' => 'required|numeric|min:1',
            'status' => 'required|in:pending,sukses,gagal'
        ]);
        
        $topup->update([
            'nama_game' => $request->nama_game,
            'id_player' => $request->id_player,
            'nomor_hp' => $request->nomor_hp,
            'jumlah_diamond' => $request->jumlah_diamond,
            'harga' => $request->jumlah_diamond * 200,
            'status' => $request->status,
        ]);
        
        return redirect()->route('admin.index')->with('success', 'Data berhasil diupdate!');
    }

    public function updateStatus(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topup = Topup::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,sukses,gagal'
        ]);
        
        $topup->update([
            'status' => $request->status
        ]);
        
        $statusText = '';
        if ($request->status == 'pending') $statusText = 'Pending';
        if ($request->status == 'sukses') $statusText = 'Sukses';
        if ($request->status == 'gagal') $statusText = 'Gagal';
        
        return redirect()->route('admin.dashboard')->with('success', "Status transaksi berhasil diubah menjadi " . $statusText . "!");
    }

    public function destroy($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;
        
        $topup = Topup::findOrFail($id);
        $topup->delete();
        
        return redirect()->route('admin.index')->with('success', 'Data berhasil dihapus!');
    }
}