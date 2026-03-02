
<x-layout>
<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
 <x-button class="bg-blue-600" href="{{ route('book.create') }}">Agregar Libro</x-button>
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    Titulo
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Autor
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    N Paginas
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Precio
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Stock
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Editar
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Eliminar
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr class="bg-neutral-primary border-b border-default">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{$book->title}}
                </th>
                <td class="px-6 py-4">
                    {{$book->author}}
                </td>
                <td class="px-6 py-4">
                    {{$book->pages}}
                </td>
                <td class="px-6 py-4">
                    {{$book->price}}
                </td>
                <td class="px-6 py-4">
                    {{$book->stock}}
                </td>
                <td class="px-6 py-4">
                   <x-button class="bg-yellow-600" href="{{ route('book.edit', $book) }}">Editar</x-button>
                </td>
                <td class="px-6 py-4">
                    <form method="POST" action="{{route("book.destroy", $book->id)}}">
                        @csrf
                        @method("DELETE")
                        <x-button class="bg-red-700">Eliminar</x-button>
                    </form>
                </td>
            </tr>
            @endforeach
 

        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        {{ $books->links() }}
    </div>
    
    
</div></x-layout>
