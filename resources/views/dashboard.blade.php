<x-app-layout>
        <!-- 
        Colocar alguns charts,
        Mas quais?
        Gráfico de pizza
        Mostrar a quantidade de documento !!! BOAAAAAA
        
        
-->
        @empty ($tccs->first())
                <x-empty-data titulo="Nenhum Tcc Encontrado" :href="route('tcc.create')"
                        mensagem="Comece agora a criar seus Tcc's !!" botao="Crie seus Tcc's" />
        @else
                <div class="min-w-screen  rounded flex items-center justify-center p-6 ">
                        <x-data-card-sb title="Defesa mais próxima">
                                {!!$tccs->first()->nome_projeto!!}
                                <p class="text-sm text-gray-400">
                                        Dia da defesa: <span
                                                class="text-green-400 font-bold">{!!$dashboard->formatarData($tccs->first()->dia_defesa)!!}</span>
                                </p>
                        </x-data-card-sb>
                </div>
                <div class="flex dark:bg-gray-800 bg-white text-dark p-5 rounded my-2 shadow-md transition-all duration-300">
                        <div class="w-50">
                                <div>
                                        <h2 class="dark:text-white text-indigo-500 text-xl font-bold mt-5">Quantidade de Tcc's
                                        </h2>
                                        <div class="container-fluid dark:border-white h-80 w-full">

                                                <canvas id="charto" class="dark:text-white text-black"><canvas>

                                        </div>
                                </div>
                        </div>
                </div>

        @endempty



</x-app-layout>