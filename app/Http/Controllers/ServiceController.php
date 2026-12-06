<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Service;

class ServiceController extends Controller
{
    public function home()
    {
        return view('home', [
            'services' => Service::latest()->take(4)->get(),
            'articles' => Article::latest()->take(3)->get(),
        ]);
    }

    public function index()
    {
        $services = Service::orderBy('title')->get();

        return view('services.index', compact('services'));
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }
}
