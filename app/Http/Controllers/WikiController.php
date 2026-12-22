<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Entry;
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
}