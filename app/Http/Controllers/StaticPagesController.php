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

    public function showContactUs(): View
    {
        return view('pages.contactus');
    }

    public function showAboutUs(): View
    {
        return view('pages.aboutus');
    }
    public function showFaq(): View
    {
        return view('pages.faq');
    }
}
