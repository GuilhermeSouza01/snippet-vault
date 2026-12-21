<?php

namespace App\Http\Controllers;

use App\Http\Requests\SnippetRequest;
use App\Models\Snippet;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SnippetsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $counts = $user->snippets()
            ->selectRaw('language, COUNT(*) as total')
            ->groupBy('language')
            ->pluck('total', 'language')
            ->map(fn ($total): int => (int) $total);

        $selectedLanguage = $request->query('language');

        if (! is_string($selectedLanguage) || ! array_key_exists($selectedLanguage, Snippet::LANGUAGES)) {
            $selectedLanguage = null;
        }

        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $search = $search === '' ? null : $search;

        $showFavorites = $request->query('tab') === 'favorites';
        $favoritesCount = $user->favoriteSnippets()->count();

        $snippets = $user->snippets()
            ->when($selectedLanguage, fn ($query) => $query->where('language', $selectedLanguage))
            ->when($showFavorites, fn ($query) => $query->whereHas(
                'favoriteUsers',
                fn ($favoriteQuery) => $favoriteQuery->whereKey($user->id),
            ))
            ->when($search, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('language', 'like', "%{$search}%")
                        ->orWhereHas('tags', fn ($tagQuery) => $tagQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->with('tags')
            ->withCount(['favoriteUsers as favorites_count'])
            ->withExists(['favoriteUsers as is_favorited' => fn ($favoriteQuery) => $favoriteQuery->whereKey($user->id)])
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('snippets.index', [
            'snippets' => $snippets,
            'languages' => Snippet::LANGUAGES,
            'counts' => $counts,
            'total' => $counts->sum(),
            'selectedLanguage' => $selectedLanguage,
            'search' => $search,
            'showFavorites' => $showFavorites,
            'favoritesCount' => $favoritesCount,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('snippets.create', [
            'languages' => Snippet::LANGUAGES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SnippetRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $tags = $validated['tags'] ?? null;
        unset($validated['tags']);
        $snippet = $request->user()->snippets()->create($validated);

        if (array_key_exists('tags', $request->validated())) {
            $this->syncTags($snippet, $tags, $request->user());
        }

        return redirect()->route('snippets.index')
            ->with('success', 'Snippet criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Snippet $snippet): View
    {
        Gate::authorize('view', $snippet);

        $snippet->load('tags');
        $snippet->loadCount(['favoriteUsers as favorites_count']);
        $snippet->loadExists(['favoriteUsers as is_favorited' => fn ($favoriteQuery) => $favoriteQuery->whereKey($request->user()->id)]);

        return view('snippets.show', [
            'snippet' => $snippet,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Snippet $snippet): View
    {
        Gate::authorize('update', $snippet);

        $snippet->load('tags');

        return view('snippets.edit', [
            'snippet' => $snippet,
            'languages' => Snippet::LANGUAGES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SnippetRequest $request, Snippet $snippet): RedirectResponse
    {
        Gate::authorize('update', $snippet);

        $validated = $request->validated();
        $hasTags = array_key_exists('tags', $validated);
        $tags = $validated['tags'] ?? null;
        unset($validated['tags']);

        $snippet->update($validated);

        if ($hasTags) {
            $this->syncTags($snippet, $tags, $request->user());
        }

        return redirect()->route('snippets.show', $snippet)
            ->with('success', 'Snippet atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Snippet $snippet): RedirectResponse
    {
        Gate::authorize('delete', $snippet);

        $snippet->delete();

        return redirect()->route('snippets.index')
            ->with('success', 'Snippet excluído com sucesso.');
    }

    /**
     * Toggle the authenticated user's favorite on the given snippet.
     */
    public function toggleFavorite(Request $request, Snippet $snippet): RedirectResponse
    {
        Gate::authorize('view', $snippet);

        $result = $snippet->favoriteUsers()->toggle($request->user()->id);

        $message = $result['attached'] === []
            ? 'Snippet removido dos favoritos.'
            : 'Snippet adicionado aos favoritos.';

        return back()->with('success', $message);
    }

    private function syncTags(Snippet $snippet, ?string $tags, User $user): void
    {
        $names = collect(explode(',', (string) $tags))
            ->map(fn (string $name): string => Str::lower(trim($name)))
            ->filter()
            ->unique()
            ->values();

        $tagIds = $names
            ->map(fn (string $name): int => $user->tags()->firstOrCreate(['name' => $name])->id)
            ->all();

        $snippet->tags()->sync($tagIds);
    }
}
