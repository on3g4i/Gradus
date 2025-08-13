@props(['documentos'])
<x-app-layout title="Documentos">

    <div class="p-5 grid gap-3">

        @forelse ($documentos as $tcc)
            <x-documentos.card-docs :tcc="$tcc" />
        @empty
            <p>Não Há Tcc's</p>
        @endforelse
        
    </div>
    {{ $documentos->links()}}


</x-app-layout>