<x-layout>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto mt-6">
            <legend class="fieldset-legend">Entrar</legend>

            <label class="label" for="email">E-mail</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="input @error('email') input-error @enderror"
                placeholder="E-mail"
                required
                autofocus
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

            <label class="label gap-2 justify-start cursor-pointer mt-2">
                <input type="checkbox" name="remember" value="1" class="checkbox checkbox-sm" @checked(old('remember')) />
                <span>Lembrar de mim</span>
            </label>

            <button class="btn btn-neutral mt-4">Entrar</button>

            <p class="text-sm text-center mt-2">
                Não tem uma conta?
                <a href="{{ route('register') }}" class="link link-primary">Criar conta</a>
            </p>
        </fieldset>
    </form>

</x-layout>
