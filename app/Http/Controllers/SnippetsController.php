<?php

namespace App\Http\Controllers;

use App\Http\Requests\SnippetRequest;
use App\Models\Snippet;
use Illuminate\Http\Request;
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

        $snippets = $user->snippets()
            ->when($selectedLanguage, fn ($query) => $query->where('language', $selectedLanguage))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('snippets.index', [
            'snippets' => $snippets,
            'languages' => Snippet::LANGUAGES,
            'counts' => $counts,
            'total' => $counts->sum(),
            'selectedLanguage' => $selectedLanguage,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('snippets.create', [
            'languages' => Snippet::LANGUAGES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SnippetRequest $request)
    {
        $request->user()->snippets()->create($request->validated());

        return redirect()->route('snippets.index')
            ->with('success', 'Snippet created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Snippet $snippet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Snippet $snippet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Snippet $snippet)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Snippet $snippet)
    {
        //
    }
}
