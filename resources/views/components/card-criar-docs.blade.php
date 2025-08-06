@props(['tcc'])

<a href="{{route('tipos', ['tcc' => $tcc])}}">
    <div class="h-40 w-40 flex flex-col items-center justify-center size-16 rounded  dark:bg-gray-900 flex flex-col">
        <i class="fa-solid fa-circle-plus"></i>
        <p>Criar</p>
    </div>

</a>