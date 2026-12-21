<x-layout :title="$snippet->title . ' — CodeVault'">
    @php
        $lang = $snippet->languageData();
    @endphp

    <div class="space-y-6">
        <div class="breadcrumbs text-sm">
            <ul>
                <li><a href="{{ route('snippets.index') }}">Snippets</a></li>
                <li>{{ $snippet->title }}</li>
            </ul>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="badge badge-sm font-semibold"
                        style="background-color: {{ $lang['color'] }}; color: #111;"
                    >
                        {{ $lang['abbr'] }}
                    </span>

                    @if ($snippet->is_new)
                        <span class="badge badge-accent badge-sm font-semibold">NOVO</span>
                    @endif
                </div>

                <h1 class="text-3xl font-bold tracking-tight">{{ $snippet->title }}</h1>

                @if (filled($snippet->description))
                    <p class="opacity-70">{{ $snippet->description }}</p>
                @endif

                @if ($snippet->tags->isNotEmpty())
                    <div class="flex flex-wrap gap-1">
                        @foreach ($snippet->tags as $tag)
                            <span class="badge badge-ghost badge-sm">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('snippets.edit', $snippet) }}" class="btn btn-sm">Editar</a>

                <div x-data="{ confirming: false }" x-on:keydown.escape.window="confirming = false">
                    <button type="button" class="btn btn-error btn-sm" x-on:click="confirming = true">
                        Excluir
                    </button>

                    <div
                        x-show="confirming"
                        x-cloak
                        class="modal modal-open"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="delete-snippet-title"
                    >
                        <div class="modal-box">
                            <h2 id="delete-snippet-title" class="text-lg font-bold">Excluir snippet?</h2>
                            <p class="py-4 opacity-70">Essa ação remove o snippet da sua listagem.</p>

                            <div class="modal-action">
                                <button type="button" class="btn btn-ghost" x-on:click="confirming = false">
                                    Cancelar
                                </button>

                                <form method="POST" action="{{ route('snippets.destroy', $snippet) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-error">Excluir</button>
                                </form>
                            </div>
                        </div>

                        <div class="modal-backdrop" x-on:click="confirming = false"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-border overflow-hidden bg-base-100" x-data="copyButton">
            <div class="flex items-center justify-between border-b border-base-content/10 px-4 py-2">
                <span class="text-xs font-semibold uppercase tracking-wide opacity-60">
                    {{ $snippet->languageLabel() }}
                </span>

                <button
                    type="button"
                    class="btn btn-xs btn-outline"
                    x-on:click="copy($refs.code.innerText)"
                >
                    <span x-text="copied ? 'Copiado!' : 'Copiar'">Copiar</span>
                </button>
            </div>

            <pre class="overflow-x-auto p-4 text-sm leading-relaxed"><code x-ref="code">{{ $snippet->code }}</code></pre>
        </div>
    </div>
</x-layout>
