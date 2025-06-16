<x-app-layout title="Tccs" class="py-3">
    <a href="{{ route('tcc.create')}}"
        class="bg-white hover:bg-gray-100 text-gray-800 font-semibold py-2 px-4 border border-gray-400 rounded shadow ">
        Criar Tcc</a>
    <div class="py-5">
        @foreach ($tccs as $item)
            <x-card_sb />
        @endforeach
    </div>
</x-app-layout>