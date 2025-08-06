@props(['titulo', 'assinatura', 'rota'])

<x-app-layout class="text-white" title="Termo de Aceite">

    <x-form :action="$rota" id="formDocumento">
        <x-label for="nome">
            Nome do documento
        </x-label>
        <x-input type="text" name="nome" id="nome" value="{{old('nome')}}" />
        <div class="mt-5" id='documento'>
            <x-documentos.cabecalho />
            <div class="px-2  flex flex-col items-center m-9">
                @isset($titulo)
                    <h3 class="uppercase text-center font-black h5">{{$titulo}}</h3>
                @endisset
                <p class="w-89 mt-5">
                    {{$slot}}
                </p>
                @isset($assinatura)
                    {{$assinatura}}
                @endisset
            </div>
        </div>
        <x-slot:button>
            <x-button id="criarDocumento" class="w-30 self-center">
                Criar Documento
            </x-button>
        </x-slot:button>
    </x-form>

</x-app-layout>