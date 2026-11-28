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

        return back()->with('success', 'Thanks! Clearhaven will follow up within one business day.');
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
            'full-skin-check' => [
                'title' => 'Full-Body Skin Check',
                'summary' => 'Systematic exam with photo notes for watched lesions.',
                'body' => 'Clearhaven maps concerning spots so year-over-year checks compare the same sites.',
                'image' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=1600&q=80',
            ],
            'acne-program' => [
                'title' => 'Acne Program',
                'summary' => 'Medical acne plans with product and refill tracking.',
                'body' => 'Acne visits store regimen changes so flare patterns are visible at follow-up.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'lesion-biopsy' => [
                'title' => 'Lesion Biopsy',
                'summary' => 'Shave or punch biopsy with pathology callback windows.',
                'body' => 'Biopsy jobs keep specimen IDs and result calls on the ERP record.',
                'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1600&q=80',
            ],
            'cryotherapy' => [
                'title' => 'Cryotherapy',
                'summary' => 'Liquid nitrogen treatment for eligible lesions.',
                'body' => 'Cryo kits and lesion counts are logged so inventory matches procedure days.',
                'image' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80',
            ],
            'light-therapy' => [
                'title' => 'Light-Based Therapy',
                'summary' => 'Phototherapy blocks with dose notes and eye protection checks.',
                'body' => 'Light sessions store dose progression so protocols stay consistent.',
                'image' => 'https://images.unsplash.com/photo-1570172619604-71b83c1b5b8a?auto=format&fit=crop&w=1600&q=80',
            ],
            'cosmetic-consult' => [
                'title' => 'Cosmetic Consult',
                'summary' => 'Elective consults that stay honest about medical priorities first.',
                'body' => 'Cosmetic consults document goals without displacing medical dermatology needs.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
