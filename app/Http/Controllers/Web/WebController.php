<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Post;
use Inertia\Inertia;

class WebController extends Controller
{
    /**
     *
     */
    public function home()
    {
        return Inertia::render('Web/Home', [
            'articles' => Post::published()->with('category:id,title,slug')
                ->latest('published_at')->latest('id')->limit(8)
                ->get(['id', 'title', 'subtitle', 'slug', 'cover', 'published_at', 'post_category_id']),
        ]);
    }

    /**
     *
     */
    public function resources()
    {

        return Inertia::render('Web/Recursos');
    }

    /**
     *
     */
    public function plans()
    {
        return Inertia::render('Web/Planos', [
            'plans' => Plan::available(),
            'signedIn' => auth()->check(),
        ]);
    }

    /**
     *
     */
    public function about()
    {
        return Inertia::render('Web/Sobre');
    }

    /**
     * 
     */
    public function terms()
    {
        return Inertia::render('Web/Termos');
    }

    public function privacy()
    {
        return Inertia::render('Web/Privacidade', [
            'sessionName' => config('session.cookie'),
            'sessionMinutes' => config('session.lifetime'),
            'expireOnClose' => config('session.expire_on_close'),
        ]);
    }
}
