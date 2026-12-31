<?php

namespace App\Http\Controllers;

use App\Support\Articles;
use App\Support\MockData;
use Illuminate\View\View;

class BlogController extends Controller
{
    /** GET /blog */
    public function index(): View
    {
        $articles = Articles::visible();
        abort_if($articles === [], 404);

        return view('blog.index', ['articles' => $articles, 'upcoming' => Articles::upcoming()]);
    }

    /** GET /blog/{slug} */
    public function show(string $slug): View
    {
        $article = Articles::find($slug);
        abort_if($article === null, 404);

        return view('blog.show', [
            'article' => $article,
            'whatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, "Halo Kak Alif, saya baru membaca \"{$article['title']}\" dan ingin konsultasi."),
        ]);
    }
}
