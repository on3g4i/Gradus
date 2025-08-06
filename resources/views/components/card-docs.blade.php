@props(['tcc'])

<div class="rounded rounded-tr-none dark:bg-gray-800 text-white p-3 flex flex-col">
    <h1 class="h5">Nome do projeto: {{$tcc->nome_projeto}}</h1>
    <h2 class="h6">Aluno: {{$tcc->aluno->name}}</h2>
    <div class="p-3 flex flex-wrap gap-2 items-center justify-center">
        @foreach ($tcc->documentos as $documento)
            <x-card-corpo-base>
                <a href="">
                    <div class="text-center">
                        <i class="fa-solid fa-file-pdf fa-xl" style="color: red"></i>
                        <p>{{$documento->nome_arquivo}}</p>
                    </div>
                </a>
                <div class="flex justify-around">
                    <a href=""><i class="fa-solid fa-download"></i></a>
                    <form action="{{route('documentos.delete', ['documento' => $documento])}}" method="POST">
                        @method('DELETE')
                        @csrf
                        <button type="submitp"><i class="fa-solid fa-trash"></i></a></button>
                    </form>
                </div>
            </x-card-corpo-base>
        @endforeach
        <x-card-criar-docs :tcc="$tcc"></x-card-criar-docs>
    </div>
</div>