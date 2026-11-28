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

        return back()->with('success', 'Thanks! Fileroot will follow up within one business day — sooner in peak season.');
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
            'individual-return' => [
                'title' => 'Individual Return',
                'summary' => 'W-2, 1099, and itemized or standard deduction returns with e-file.',
                'body' => 'Fileroot intakes documents on a checklist and keeps e-file acknowledgments on your return job.',
                'image' => 'https://images.unsplash.com/photo-1586486855514-8c633cc6fd38?auto=format&fit=crop&w=1600&q=80',
            ],
            'llc-scorp-return' => [
                'title' => 'LLC / S-Corp Return',
                'summary' => 'Partnership and S-corp filings coordinated with owner K-1s.',
                'body' => 'Business returns track entity elections and owner basis notes for next year.',
                'image' => 'https://images.unsplash.com/photo-1554224311-beee4ece2c0e?auto=format&fit=crop&w=1600&q=80',
            ],
            'quarterly-estimates' => [
                'title' => 'Quarterly Estimates',
                'summary' => 'Safe-harbor and projection-based vouchers when income shifts.',
                'body' => 'Estimate reviews update vouchers when freelance or LLC income changes mid-year.',
                'image' => 'https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=1600&q=80',
            ],
            'amended-return' => [
                'title' => 'Amended Return',
                'summary' => '1040-X and business amendments with clear change notes.',
                'body' => 'Amendments document what changed so you are not re-explaining next April.',
                'image' => 'https://images.unsplash.com/photo-1563986768494-4dee2763ff36?auto=format&fit=crop&w=1600&q=80',
            ],
            'prior-year-catchup' => [
                'title' => 'Prior-Year Catch-Up',
                'summary' => 'Multi-year filings brought current with organized workpapers.',
                'body' => 'Catch-up projects sequence years so penalties and credits are handled in order.',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80',
            ],
            'irs-notice-response' => [
                'title' => 'IRS Notice Response',
                'summary' => 'Letter review and response drafting with deadline tracking.',
                'body' => 'Notice jobs store the letter, due date, and response draft on one record.',
                'image' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
