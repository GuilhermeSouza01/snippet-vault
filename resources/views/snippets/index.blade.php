<x-layout>
    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,340px),1fr))] gap-4">
        @forelse($snippets as $snippet)
            <x-card :snippet="$snippet" />
        @empty
            <p>No snippets yet. Create a new one.</p>
        @endforelse
    </div>

</x-layout>
