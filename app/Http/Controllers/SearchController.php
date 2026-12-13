<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SearchController extends Controller
{
    public function index(): View
    {
        return view('search');
    }
}
