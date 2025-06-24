<x-app-layout title="Tcc's" class="py-3">
    @if (Auth::user()->tipo_usuario == 'aluno')
        <a href="{{ route('tcc.create')}}"
            class="bg-white hover:bg-gray-100 text-gray-800 font-semibold py-2 px-4 border border-gray-400 rounded shadow ">
            Criar Tcc</a>
    @endif

    <div class="py-5 flex flex-col ">
        @forelse ($tccs as $item)
            <x-card_sb :tcc="$item"/>

        @empty
            <p class="self-center text-lg text-gray-500 uppercase tracking-wider">
                <i class="fa-solid fa-ban mr-2"></i>
                Nenhum Tcc Encontrado
            </p>
        @endforelse
    </div>
</x-app-layout>