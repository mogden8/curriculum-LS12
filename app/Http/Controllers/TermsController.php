<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth', except: ['index'])]
class TermsController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index(): View
    {
        return view('pages.terms');
    }
}
