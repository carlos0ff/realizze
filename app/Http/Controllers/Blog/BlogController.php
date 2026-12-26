<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    private function published(): Builder
    {
        return Post::published()->with('category:id,title,slug');
    }

    public function home(Request $request): Response
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);
        $query = trim($filters['q'] ?? '');
        $category = $filters['category'] ?? '';
        $posts = $this->published()
            ->when($category !== '', fn ($posts) => $posts->whereHas('category', fn ($c) => $c->where('slug', $category)))
            ->when($query !== '', fn ($posts) => $posts->where(fn ($p) => $p
                ->whereLike('title', "%{$query}%")->orWhereLike('subtitle', "%{$query}%")))
            ->latest('published_at')->latest('id')
            ->paginate(7, ['id', 'post_category_id', 'title', 'subtitle', 'slug', 'cover', 'published_at'])
            ->withQueryString();

        return Inertia::render('Blog/index', [
            'posts' => $posts,
            'categories' => PostCategory::whereIn('id', $this->published()->select('post_category_id'))
                ->orderBy('title')->get(['title', 'slug']),
            'query' => $query,
            'category' => $category,
        ]);
    }

    public function show(string $uri): Response
    {
        return Inertia::render('Blog/post', [
            'post' => $this->published()->where('slug', $uri)
                ->firstOrFail(['title', 'subtitle', 'post_category_id', 'published_at', 'content', 'cover', 'slug']),
        ]);
    }

    public function index(int $page)
    {
        return to_route('blog.index', compact('page'));
    }

    public function search(Request $request, ?string $search = null, int $page = 1)
    {
        return to_route('blog.index', ['q' => $search ?? $request->input('search', $request->input('q')), 'page' => $page]);
    }

    public function category(string $category, int $page = 1)
    {
        return to_route('blog.index', compact('category', 'page'));
    }
}
