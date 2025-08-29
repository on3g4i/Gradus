@props(['action'])

<form action="{{$action}}" method="GET" class="d-flex justify-end gap-2">
    <button type="submit" class="p-2 flex items-center rounded text-white">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>
    <label for="search">
        <input class="p-2 bg-transparent rounded border-0" type="text" name="search" placeholder="Pesquisar"></input>
    </label>
</form>