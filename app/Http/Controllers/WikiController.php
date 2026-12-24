<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Entry;
use App\Models\EntryRelation;
use App\Models\Timeline;
use Illuminate\Http\Request;

class WikiController extends Controller
{
    public function home()
    {
        return view('wiki.home', [
            'categories' => Category::withCount('entries')->orderBy('sort_order')->get(),
            'featured' => Entry::with('category')->where('is_featured', true)->latest('id')->take(6)->get(),
            'timelines' => Timeline::orderBy('sort_order')->take(5)->get(),
        ]);
    }

    public function index(Request $request)
    {
        $entries = Entry::query()
            ->with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q');
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('subtitle', 'like', "%{$q}%")
                        ->orWhere('summary', 'like', "%{$q}%")
                        ->orWhere('body_markdown', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('category'), fn ($q) =>
                $q->whereHas('category', fn ($c) => $c->where('slug', $request->category))
            )
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status_badge', $request->status)
            )
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('wiki.index', [
            'entries' => $entries,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $entry = Entry::with(['category', 'outgoingRelations.target', 'incomingRelations.source', 'timelines'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('wiki.show', compact('entry'));
    }

    public function timeline()
    {
        $timelines = Timeline::with('relatedEntry')->orderBy('sort_order')->get()->groupBy('era');

        return view('wiki.timeline', compact('timelines'));
    }

    public function searchJson(Request $request)
    {
        $query = Entry::query()->with('category');

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('subtitle', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%")
                    ->orWhere('body_markdown', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $slug = $request->string('category')->toString();
            $query->whereHas('category', fn ($c) => $c->where('slug', $slug));
        }

        if ($request->filled('status')) {
            $query->where('status_badge', $request->string('status')->toString());
        }

        $entries = $query->orderBy('title')->take(24)->get()->map(fn ($e) => [
            'title' => $e->title,
            'subtitle' => $e->subtitle,
            'summary' => $e->summary,
            'status_badge' => $e->status_badge,
            'category_name' => $e->category->name ?? 'Uncategorized',
            'url' => route('wiki.show', $e->slug),
        ]);

        return response()->json([
            'total' => $entries->count(),
            'entries' => $entries,
        ]);
    }

    public function latestPulse()
    {
        $entryTs = Entry::max('updated_at');
        $relTs = EntryRelation::max('updated_at');
        $latest = collect([$entryTs, $relTs])->filter()->max();

        return response()->json([
            'latest_updated_at' => $latest ? (string) $latest : null,
        ]);
    }
}