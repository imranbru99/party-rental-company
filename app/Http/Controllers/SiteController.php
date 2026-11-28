<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Festkit will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'tent-package' => [
                'title' => 'Tent Package',
                'summary' => 'Frame and pole tents sized to guest count with sidewall options.',
                'body' => 'Festkit builds tent kits against venue maps so stakes and weights are not improvised.',
                'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80',
            ],
            'tables-chairs' => [
                'title' => 'Tables & Chairs',
                'summary' => 'Banquet, cocktail, and folding sets with counted chair stacks.',
                'body' => 'Table orders scan seat counts before load-out so planners are not short.',
                'image' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1600&q=80',
            ],
            'lounge-furniture' => [
                'title' => 'Lounge Furniture',
                'summary' => 'Sofas, ottomans, and coffee tables for VIP and cocktail zones.',
                'body' => 'Lounge kits include fabric condition notes on the rental card.',
                'image' => 'https://images.unsplash.com/photo-1478144592103-25e218a04889?auto=format&fit=crop&w=1600&q=80',
            ],
            'linen-collection' => [
                'title' => 'Linen Collection',
                'summary' => 'Tablecloths, runners, and napkin packs color-matched to the event.',
                'body' => 'Linens are inventoried by color so last-minute swaps stay honest.',
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'outdoor-climate' => [
                'title' => 'Outdoor Climate',
                'summary' => 'Heaters and misting fans for patio and tent comfort.',
                'body' => 'Climate units publish power notes before delivery.',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80',
            ],
            'delivery-setup' => [
                'title' => 'Delivery & Setup',
                'summary' => 'Crew hours for load-in, placement, and strike.',
                'body' => 'Setup hours track against the same rental as the gear list.',
                'image' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
