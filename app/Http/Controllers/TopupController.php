<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function index()
    {
        $topups = Topup::orderBy('created_at', 'desc')->get();
        return view('topup.index', compact('topups'));
    }

    public function create()
    {
        return view('topup.create');
    }

    public function store(Request $request)
    {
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
        
        return redirect()->route('topup.index')->with('success', 'Top up berhasil ditambahkan!');
    }

    public function show($id)
    {
        $topup = Topup::findOrFail($id);
        return view('topup.show', compact('topup'));
    }

    public function edit($id)
    {
        $topup = Topup::findOrFail($id);
        return view('topup.edit', compact('topup'));
    }

    public function update(Request $request, $id)
    {
        $topup = Topup::findOrFail($id);
        
        $request->validate([
            'nama_game' => 'required|string',
            'id_player' => 'required|string',
            'nomor_hp' => 'required|string',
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
        
        return redirect()->route('topup.index')->with('success', 'Data berhasil diupdate! Status: ' . $request->status);
    }

    public function destroy($id)
    {
        $topup = Topup::findOrFail($id);
        $topup->delete();
        
        return redirect()->route('topup.index')->with('success', 'Data berhasil dihapus!');
    }

    public function laporan()
    {
        $topups = Topup::all();
        return view('topup.laporan', compact('topups'));
    }

    // ==================== TAMBAHKAN METHOD INI ====================
    public function exportExcel()
    {
        $topups = Topup::all();
        
        // Nama file
        $filename = 'laporan-topup-' . date('Y-m-d-H-i-s') . '.xls';
        
        // Header untuk file Excel
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        // Buat tabel HTML untuk Excel
        echo '<table border="1">';
        echo '<tr>
                <th>No</th>
                <th>Nama Game</th>
                <th>ID Player</th>
                <th>Nomor HP</th>
                <th>Jumlah Diamond</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Tanggal</th>
              </tr>';
        
        foreach($topups as $key => $item) {
            echo '<tr>';
            echo '<td>' . ($key + 1) . '</td>';
            echo '<td>' . $item->nama_game . '</td>';
            echo '<td>' . $item->id_player . '</td>';
            echo '<td>' . $item->nomor_hp . '</td>';
            echo '<td>' . $item->jumlah_diamond . '</td>';
            echo '<td>' . $item->harga . '</td>';
            echo '<td>' . ucfirst($item->status) . '</td>';
            echo '<td>' . $item->created_at->format('d/m/Y H:i') . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }
}