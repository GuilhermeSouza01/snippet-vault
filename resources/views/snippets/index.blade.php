<x-layout :title="'Snippets — CodeVault'">
    <div class="space-y-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-bold tracking-tight">
                Meus snippets
                <span class="text-base font-normal opacity-60">({{ $total }})</span>
            </h1>
            <a href="{{ route('snippets.create') }}" class="btn btn-primary btn-sm">Novo snippet</a>
        </header>

        <div class="tabs tabs-box w-fit max-w-full overflow-x-auto">
            <a
                href="{{ route('snippets.index') }}"
                class="tab whitespace-nowrap {{ $selectedLanguage === null ? 'tab-active' : '' }}"
            >
                Todos <span class="badge badge-sm">{{ $total }}</span>
            </a>

            @foreach ($languages as $value => $label)
                <a
                    href="{{ route('snippets.index', ['language' => $value]) }}"
                    class="tab whitespace-nowrap {{ $selectedLanguage === $value ? 'tab-active' : '' }}"
                >
                    {{ $label }} <span class="badge badge-sm">{{ $counts[$value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,300px),1fr))] gap-4">
            @forelse($snippets as $snippet)
                <x-card :snippet="$snippet" />
            @empty
                <div class="col-span-full rounded-box border border-dashed border-base-content/20 p-10 text-center opacity-70">
                    <p>Nenhum snippet encontrado.</p>
                    <a href="{{ route('snippets.create') }}" class="btn btn-primary btn-sm mt-4">Criar snippet</a>
                </div>
            @endforelse
        </div>

        {{ $snippets->links() }}
    </div>
</x-layout>
