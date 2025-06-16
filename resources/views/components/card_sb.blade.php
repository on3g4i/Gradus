@props(['aluno' => 'default', 'nome' => 'tcc_default'])
<div class="flex flex-column">
    <div class="self-end">
        <a class="bg-green-400 rounded-md font-semibold text-xs text-white dark:text-gray-800 py-3 px-5"
            href="{{route('tcc.edit')}}">
            <i class="fa fa-pencil " aria-hidden="true"></i>
            Edit
        </a>
    </div>
    <div class="card border-2 border-left-primary border-bottom-primary shadow h-100 py-2">

        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        {{$nome}}
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{$aluno}}</div>
                </div>
                <div class="col-auto">

                </div>
            </div>
        </div>

    </div>
</div>