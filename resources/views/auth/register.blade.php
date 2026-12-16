<x-layout>
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto mt-6">
            <legend class="fieldset-legend">Criar conta</legend>

            <label class="label" for="name">Nome</label>
            <input
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="input @error('name') input-error @enderror"
                placeholder="Nome"
                required
                autofocus
            />
            <x-forms.error name="name" />

            <label class="label" for="email">E-mail</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="input @error('email') input-error @enderror"
                placeholder="E-mail"
                required
            />
            <x-forms.error name="email" />

            <label class="label" for="password">Senha</label>
            <input
                id="password"
                type="password"
                name="password"
                class="input @error('password') input-error @enderror"
                placeholder="Senha"
                required
            />
            <x-forms.error name="password" />

            <button class="btn btn-neutral mt-4">Criar conta</button>

            <p class="text-sm text-center mt-2">
                Já tem uma conta?
                <a href="{{ route('login') }}" class="link link-primary">Entrar</a>
            </p>
        </fieldset>
    </form>

</x-layout>
