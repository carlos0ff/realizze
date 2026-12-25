<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WebController extends Controller
{
    /**
     *
     */
    public function home()
    {
        return Inertia::render('Web/home');
    }

    /**
     *
     */
    public function resources()
    {

        return Inertia::render('Web/recursos');
    }

    /**
     *
     */
    public function plans()
    {
        return Inertia::render('Web/planos');
    }

    /**
     *
     */
    public function about()
    {
        return Inertia::render('Web/sobre');
    }

    /**
     * 
     */
    public function terms()
    {
         return Inertia::render('Web/termos');
    }
}
