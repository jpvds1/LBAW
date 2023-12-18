<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class StaticPagesController extends Controller
{
    public function showMainFeatures(): View
    {
        return view('pages.mainfeatures');
    }

    public function showServices(): View
    {
        return view('pages.services');
    }

    public function showAboutUs(): View
    {
        return view('pages.aboutus');
    }
}
