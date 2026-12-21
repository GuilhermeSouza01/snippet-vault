@props(['snippet'])
@php
    $lang = $snippet->languageData();
@endphp
<a href="{{ route('snippets.show', $snippet) }}" class="block h-full">
    <div class="card card-border bg-base-100 transition hover:border-base-content/30 h-full">
        <div class="card-body">
            <div class="flex items-center justify-between gap-2">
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

            <h2 class="card-title text-lg">{{ $snippet->title }}</h2>

            @if (filled($snippet->description))
                <p class="text-sm opacity-70">{{ $snippet->description }}</p>
            @endif
            @if ($snippet->tags->isNotEmpty())
                <div class="flex flex-wrap gap-1">
                    @foreach ($snippet->tags as $tag)
                        <span class="badge badge-ghost badge-sm">#{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</a>
