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
    private const CARD_FIELDS = ['id', 'author_id', 'post_category_id', 'title', 'subtitle', 'slug', 'cover', 'published_at'];

    private function published(): Builder
    {
        return Post::published()->with(['category:id,title,slug', 'author:id,name,photo']);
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
            ->paginate(12, [...self::CARD_FIELDS, 'content'])
            ->through(function (Post $post) {
                $post->reading_minutes = max(1, (int) ceil(count(preg_split('/\s+/u', trim($post->content))) / 200));

                return $post->makeHidden('content');
            })
            ->withQueryString();

        return Inertia::render('Blog/index', [
            'posts' => $posts,
            'popular' => $this->published()->where('views', '>', 0)
                ->orderByDesc('views')->latest('published_at')->limit(4)->get(self::CARD_FIELDS),
            'categories' => PostCategory::whereIn('id', $this->published()->select('post_category_id'))
                ->orderBy('title')->get(['title', 'slug']),
            'query' => $query,
            'category' => $category,
        ]);
    }

    public function show(Request $request, string $uri): Response
    {
        $post = $this->published()->where('slug', $uri)->firstOrFail([...self::CARD_FIELDS, 'content']);
        if (! $request->isMethod('HEAD') && ! $request->prefetch() && ! $request->header('X-Inertia-Partial-Data')) {
            Post::published()->whereKey($post->id)->toBase()->increment('views');
        }

        return Inertia::render('Blog/post', [
            'post' => $post,
            'related' => $this->published()->whereKeyNot($post->id)
                ->orderByRaw('CASE WHEN post_category_id = ? THEN 0 ELSE 1 END', [$post->post_category_id])
                ->latest('published_at')->latest('id')->limit(3)->get(self::CARD_FIELDS),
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
