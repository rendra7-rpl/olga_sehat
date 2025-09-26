<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $berita = Berita::orderBy('created_at', 'desc')->paginate(6);
        return view('news.index', compact('berita'));
    }

    public function detail($id)
    {
        $item = Berita::findOrFail($id);
        $latestBerita = Berita::orderBy('created_at', 'desc')->limit(3)->get();
        return view('news.detail', compact('item', 'latestBerita'));
    }
}
