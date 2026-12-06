<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Service;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalServices' => Service::count(),
            'totalArticles' => Article::count(),
            'totalGalleries' => Gallery::count(),
            'latestServices' => Service::latest()->take(5)->get(),
            'latestArticles' => Article::latest()->take(5)->get(),
        ]);
    }
}
