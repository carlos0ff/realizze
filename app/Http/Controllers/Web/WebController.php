<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Inertia\Inertia;

class WebController extends Controller
{
    /**
     *
     */
    public function home()
    {
        return Inertia::render('Web/home', [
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
