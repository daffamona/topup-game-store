<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    // Dashboard User
    public function dashboard()
    {
        return view('user.dashboard');
    }

    // Form Top Up
    public function topupForm()
    {
        return view('user.topup');
    }

    // Simpan transaksi top up
    public function store(Request $request)
    {
        $request->validate([
            'nama_game' => 'required',
            'id_player' => 'required',
            'nomor_hp' => 'required',
            'jumlah_diamond' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:qris,bca',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $harga = $request->jumlah_diamond * 200;
        
        // Upload bukti pembayaran
        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $buktiPath = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti'), $buktiPath);
        }
        
        Topup::create([
            'nama_game' => $request->nama_game,
            'id_player' => $request->id_player,
            'nomor_hp' => $request->nomor_hp,
            'jumlah_diamond' => $request->jumlah_diamond,
            'harga' => $harga,
            'status' => 'pending',
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $buktiPath,
        ]);
        
        return redirect()->route('user.topup')->with('success', 'Top up berhasil! Menunggu konfirmasi admin.');
    }

    // Riwayat transaksi user
    public function riwayat()
    {
        $topups = Topup::orderBy('created_at', 'desc')->get();
        return view('user.riwayat', compact('topups'));
    }

    // Export Excel untuk user
    public function exportExcel()
    {
        $topups = Topup::orderBy('created_at', 'desc')->get();
        
        $filename = 'riwayat-topup-' . Auth::user()->name . '-' . date('Y-m-d-H-i-s') . '.xls';
        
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
            echo '<tr>';
            echo '<td>' . ($key + 1) . '</td>';
            echo '<td>' . $item->nama_game . '</td>';
            echo '<td>' . $item->id_player . '</td>';
            echo '<td>' . $item->nomor_hp . '</td>';
            echo '<td>' . $item->jumlah_diamond . '</td>';
            echo '<td>' . $item->harga . '</td>';
            echo '<td>' . ($item->metode_pembayaran == 'qris' ? 'QRIS' : 'BCA Transfer') . '</td>';
            echo '<td>' . ucfirst($item->status) . '</td>';
            echo '<td>' . $item->created_at->format('d/m/Y H:i') . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }

    // Export PDF untuk user
    public function exportPdf()
    {
        $topups = Topup::orderBy('created_at', 'desc')->get();
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Riwayat Top Up</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #4CAF50; color: white; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>TOPGAME STORE</h2>
                <h4>Riwayat Transaksi Top Up</h4>
                <p>Nama Pelanggan: ' . Auth::user()->name . '</p>
                <p>Email: ' . Auth::user()->email . '</p>
                <p>Tanggal: ' . date('d/m/Y H:i:s') . '</p>
                <hr>
            </div>
            <table>
                <thead>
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
                <tbody>';
        
        foreach($topups as $key => $item) {
            $html .= '<tr>';
            $html .= '<td>' . ($key + 1) . '</td>';
            $html .= '<td>' . $item->nama_game . '</td>';
            $html .= '<td>' . $item->id_player . '</td>';
            $html .= '<td>' . $item->nomor_hp . '</td>';
            $html .= '<td>' . number_format($item->jumlah_diamond) . '</td>';
            $html .= '<td>Rp ' . number_format($item->harga, 0, ',', '.') . '</td>';
            $html .= '<td>' . ($item->metode_pembayaran == 'qris' ? 'QRIS' : 'BCA') . '</td>';
            $html .= '<td>' . ucfirst($item->status) . '<td>';
            $html .= '<td>' . $item->created_at->format('d/m/Y H:i') . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Total Pendapatan:</th>
                        <th colspan="4">Rp ' . number_format($topups->sum('harga'), 0, ',', '.') . '</th>
                    </tr>
                </tfoot>
            </table>
            <div class="footer">
                <p>Dicetak pada: ' . date('d/m/Y H:i:s') . '</p>
            </div>
        </body>
        </html>';
        
        $pdf = Pdf::loadHTML($html);
        return $pdf->download('riwayat-topup-' . Auth::user()->name . '-' . date('Y-m-d') . '.pdf');
    }
}