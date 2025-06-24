<x-app-layout title="Criar Novo Tcc">
    <x-authentication-card>


        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('tcc.store') }}">
            @csrf

            <div>
                <x-label for="nome" value="{{ __('Nome do projeto') }}" />
                <x-input id="nome" class="block mt-1 w-full" type="text" name="nome" :value="old('nome')" required
                    autofocus autocomplete="nome" />
            </div>

            <div class="mt-4">
                <x-label for="descricao" value="{{ __('Descricao') }}" />
                <textarea id="descricao"
                    class="block mt-1 w-full recize-y p-3 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                    type="descricao" name="descricao" :value="old('descricao')" required autofocus
                    autocomplete="descricao"> </textarea>
            </div>





            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div class="mt-4">
                            <x-label for="terms">
                                <div class="flex items-center">
                                    <x-checkbox name="terms" id="terms" required />

                                    <div class="ms-2">
                                        {!! __('I agree to the :terms_of_service and :privacy_policy', [
                    'terms_of_service' => '<a target="_blank" href="' . route('terms.show') . '" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">' . __('Terms of Service') . '</a>',
                    'privacy_policy' => '<a target="_blank" href="' . route('policy.show') . '" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">' . __('Privacy Policy') . '</a>',
                ]) !!}
                                    </div>
                                </div>
                            </x-label>
                        </div>
            @endif

            <div class="flex items-center justify-center mt-4 ">

                <x-button class="ms-4">
                    {{ __('Criar') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-app-layout>