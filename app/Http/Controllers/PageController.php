<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', ['profile' => CompanyProfile::current()]);
    }

    public function contact()
    {
        return view('pages.contact', ['profile' => CompanyProfile::current()]);
    }

    public function articles()
    {
        $articles = Article::latest()->paginate(6);

        return view('articles.index', compact('articles'));
    }

    public function article(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();

        return view('gallery.index', compact('galleries'));
    }
}
