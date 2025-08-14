<x-app-layout title="Tcc's">


    <div class="p-5 grid  gap-3 ">
        @if (!Auth::user()->isAluno())

        @endif
        @forelse ($tccs as $item)

            <x-card-sb :tcc="$item" />
        @empty
            <x-empty-data titulo="Nenhum Tcc Encontrado" :href="route('tcc.create')"
                mensagem="Comece agora a criar seus Tcc's !!" botao="Crie seu primeiro Tcc" />
        @endforelse
        <div>{{ $tccs->links() }}</div>
    </div>

</x-app-layout>