<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\SearchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SearchController extends Controller
{
    private const SORTABLE = ['created_at', 'title', 'views', 'downloads'];

    /**
     * Search for publications.
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'query' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', Rule::in(Publication::TYPES)],
            'sort' => ['nullable', 'string', Rule::in(self::SORTABLE)],
            'order' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ]);

        $query = $validated['query'] ?? null;
        $type = $validated['type'] ?? null;
        $sort = $validated['sort'] ?? 'created_at';
        $order = $validated['order'] ?? 'desc';

        $publications = Publication::query()->published();

        if (is_string($query) && $query !== '') {
            $publications->search($query);

            if (Auth::check() && mb_strlen($query) > 2) {
                SearchHistory::updateOrCreate(
                    ['user_id' => Auth::id(), 'query' => $query],
                    ['ip_address' => $request->ip()]
                );
            }
        }

        if ($type) {
            $publications->where('publication_type', $type);
        }

        $results = $publications->orderBy($sort, $order)->paginate(10)->withQueryString();

        return view('search.results', [
            'publications' => $results,
            'query' => $query,
            'type' => $type,
            'sort' => $sort,
            'order' => $order,
        ]);
    }

    /**
     * Get search suggestions based on previous searches and publication titles.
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

        $titleSuggestions = Publication::published()
            ->where('title', 'like', "%{$query}%")
            ->limit(4)
            ->pluck('title')
            ->all();

        $keywordSuggestions = Publication::published()
            ->whereNotNull('keywords')
            ->where('keywords', 'like', "%{$query}%")
            ->limit(3)
            ->pluck('keywords')
            ->flatMap(function ($keywords) {
                return explode(',', (string) $keywords);
            })
            ->map(function ($keyword) {
                return trim($keyword);
            })
            ->filter(function ($keyword) use ($query) {
                return $keyword !== '' && stripos($keyword, $query) !== false;
            })
            ->unique()
            ->values()
            ->all();

        $historySuggestions = [];
        if (Auth::check()) {
            $historySuggestions = SearchHistory::where('user_id', Auth::id())
                ->where('query', 'like', "%{$query}%")
                ->orderBy('updated_at', 'desc')
                ->limit(3)
                ->pluck('query')
                ->all();
        }

        $suggestions = collect(array_merge($titleSuggestions, $keywordSuggestions, $historySuggestions))
            ->unique()
            ->take(10)
            ->values()
            ->all();

        return response()->json($suggestions);
    }
}
