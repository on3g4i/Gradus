<x-app-layout>
        <!-- 
        Colocar alguns charts,
        Mas quais?
        Gráfico de pizza
        Mostrar a quantidade de documento??
-->
        <h2 class="text-white text-xl mt-5">Tccs Próximos:</h2>
        <div class="min-w-screen bg-black-900 flex items-center justify-center p-6">
                @foreach ($tccs as $tcc)
                        <div class="max-w-sm w-full bg-gray-800 rounded-2xl shadow-lg border border-gray-700 p-6 mr-5">
                                <h2 class="text-xl font-semibold text-white mb-2">
                                        {{$tcc->nome_projeto}}
                                </h2>
                                <p class="text-sm text-gray-400">
                                        Dia da defesa: <span class="text-green-400 font-medium">{{$tcc->dia_defesa}}</span>
                                </p>
                        </div>
                @endforeach
        </div>
        <hr class="bg-gray-500">
        <h2 class="text-white text-xl mt-5">Quantidade de tccs por palavra chave</h2>
        <div class="container-fluid border-white h-80 w-full">
                        @if ($tccs)
                                <canvas id="charto"></canvas>
                        @else
                                <h2>Nenhum Tcc Adicionado ainda...</h2>
                        @endif
        </div>
</x-app-layout>