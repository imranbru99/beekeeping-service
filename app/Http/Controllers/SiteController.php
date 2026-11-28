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

        return back()->with('success', 'Thanks! Combwright will follow up within one business day — sooner for active swarms in season.');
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
            'hive-installation' => [
                'title' => 'Hive Installation',
                'summary' => 'Site assessment, stand setup, and nuc or package install with orientation flight notes.',
                'body' => 'Combwright checks sun, wind, water, and neighbor setbacks before installing so new colonies start with fewer stress factors.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'seasonal-management' => [
                'title' => 'Seasonal Management',
                'summary' => 'Inspection visits, mite plans, feeding decisions, and harvest readiness checks.',
                'body' => 'Managed accounts get scheduled inspections matched to WNC nectar flows with treatment logs stored on the hive record.',
                'image' => 'https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1600&q=80',
            ],
            'swarm-capture' => [
                'title' => 'Swarm Capture',
                'summary' => 'In-season swarm calls with safe collection and rehoming options.',
                'body' => 'We capture accessible swarms, document property conditions, and advise on follow-up hive placement when clients want bees kept.',
                'image' => 'https://images.unsplash.com/photo-1563974318767-a4de8559bc47?auto=format&fit=crop&w=1600&q=80',
            ],
            'pollination-placement' => [
                'title' => 'Pollination Placement',
                'summary' => 'Short-term hive drops for orchards and market gardens with pickup windows.',
                'body' => 'Pollination jobs include hive counts, placement maps, and pickup dates tracked so crops and colonies stay coordinated.',
                'image' => 'https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80',
            ],
            'queen-replacement' => [
                'title' => 'Queen Replacement',
                'summary' => 'Marked queen intro with colony temperament and brood notes.',
                'body' => 'When colonies stall or go mean, Combwright evaluates brood patterns and introduces queens with follow-up checks.',
                'image' => 'https://images.unsplash.com/photo-1507427100689-2bf8574e32d4?auto=format&fit=crop&w=1600&q=80',
            ],
            'equipment-mentoring' => [
                'title' => 'Equipment Mentoring',
                'summary' => 'Hands-on coaching for new keepers on frames, smokers, and inspection rhythm.',
                'body' => 'Mentoring visits teach safe inspection habits while Combwright still logs the hive health record.',
                'image' => 'https://images.unsplash.com/photo-1471943311425-4f7a4e8b8c2c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
