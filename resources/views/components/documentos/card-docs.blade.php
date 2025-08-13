@props(['tcc'])

<div class="rounded rounded-tr-none dark:bg-gray-800 text-white p-3 flex flex-col">
    <h1 class="h5">Nome do projeto: {{$tcc->nome_projeto}}</h1>
    <h2 class="h6">Aluno: {{$tcc->aluno->name}}</h2>
    <div class="p-3 flex gap-2 items-center justify-center">
        <div class="flex gap-2">
            @php
                $flag = false;
            @endphp
            @forelse ($tcc->documentos as $documento)
                @php
                    $flag = true
                @endphp
                <x-card-corpo-base>
                    <div class="text-center">
                        <i class="fa-solid fa-file-pdf fa-xl" style="color: red"></i>
                        <p>{{$documento->tipo}}</p>
                    </div>
                    <div class="flex justify-around">
                        <a href="{!!route('baixar', ['documento' => $documento])!!}"><i
                                class="fa-solid fa-download"></i></a>
                        <form action="{!!route('documentos.delete', ['documento' => $documento])!!}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button type="submitp"><i class="fa-solid fa-trash"></i></a></button>
                        </form>
                    </div>
                </x-card-corpo-base>
            @empty
                <div class="m-auto flex flex-col   items-center  p-6 text-center text-white">
                    <!-- Ícone de pasta vazia -->
                    <i class="far fa-folder fa-xl text-indigo-500 mb-6"></i>

                    <!-- Mensagem principal -->
                    <h2 class="text-xl font-medium mb-2">Nenhum arquivo encontrado</h2>
                    <p class="text-white-200 mb-6">Comece a organizar seu tcc agora mesmo!</p>

                    <!-- Botão de ação -->
                    <a href="{!!route('tipos', ['tcc' => $tcc])!!}">
                        <x-button class="gap-2">
                            <i class="fa-solid fa-circle-plus"></i>
                            Criar primeiro projeto
                        </x-button>
                    </a>
                </div>
            @endforelse
        </div>
        <div>
            @if ($flag)
                <x-documentos.card-criar-docs :tcc="$tcc" :route="route('tipos', ['tcc' => $tcc])">
                    <i class="fa-solid fa-circle-plus"></i>
                    <p>Criar</p>
                </x-documentos.card-criar-docs>
                <x-documentos.card-criar-docs :tcc="$tcc" :route="route('salvar', ['tcc' => $tcc])">
                    <i class="fa-solid fa-file-arrow-up"></i>
                    <p>Salvar</p>
                </x-documentos.card-criar-docs>
            @endif

        </div>
    </div>
</div>