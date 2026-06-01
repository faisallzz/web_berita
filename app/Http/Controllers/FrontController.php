<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    //
    public function beranda()
    {
        $articles = Article::with(['category', 'user.profile', 'tags'])
            ->latest()
            ->paginate(6);
        return view('user.beranda', compact('articles'));
    }
    
    public function tentang()
    {
        return view('user.tentang');
    }

    public function layanan()
    {
        return view('user.layanan');
    }

    public function kontak()
    {
        return view('user.kontak');
    }

    public function detailBerita($slug)
    {
        $article = Article::with(['category', 'user.profile', 'tags'])->where('slug', $slug)->firstOrFail();
        return view('user.berita.detail', compact('article'));
    }

}
