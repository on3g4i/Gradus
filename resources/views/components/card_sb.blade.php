@php
    $user = Auth::user();
@endphp
@props(['tcc'])

<div class="flex justify-end gap-3">
    <div class="self-end">
        <a class="bg-green-400 rounded-t-md font-semibold text-xs text-white p-3 block size-fit"
            href="{{route('tcc.edit', ['tcc' => $tcc])}}">
            <i class="fa fa-pencil " aria-hidden="true"></i>
            Edit
        </a>
    </div>
    <div class="self-end">
        <a class="bg-blue-400 rounded-t-md font-semibold text-xs text-black p-3  block size-fit"
            href="{{route('tcc.show', ['tcc' => $tcc])}}">
            <i class="fa fa-eye " aria-hidden="true"></i>
            Vizualizar
        </a>
    </div>
</div>
<div class="card rounded-tr-none border-l-4 border-b-4 border-t-0 border-r-0 border-indigo-500 shadow h-100 py-2">

    <div class="card-body">
        <div class="row no-gutters align-items-center">
            <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary uppercase mb-1 ">
                    {{$user->name}}
                </div>
                @if($user->tipo_usuario == 'aluno')
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{$tcc->orientador()->getUser()->name}}</div>
                @else
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{$tcc->aluno()->getUser()->name}}</div>

                @endif
            </div>
            <div class="col-auto">

            </div>
        </div>
    </div>

</div>
</div>