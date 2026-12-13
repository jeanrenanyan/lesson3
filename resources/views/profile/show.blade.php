<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Профиль и OAuth2
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('newAccessToken'))
                <section class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-2">Ваш новый Bearer-токен</h3>
                    <p class="mb-2">Скопируйте его сейчас: после обновления страницы секрет повторно не отображается.</p>
                    <textarea class="w-full border-gray-300 rounded-md" rows="4" readonly>{{ session('newAccessToken') }}</textarea>
                    <p class="mt-2 text-sm text-gray-600">
                        Для API передавайте заголовок:
                        <code>Authorization: Bearer &lt;токен&gt;</code>
                    </p>
                </section>
            @endif

            <section class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">Создать токен</h3>
                <p class="mb-4">Токен будет выпущен для вашей текущей учётной записи.</p>
                <form method="POST" action="{{ route('profile.tokens.store') }}">
                    @csrf
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md" type="submit">
                        Выпустить OAuth2-токен
                    </button>
                </form>
            </section>

            <section class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Выпущенные токены</h3>
                @forelse ($tokens as $token)
                    <div class="border-b py-4 last:border-b-0">
                        <p><strong>{{ $token->name }}</strong></p>
                        <p class="text-sm text-gray-600">
                            Создан: {{ $token->created_at }}
                            · Действует до: {{ $token->expires_at ?: 'без указанного срока' }}
                            · {{ $token->revoked ? 'отозван' : 'активен' }}
                        </p>
                        @unless ($token->revoked)
                            <form class="mt-2" method="POST" action="{{ route('profile.tokens.destroy', $token->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-700 underline" type="submit">Отозвать</button>
                            </form>
                        @endunless
                    </div>
                @empty
                    <p>Токенов пока нет.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
