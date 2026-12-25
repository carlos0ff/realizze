<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Laravel\Wayfinder\Route;

class AppController extends Controller
{
    /**
     * App constructor.
     */
    public function index()
    {

        $user = false;

        if(!Auth::check()){
            
            return redirect()->route('auth.login');
        }

        return Inertia::render('App/app');
    }




}
