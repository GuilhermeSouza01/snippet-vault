<x-layout :title="'Novo snippet — CodeVault'">
    <div class="mx-auto flex max-w-2xl flex-col gap-5">
        <div class="breadcrumbs text-sm">
            <ul>
                <li><a href="{{ route('snippets.index') }}">Snippets</a></li>
                <li>Novo snippet</li>
            </ul>
        </div>
        <h1 class="text-3xl font-bold tracking-tight">Novo snippet</h1>
        <form method="POST" action="{{ route('snippets.store') }}" class="card card-border bg-base-200">
            @csrf

            <div class="card-body gap-4">

                {{-- Título --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Título</legend>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="input w-full @error('title') input-error @enderror"
                           placeholder="Ex.: Eloquent withCount">
                    @error('title')
                    <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Linguagem --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Linguagem</legend>
                    <select name="language" class="select w-full @error('language') select-error @enderror">
                        @foreach ($languages as $value => $label)
                            <option value="{{ $value }}" @selected(old('language') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('language')
                    <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Tags --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Tags</legend>
                    <input type="text" name="tags" value="{{ old('tags') }}"
                           class="input w-full @error('tags') input-error @enderror"
                           placeholder="Laravel, Eloquent">
                    @error('tags')
                        <p class="label text-error" >{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Descrição --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Descrição</legend>
                    <input type="text" name="description" value="{{ old('description') }}"
                           class="input w-full @error('description') input-error @enderror"
                           placeholder="O que esse snippet faz?">
                    @error('description')
                    <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Código --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Código</legend>
                    <textarea name="code" rows="8"
                              class="textarea w-full font-mono text-sm @error('code') textarea-error @enderror"
                              placeholder="Cole o trecho de código aqui">{{ old('code') }}</textarea>
                    @error('code')
                    <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Ações --}}
                <div class="card-actions justify-end">
                    <a href="{{ route('snippets.index') }}" class="btn btn-ghost">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar snippet</button>
                </div>
            </div>
        </form>
    </div>

</x-layout>
