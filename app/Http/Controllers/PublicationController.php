<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PublicationController extends Controller
{
    private const SORTABLE = ['created_at', 'title', 'views', 'downloads'];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Publication::query();

        $search = $request->input('search');
        if (is_string($search) && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('authors', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        $type = $request->input('type');
        if (is_string($type) && in_array($type, Publication::TYPES, true)) {
            $query->where('publication_type', $type);
        }

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $sort = $request->input('sort');
        $sort = is_string($sort) && in_array($sort, self::SORTABLE, true) ? $sort : 'created_at';

        $order = $request->input('order');
        $order = $order === 'asc' ? 'asc' : 'desc';

        $publications = $query->orderBy($sort, $order)->paginate(10)->withQueryString();

        return view('publications.index', [
            'publications' => $publications,
            'search' => is_string($search) ? $search : null,
            'type' => is_string($type) ? $type : null,
            'sort' => $sort,
            'order' => $order,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Publication::class);

        return view('publications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Publication::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'publication_type' => ['required', 'string', Rule::in(Publication::TYPES)],
            'authors' => ['required', 'string', 'max:255'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'abstract' => ['required', 'string'],
            'content' => ['required', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $publication = new Publication($validated);
        $publication->user_id = $request->user()->id;
        $publication->status = $request->user()->isAdmin()
            ? Publication::STATUS_PUBLISHED
            : Publication::STATUS_DRAFT;

        if ($request->hasFile('file')) {
            $publication->file_path = $request->file('file')->store('publications', 'public');
        }

        $publication->save();

        return redirect()->route('publications.show', $publication)
            ->with('success', 'Publication created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Publication $publication)
    {
        if (Gate::denies('view', $publication)) {
            abort(404);
        }

        $publication->loadMissing('user');

        $user = $request->user();
        $viewKey = 'publication_viewed_'.$publication->id;

        if ($publication->isPublished()
            && (! $user || $user->id !== $publication->user_id)
            && ! $request->session()->has($viewKey)) {
            $publication->increment('views');
            $request->session()->put($viewKey, true);
        }

        return view('publications.show', compact('publication'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publication $publication)
    {
        Gate::authorize('update', $publication);

        return view('publications.edit', compact('publication'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publication $publication)
    {
        Gate::authorize('update', $publication);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'publication_type' => ['required', 'string', Rule::in(Publication::TYPES)],
            'authors' => ['required', 'string', 'max:255'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'abstract' => ['required', 'string'],
            'content' => ['required', 'string'],
            'status' => ['nullable', 'string', Rule::in([
                Publication::STATUS_DRAFT,
                Publication::STATUS_PUBLISHED,
                Publication::STATUS_REJECTED,
            ])],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $publication->fill($validated);

        if ($request->user()->isAdmin() && array_key_exists('status', $validated)) {
            $publication->status = $validated['status'] ?? Publication::STATUS_DRAFT;
        }

        if ($request->hasFile('file')) {
            if ($publication->file_path) {
                Storage::disk('public')->delete($publication->file_path);
            }

            $publication->file_path = $request->file('file')->store('publications', 'public');
        }

        $publication->save();

        return redirect()->route('publications.show', $publication)
            ->with('success', 'Publication updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        Gate::authorize('delete', $publication);

        $publication->delete();

        return redirect()->route('publications.index')
            ->with('success', 'Publication deleted successfully.');
    }

    /**
     * Download the publication file.
     */
    public function download(Publication $publication)
    {
        Gate::authorize('download', $publication);

        if (! $publication->file_path || ! Storage::disk('public')->exists($publication->file_path)) {
            return redirect()->route('publications.show', $publication)
                ->with('error', 'The publication file is not available.');
        }

        $publication->increment('downloads');

        return Storage::disk('public')->download(
            $publication->file_path,
            basename($publication->file_path)
        );
    }

    /**
     * Get publication title suggestions for autocomplete.
     */
    public function suggestions(Request $request)
    {
        $query = $request->query('query');

        if (! is_string($query)) {
            return response()->json([]);
        }

        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $user = $request->user();
        $publications = Publication::query();

        if (! $user) {
            $publications->published();
        } elseif (! $user->isAdmin()) {
            $publications->where('user_id', $user->id);
        }

        $suggestions = $publications
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('authors', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'title', 'authors'])
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'text' => $item->title,
                    'authors' => $item->authors,
                ];
            });

        return response()->json($suggestions);
    }
}
