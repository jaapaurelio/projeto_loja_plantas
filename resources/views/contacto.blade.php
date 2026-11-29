@extends('layouts.app', ['title' => 'Contacto'])

@section('content')
    <div class="max-w-3xl">
        <p class="text-sm font-semibold uppercase tracking-wide text-green-600">Fale connosco</p>
        <h1 class="mt-2 text-3xl font-bold text-green-950">Contacto</h1>
        <p class="mt-3 text-gray-600">
            Estamos disponíveis para ajudar a escolher a planta certa para a sua casa.
        </p>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-green-100">
            <h2 class="text-xl font-semibold text-gray-900">Informações</h2>
            <dl class="mt-5 space-y-4 text-gray-600">
                <div>
                    <dt class="font-medium text-gray-900">Email</dt>
                    <dd>geral@lojadeplantas.pt</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-900">Telefone</dt>
                    <dd>291 000 000</dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-900">Morada</dt>
                    <dd>Rua das Plantas, 12, Funchal</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-green-100">
            <h2 class="text-xl font-semibold text-gray-900">Horário</h2>
            <p class="mt-5 text-gray-600">Segunda a sexta-feira: 9:00–18:00</p>
            <p class="mt-2 text-gray-600">Sábado: 9:00–13:00</p>
            <p class="mt-2 text-gray-600">Domingo: encerrado</p>
        </section>
    </div>

    <div class="mt-8">
        <h2 class="text-2xl font-bold text-green-950">Enviar mensagem</h2>
        <p class="mt-2 text-gray-600">Preencha o formulário abaixo e responderemos o mais breve possível.</p>
    </div>

    <form method="POST" action="{{ route('contacto.store') }}" class="mt-6 max-w-2xl space-y-6">
        @csrf

        @if (session('sucesso'))
            <div id="flash-sucesso" class="rounded-lg bg-green-100 border-2 border-green-500 p-4 text-green-900">
                ✅ {{ session('sucesso') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 border-2 border-red-500 p-4 text-red-900">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <x-input-label for="nome" value="Nome" />
            <x-text-input id="nome" name="nome" type="text" :value="old('nome')" required
                          class="mt-1 w-full" minlength="2" maxlength="100" />
            <x-input-error :messages="$errors->get('nome')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email')" required
                          class="mt-1 w-full" maxlength="100" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="assunto" value="Assunto" />
            <x-text-input id="assunto" name="assunto" type="text" :value="old('assunto')" required
                          class="mt-1 w-full" minlength="5" maxlength="150" />
            <x-input-error :messages="$errors->get('assunto')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="mensagem" value="Mensagem" />
            <textarea id="mensagem" name="mensagem" rows="6"
                      class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                      minlength="10" maxlength="2000" required>{{ old('mensagem') }}</textarea>
            <x-input-error :messages="$errors->get('mensagem')" class="mt-2" />
            <p class="mt-1 text-sm text-gray-500">Mínimo 10 caracteres, máximo 2000.</p>
        </div>

        <x-primary-button>Enviar mensagem</x-primary-button>
    </form>

    @if (session('sucesso'))
        <script>
            setTimeout(function () {
                var el = document.getElementById('flash-sucesso');
                if (el) {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(function () { el.remove(); }, 500);
                }
            }, 5000);
        </script>
    @endif
@endsection
