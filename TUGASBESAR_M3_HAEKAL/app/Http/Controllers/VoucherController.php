<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController
{

    public function index()
    {
        $vouchers = Voucher::latest()->get();

        return view('vouchers.index', compact('vouchers'));
    }

    public function create()
    {
       return view('vocuher.cerate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:vouchers,kode',
            'nama' => 'required',
            'jenis_diskon' => 'required',
            'nilai_diskon' => 'required|numeric',
            'minimal_belanja' => 'required|numeric',
            'kuota' => 'required|integer',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required',
            'syarat' => 'nullable',
        ]);

       Voucher::create($request->except('_token'));

        return redirect()->route('vouchers.index')
            ->with('success', 'Voucher berhasil ditambahkan!');
    }

    public function edit(Voucher $voucher)
    {
        return view('vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'kode' => 'required|unique:vouchers,kode,' . $voucher->id,
            'nama' => 'required',
            'jenis_diskon' => 'required',
            'nilai_diskon' => 'required|numeric',
            'minimal_belanja' => 'required|numeric',
            'kuota' => 'required|integer',      
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required',
            'syarat' => 'nullable',
        ]);

        $voucher->update($request->all());

        return redirect()->route('vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui!');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('vouchers.index')
            ->with('success', 'Voucher berhasil dihapus!');
    }
}
