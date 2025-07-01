<x-app-layout title="Tcc's" class="py-3">
    @if (!Auth::user()->isAluno())
        <a href="{{ route('tcc.create')}}"
            class="bg-white hover:bg-gray-100 text-gray-800 font-semibold py-2 px-4 border border-gray-400 rounded shadow">
            Criar Tcc</a>
    @endif

    <div class="p-5 grid  gap-3 ">
        @forelse ($tccs as $item)

            <x-card_sb :tcc="$item" />
        @empty
            <p class="text-center text-lg text-gray-500 uppercase tracking-wider">
                <i class="fa-solid fa-ban mr-2"></i>
                Nenhum Tcc Encontrado
            </p>
        @endforelse
        <div>{{ $tccs->links() }}</div>
    </div>

</x-app-layout>