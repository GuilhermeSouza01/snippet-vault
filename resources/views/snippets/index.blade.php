<x-layout :title="'Snippets — CodeVault'">
    <div class="space-y-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-3xl font-bold tracking-tight">
                Meus snippets
                <span class="text-base font-normal opacity-60">({{ $total }})</span>
            </h1>
            <a href="{{ route('snippets.create') }}" class="btn btn-primary btn-sm">Novo snippet</a>
        </header>

        <form method="GET" action="{{ route('snippets.index') }}" class="flex gap-2">
            @if ($selectedLanguage)
                <input type="hidden" name="language" value="{{ $selectedLanguage }}">
            @endif
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="input input-sm w-full max-w-sm"
                placeholder="Buscar por título, descrição, tag ou linguagem"
            />
            <button type="submit" class="btn btn-sm">Buscar</button>
            @if ($search)
                <a href="{{ route('snippets.index', array_filter(['language' => $selectedLanguage])) }}" class="btn btn-ghost btn-sm">Limpar</a>
            @endif
        </form>

        <div class="tabs tabs-box w-fit max-w-full overflow-x-auto">
            <a
                href="{{ route('snippets.index', array_filter(['search' => $search])) }}"
                class="tab whitespace-nowrap {{ $selectedLanguage === null ? 'tab-active' : '' }}"
            >
                Todos <span class="badge badge-sm">{{ $total }}</span>
            </a>

            @foreach ($languages as $value => $label)
                <a
                    href="{{ route('snippets.index', array_filter(['language' => $value, 'search' => $search])) }}"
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
                    <p>
                        @if ($search)
                            Nenhum snippet encontrado para "{{ $search }}".
                        @else
                            Nenhum snippet encontrado.
                        @endif
                    </p>
                    <a href="{{ route('snippets.create') }}" class="btn btn-primary btn-sm mt-4">Criar snippet</a>
                </div>
            @endforelse
        </div>

        {{ $snippets->links() }}
    </div>
</x-layout>
