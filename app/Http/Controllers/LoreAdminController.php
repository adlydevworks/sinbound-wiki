<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Entry;
use App\Models\EntryRelation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoreAdminController extends Controller
{
    public function index()
    {
        $entries = Entry::with('category')->latest('id')->paginate(15);

        return view('wiki.admin-entries', compact('entries'));
    }

    public function create()
    {
        return view('wiki.admin-entry-form', [
            'entry' => new Entry(),
            'categories' => Category::orderBy('sort_order')->get(),
            'allEntries' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateEntry($request);

        $entry = Entry::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(4)),
            'category_id' => $data['category_id'],
            'subtitle' => $data['subtitle'] ?? null,
            'status_badge' => $data['status_badge'],
            'summary' => $data['summary'] ?? null,
            'body_markdown' => $data['body_markdown'] ?? null,
            'aliases' => $this->parseAliases($request->input('aliases_text')),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => now(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.entries.edit', $entry)
            ->with('status', 'Entri lore berhasil dibuat.');
    }

    public function edit(Entry $entry)
    {
        $entry->load('outgoingRelations.target');

        return view('wiki.admin-entry-form', [
            'entry' => $entry,
            'categories' => Category::orderBy('sort_order')->get(),
            'allEntries' => Entry::where('id', '!=', $entry->id)->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Entry $entry)
    {
        $data = $this->validateEntry($request);

        $entry->update([
            'title' => $data['title'],
            'category_id' => $data['category_id'],
            'subtitle' => $data['subtitle'] ?? null,
            'status_badge' => $data['status_badge'],
            'summary' => $data['summary'] ?? null,
            'body_markdown' => $data['body_markdown'] ?? null,
            'aliases' => $this->parseAliases($request->input('aliases_text')),
            'is_featured' => $request->boolean('is_featured'),
            'updated_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Entri lore diperbarui.');
    }

    public function destroy(Entry $entry)
    {
        $entry->delete();

        return redirect()
            ->route('admin.entries.index')
            ->with('status', 'Entri lore dihapus.');
    }

    public function storeRelation(Request $request, Entry $entry)
    {
        $data = $request->validate([
            'target_entry_id' => ['required', 'exists:entries,id', 'different:entry'],
            'relation_type' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        EntryRelation::updateOrCreate(
            [
                'source_entry_id' => $entry->id,
                'target_entry_id' => $data['target_entry_id'],
                'relation_type' => $data['relation_type'],
            ],
            ['notes' => $data['notes'] ?? null]
        );

        return back()->with('status', 'Relasi berhasil disimpan.');
    }

    public function destroyRelation(EntryRelation $relation)
    {
        $relation->delete();

        return back()->with('status', 'Relasi dihapus.');
    }

    private function validateEntry(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'status_badge' => ['required', 'in:Canon,Draft,WIP,TBA'],
            'summary' => ['nullable', 'string'],
            'body_markdown' => ['nullable', 'string'],
            'aliases_text' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }

    private function parseAliases(?string $text): array
    {
        return collect(explode(',', (string) $text))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}