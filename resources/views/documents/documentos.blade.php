@props(['documentos'])
<x-app-layout title="Documentos">

    <div class="p-5 grid gap-3">

        @forelse ($documentos as $tcc)
            <x-documentos.card-docs :tcc="$tcc" />
        @empty
            <x-empty-data titulo="Nenhum Tcc Encontrado" :href="route('tcc.create')"
                mensagem="Comece agora a criar seus Tcc's !!" botao="Crie seu primeiro Tcc" />
        @endforelse

    </div>
    {!! $documentos->links()!!}


</x-app-layout>