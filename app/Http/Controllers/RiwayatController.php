<?php

namespace App\Http\Controllers;

use App\Models\Complain;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function riwayat(Request $request){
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
        return view('Riwayat.riwayat', compact('complains', 'sort_by', 'sort_order'));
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

        $pdf = \PDF::loadView('Riwayat.exportpdf', compact('complains'));
        return $pdf->download('riwayat.pdf');
    }
}
