<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth', except: ['index'])]
class FAQController extends Controller
{
    // Testing Changes to main (remove comment later)
    /**
     * Show the application dashboard.
     */
    public function index(): View
    {
        return view('pages.FAQ');
    }
}
