<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Tampilan Tabel Utama (Admin & Customer)
    public function index()
    {
        $transaksis = Transaksi::latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    // Form Tambah Transaksi
    public function create()
    {
        return view('transaksi.create');
    }

    // Simpan Transaksi Baru
    public function store(Request $request)
    {
        $isCustomer = auth()->user()->role == 'customer';

        $request->validate([
            'nomor_customer' => 'required',
            'alamat_customer' => 'required',
            'layanan_cucian' => 'required',
            'kuantitas' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        Transaksi::create([
            'nama_customer' => $isCustomer ? auth()->user()->name : $request->nama_customer,
            'nomor_customer' => $request->nomor_customer,
            'alamat_customer' => $request->alamat_customer,
            'layanan_cucian' => $request->layanan_cucian,
            'kuantitas' => $request->kuantitas,
            'harga' => $request->harga,
            'status' => 'proses',
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    // Form Edit (Hanya Admin yang bisa panggil rute ini)
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.edit', compact('transaksi'));
    }

    // Update Data (Hanya Admin)
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:proses,selesai,diambil',
            'layanan_cucian' => 'required',
            'kuantitas' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        
        $transaksi->update([
            'status' => $request->status,
            'layanan_cucian' => $request->layanan_cucian,
            'kuantitas' => $request->kuantitas,
            'harga' => $request->harga,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diupdate!');
    }

    // Hapus Data (Hanya Admin)
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi dihapus!');
    }

    public function show($id) {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }
    public function cetakStruk($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.struk', compact('transaksi'));
    }

    public function cetakLaporan()
    {
        // Mengambil semua data untuk laporan
        $transaksis = Transaksi::latest()->get();
        
        //  Jika pakai dompdf:
        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksis'));
        return $pdf->stream('Laporan-NayyLaundry.pdf');

        // Cara simpel (Print browser):
        return view('transaksi.pdf', compact('transaksis'));
    }
}