@props(['titulo', 'assinatura', 'rota'])

<x-app-layout class="text-white" title="Termo de Aceite">

    <div class="mt-5" id='document'>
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

</x-app-layout>