@props(['snippet'])
@php
    $lang = $snippet->languageData();
@endphp
<a href="{{ route('snippets.show', $snippet) }}">
    <div class="card card-border bg-base-100 transition hover:border-base-content/30">
        <div class="card-body">
            <div class="flex items-start justify-between gap-2">
                <h2 class="card-title">{{ $snippet->title }}</h2>

                <span
                    class="badge badge-sm font-semibold"
                    style="background-color: {{ $lang['color'] }}; color: #111;"
                >
                    {{ $lang['abbr'] }}
                </span>
            </div>

            <p>{{ $snippet->description }}</p>
        </div>
    </div>
</a>

