@php

@endphp
@props(['tcc'])

<div class="flex flex-col">
    <div class=" justify-end gap-3 hidden sm:flex">

        @if (!Auth::user()->isAluno())
            <div class="self-end">
                <form action="{{route('tcc.destroy', ['tcc' => $tcc])}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="bg-purple rounded-t-md font-semibold text-xs text-white p-3 block size-fit"
                        type="submit">
                        <i class="fa-solid fa-eraser"></i>
                        Deletar
                    </button>
                </form>
            </div>
            <div class="self-end">

                <a class="bg-purple rounded-t-md font-semibold text-xs text-white p-3 block size-fit"
                    href="{{route('tcc.edit', ['tcc' => $tcc])}}">
                    <i class="fa fa-pencil " aria-hidden="true"></i>
                    Editar
                </a>
            </div>

        @endif
        <div class="self-end">
            <a class="bg-purple rounded-t-md font-semibold text-xs text-white p-3  block size-fit"
                href="{{route('tcc.show', ['tcc' => $tcc])}}">
                <i class="fa fa-eye " aria-hidden="true"></i>
                Vizualizar
            </a>
        </div>
    </div>
    <div class="rounded rounded-tr-none dark:bg-gray-800 text-white py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2 flex flex-col gap-3">
                    <div>
                        <div class="text-xs font-weight-bold  uppercase mb-1 ">
                            Aluno :{{$tcc->aluno->name}}
                        </div>
                        <div class="text-xs font-weight-bold  uppercase mb-1 ">
                            Orientador :{{$tcc->orientador->name}}
                        </div>
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-300">Nome do projeto: {{$tcc->nome_projeto}}</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-300">{{$tcc->descricao}}</div>
                </div>
            </div>
        </div>
        <div class="gap-1  flex sm:hidden justify-end">

            @if (!Auth::user()->isAluno())
                <form action="{{route('tcc.destroy', ['tcc' => $tcc])}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="font-semibold text-xs text-red-500 p-3 block size-fit" type="submit">
                        <i class="fa-solid fa-eraser"></i>
                        Deletar
                    </button>
                </form>
                <div class="self-end">

                    <a class=" text-xs text-green-500 p-3 block size-fit" href="{{route('tcc.edit', ['tcc' => $tcc])}}">
                        <i class="fa fa-pencil " aria-hidden="true"></i>
                        Editar
                    </a>
                </div>

            @endif
            <div class="self-end">
                <a class="text-xs text-blue-500 p-3  block size-fit" href="{{route('tcc.show', ['tcc' => $tcc])}}">
                    <i class="fa fa-eye " aria-hidden="true"></i>
                    Vizualizar
                </a>
            </div>
        </div>
    </div>

</div>