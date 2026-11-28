<?php

namespace App\Http\Controllers;

use App\Models\Publication;

class HomeController extends Controller
{
    public function index()
    {
        $publications = Publication::query()
            ->published()
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', compact('publications'));
    }
}
