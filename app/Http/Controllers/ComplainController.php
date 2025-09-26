<?php

namespace App\Http\Controllers;

use App\Models\Complain;
use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Http\Request;
use PDF;


class ComplainController extends Controller
{
    public function complain(Request $request){
        $query = $request->input('search');
        $sort_by = $request->input('sort_by', 'id');
        $sort_order = $request->input('sort_order', 'asc');

        $allowedSortBy = ['id', 'nama', 'date'];
        $allowedSortOrder = ['asc', 'desc'];

        if (!in_array($sort_by, $allowedSortBy)) {
            $sort_by = 'id';
        }
        if (!in_array($sort_order, $allowedSortOrder)) {
            $sort_order = 'asc';
        }

        $complains = Complain::query();

        if ($query) {
            $complains = $complains->where(function($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                  ->orWhere('kelas', 'like', "%{$query}%")
                  ->orWhere('jeniskeluhan', 'like', "%{$query}%")
                  ->orWhere('deskripsi', 'like', "%{$query}%")
                  ->orWhere('status', 'like', "%{$query}%");
            });
        }

        $complains = $complains->orderBy($sort_by, $sort_order)->get();
        return view('Complain.complain', compact('complains', 'sort_by', 'sort_order'));
    }

    public function exportPdf(Request $request){
        $query = $request->input('search');
        $sort_by = $request->input('sort_by', 'id');
        $sort_order = $request->input('sort_order', 'asc');

        $complains = Complain::query();

        if ($query) {
            $complains = $complains->where(function($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                  ->orWhere('kelas', 'like', "%{$query}%")
                  ->orWhere('jeniskeluhan', 'like', "%{$query}%")
                  ->orWhere('deskripsi', 'like', "%{$query}%")
                  ->orWhere('status', 'like', "%{$query}%");
            });
        }

        // Validate sort_by and sort_order
        $allowedSortBy = ['id', 'nama', 'date'];
        $allowedSortOrder = ['asc', 'desc'];

        if (!in_array($sort_by, $allowedSortBy)) {
            $sort_by = 'id';
        }
        if (!in_array($sort_order, $allowedSortOrder)) {
            $sort_order = 'asc';
        }

        $complains = $complains->orderBy($sort_by, $sort_order)->get();

        $pdf = \PDF::loadView('Complain.exportpdf', compact('complains'));
        return $pdf->download('complains.pdf');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'jeniskeluhan' => 'required|string|in:keluhan,ijinkeuks,periksakesehatan',
            'date' => 'required|date',
            'deskripsi' => 'nullable|string',
        ]);

        $complain = new \App\Models\Complain();
        $complain->nama = $validated['nama'];
        $complain->kelas = $validated['kelas'];
        $complain->jeniskeluhan = $validated['jeniskeluhan'];
        $complain->date = $validated['date'];
        $complain->deskripsi = $validated['deskripsi'] ?? '';
        $complain->status = 'Menunggu Respon';
        $complain->respon = '';
        $complain->save();

        return redirect()->back()->with('success', 'Keluhan Anda berhasil dikirim! Silakan tunggu respon dari UKS.');
    }

    public function edit($id){
        $complain = Complain::findOrFail($id);
        return view('Complain.editcomplain', compact('complain'));
    }

    public function update(Request $request, $id){
        $validated = $request->validate([

            'status' => 'required|string|in:Menunggu Respon,Sedang Diproses,Selesai,Ditolak',

            'respon' => 'nullable|string',

        ]);

        $complain = Complain::findOrFail($id);
        $complain->status = $validated['status'];
        $complain->respon = $validated['respon'] ?? '';
        $complain->save();

        return redirect()->route('complain')->with('update', 'Keluhan berhasil diperbarui.');
    }

    public function destroy($id){
        $complain = Complain::findOrFail($id);
        $complain->delete();

        return redirect()->route('complain')->with('delete', 'Keluhan berhasil dihapus.');
    }
}
