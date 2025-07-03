<x-app-layout title="Tcc's" class="py-3">


    <div class="p-5 grid  gap-3 ">
        @if (!Auth::user()->isAluno())

        @endif
        @forelse ($tccs as $item)

            <x-card_sb :tcc="$item" />
        @empty
            <p class="text-center text-lg text-gray-500 uppercase tracking-wider relative top-10 ">
                 Nenhum Tcc Encontrado
            </p>
        @endforelse
        <div>{{ $tccs->links() }}</div>
    </div>

</x-app-layout>