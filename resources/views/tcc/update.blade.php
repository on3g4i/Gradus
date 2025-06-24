@props(['tcc', 'nome'])
<x-app-layout>
    <x-slot name="title">
        Tcc do(a) aluno(a) {{ $nome }}
    </x-slot>
    <x-form-section submit="tcc.update" class="mt-5 border-t p-8 md:p-7">
        <x-slot name="title">
            {{ __('Editar Tcc') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Edite as informações do seu tcc') }}
        </x-slot>

        <x-slot name="form">
            <!-- Profile Photo -->


            <!-- Name -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="" value="{{ __('Name') }}" />
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model="state.name" required
                    autocomplete="name" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <!-- Email -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" type="email" class="mt-1 block w-full" wire:model="state.email" required
                    autocomplete="username" />
                <x-input-error for="email" class="mt-2" />


            </div>
        </x-slot>

        <x-slot name="actions">

            <x-button wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-form-section>

</x-app-layout>