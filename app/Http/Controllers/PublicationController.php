<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    /**
     * Allowed sort columns and directions.
     */
    private const SORTABLE_COLUMNS = ['created_at', 'title', 'views', 'downloads'];

    /**
     * Allowed publication types.
     */
    private const PUBLICATION_TYPES = ['jurnal', 'karya ilmiah', 'artikel', 'makalah', 'skripsi', 'tesis', 'disertasi'];

    /**
     * Resolve the sort column and order from the request.
     */
    private function resolveSort(Request $request): array
    {
        $sort = in_array($request->query('sort'), self::SORTABLE_COLUMNS, true)
            ? $request->query('sort')
            : 'created_at';
        $order = $request->query('order') === 'asc' ? 'asc' : 'desc';

        return [$sort, $order];
    }

    /**
     * Check whether the given publication may be viewed by the current visitor.
     */
    private function canView(Publication $publication): bool
    {
        if ($publication->status === 'published') {
            return true;
        }

        $user = Auth::user();

        return $user && ($user->isAdmin() || $user->id === $publication->user_id);
    }

    /**
     * Check whether the given publication may be modified by the current user.
     */
    private function canModify(Publication $publication): bool
    {
        $user = Auth::user();

        return $user && ($user->isAdmin() || $user->id === $publication->user_id);
    }

    /**
     * Display a listing of the resource (management view for publisher & admin).
     */
    public function index(Request $request)
    {
        $query = Publication::query()->with('user');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('authors', 'like', "%{$search}%")
                  ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('publication_type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by user if not admin
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        // Sort
        [$sort, $order] = $this->resolveSort($request);
        $query->orderBy($sort, $order);

        $publications = $query->paginate(10)->withQueryString();

        return view('publications.index', [
            'publications' => $publications,
            'search' => $request->search,
            'type' => $request->type,
            'status' => $request->status,
            'sort' => $sort,
            'order' => $order
        ]);
    }

    /**
     * Public catalog of published publications (no authentication required).
     */
    public function explore(Request $request)
    {
        $query = Publication::query()
            ->with('user')
            ->where('status', 'published');

        if ($request->filled('query')) {
            $search = $request->query('query');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('abstract', 'like', "%{$search}%")
                  ->orWhere('authors', 'like', "%{$search}%")
                  ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('publication_type', $request->query('type'));
        }

        [$sort, $order] = $this->resolveSort($request);
        $query->orderBy($sort, $order);

        $publications = $query->paginate(12)->withQueryString();

        return view('publications.explore', [
            'publications' => $publications,
            'query' => $request->query('query'),
            'type' => $request->query('type'),
            'sort' => $sort,
            'order' => $order
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('publications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'publication_type' => ['required', 'string', 'in:' . implode(',', self::PUBLICATION_TYPES)],
            'authors' => 'required|string|max:255',
            'keywords' => 'nullable|string|max:255',
            'abstract' => 'required|string',
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $publication = new Publication();
        $publication->title = $validated['title'];
        $publication->publication_type = $validated['publication_type'];
        $publication->authors = $validated['authors'];
        $publication->keywords = $validated['keywords'] ?? null;
        $publication->abstract = $validated['abstract'];
        $publication->content = $validated['content'];
        $publication->user_id = Auth::id();
        $publication->status = 'draft';

        // Store the uploaded file (if any) on the public disk
        if ($request->hasFile('file')) {
            $publication->file_path = $request->file('file')->store('publications', 'public');
        }

        $publication->save();

        return redirect()->route('publications.show', $publication->id)
            ->with('success', 'Publication created successfully and is awaiting review by an administrator.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Publication $publication)
    {
        // Only published publications are public; drafts/rejected are owner & admin only
        if (!$this->canView($publication)) {
            abort(403, 'You do not have permission to view this publication.');
        }

        // Increment view count
        $publication->increment('views');

        return view('publications.show', compact('publication'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publication $publication)
    {
        if (!$this->canModify($publication)) {
            abort(403, 'You are not authorized to edit this publication.');
        }

        return view('publications.edit', compact('publication'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publication $publication)
    {
        if (!$this->canModify($publication)) {
            abort(403, 'You are not authorized to update this publication.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'publication_type' => ['required', 'string', 'in:' . implode(',', self::PUBLICATION_TYPES)],
            'authors' => 'required|string|max:255',
            'keywords' => 'nullable|string|max:255',
            'abstract' => 'required|string',
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'status' => 'nullable|string|in:draft,published,rejected',
        ]);

        $publication->title = $validated['title'];
        $publication->publication_type = $validated['publication_type'];
        $publication->authors = $validated['authors'];
        $publication->keywords = $validated['keywords'] ?? null;
        $publication->abstract = $validated['abstract'];
        $publication->content = $validated['content'];

        // Replace the file if a new one is uploaded
        if ($request->hasFile('file')) {
            if ($publication->file_path && Storage::disk('public')->exists($publication->file_path)) {
                Storage::disk('public')->delete($publication->file_path);
            }
            $publication->file_path = $request->file('file')->store('publications', 'public');
        }

        // Update status only if admin
        if (Auth::user()->isAdmin() && $request->filled('status')) {
            $publication->status = $validated['status'];
        }

        $publication->save();

        return redirect()->route('publications.show', $publication->id)
            ->with('success', 'Publication updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        if (!$this->canModify($publication)) {
            abort(403, 'You are not authorized to delete this publication.');
        }

        // Delete file if exists
        if ($publication->file_path && Storage::disk('public')->exists($publication->file_path)) {
            Storage::disk('public')->delete($publication->file_path);
        }

        $publication->delete();

        return redirect()->route('publications.index')
            ->with('success', 'Publication deleted successfully.');
    }

    /**
     * Download the publication file.
     */
    public function download(Publication $publication)
    {
        if (!$this->canView($publication)) {
            abort(403, 'You do not have permission to download this publication.');
        }

        if (!$publication->file_path || !Storage::disk('public')->exists($publication->file_path)) {
            return redirect()->route('publications.show', $publication->id)
                ->with('error', 'The file for this publication is not available.');
        }

        // Increment download count
        $publication->increment('downloads');

        $filename = \Illuminate\Support\Str::slug($publication->title) . '.' . pathinfo($publication->file_path, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($publication->file_path, $filename);
    }

    /**
     * Get publication title suggestions for autocomplete.
     */
    public function suggestions(Request $request)
    {
        $term = $request->query('query');

        if (!$term || strlen($term) < 2) {
            return response()->json([]);
        }

        $query = Publication::query();

        // Filter by user if not admin
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $suggestions = $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('authors', 'like', "%{$term}%");
            })
            ->limit(10)
            ->get(['id', 'title', 'authors'])
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'text' => $item->title,
                    'authors' => $item->authors
                ];
            });

        return response()->json($suggestions);
    }
}
