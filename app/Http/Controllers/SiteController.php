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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Agency Payroll',
                'category' => 'Professional services',
                'blurb' => 'Pay period, Worker, Deductions, Billable, Window start, Sequence',
                'body' => 'Summitfield records Agency Payroll for Agency Payroll in Paris.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Agency Payroll',
                'category' => 'Professional services',
                'blurb' => 'Account, Contact, Owner, Priority, Channel, Window start',
                'body' => 'Summitfield records Accounts · Agency Payroll for Agency Payroll in Paris.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Summitfield',
                'category' => 'Professional services',
                'blurb' => 'Payer, Issued, Tax, Money state, Reference, Money note',
                'body' => 'Summitfield records Money · Summitfield for Agency Payroll in Paris.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Paris',
                'category' => 'Professional services',
                'blurb' => 'Role title, Shift, Hours this week, Badge, Crew note, Emergency contact',
                'body' => 'Summitfield records Crew · Paris for Agency Payroll in Paris.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Agency Payroll',
                'category' => 'Professional services',
                'blurb' => 'Item, Pack quantity, Last cost, Lead days, Next delivery, Supplier contact',
                'body' => 'Summitfield records Suppliers · Agency Payroll for Agency Payroll in Paris.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Summitfield',
                'category' => 'Professional services',
                'blurb' => 'Owner, Location, Witness, File reference, Visible to the team, Happened',
                'body' => 'Summitfield records Diary · Summitfield for Agency Payroll in Paris.',
                'image' => '',
            ],
        ];
    }
}
