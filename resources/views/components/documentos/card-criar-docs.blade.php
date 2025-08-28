@props(['tcc', 'route'])

<a href="{!! $route !!}">
    <div class="flex flex-col items-center justify-center rounded m-4 p-4 dark:bg-gray-900 flex flex-col">
        {{$slot}}
    </div>

</a>