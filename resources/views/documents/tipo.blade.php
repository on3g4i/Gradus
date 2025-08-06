@props(['tcc'])
@php
    $defaultValues = ['termo', 'defesa', 'banca'];
    $title = ['Termo de Aceite', 'Solicitação da defesa', 'Composição da Banca'];
    $id = 0;
@endphp
<x-app-layout title="Adicionar Documento" class="text-white flex flex-col gap-5">
    <div class="flex flex-col justify-center gap-2 mt-10 ">
        @foreach ($defaultValues as $values)
            @php

            @endphp
            <a href="{{route($values, ['tcc' => $tcc, 'usuario' => Auth::user()])}}">
                <div
                    class="p-5 bg-gray-700 transition delay-150 duration-400  hover:border-4 hover:border-purple-700 rounded flex gap-5 items-center">

                    <div style="color: #6875F5"><i class="fa-solid fa-folder-open color-purple"></i></div>
                    <div>
                        <h2 class="h5">{{$title[$id]}}</h2>
                        <p>
                            Documento referente à(o) {{$title[$id]}}
                        </p>
                    </div>
                </div>
            </a>
            @php
                $id = $id + 1;
            @endphp
        @endforeach
    </div>

</x-app-layout>