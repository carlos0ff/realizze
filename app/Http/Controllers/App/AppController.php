<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use Inertia\Inertia;

/**
 *
 */
class AppController extends Controller
{
    public function home(): \Inertia\Response
    {
        return Inertia::render('App/app');
    }

    /**
     *
     */
    public function dash()
    {

    }


}
