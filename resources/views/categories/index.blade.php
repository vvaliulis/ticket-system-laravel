<a href="{{ route('tickets.index') }}">
    <button type="button"
            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md mb-4">
        Grįžti į biletus
    </button>
</a>

<h1>Kategorijų valdymas</h1>

{{-- Pridėti kategoriją --}}
<form action="{{ route('categories.store') }}" method="POST" class="mb-4">
    @csrf
    <input type="text" name="name" placeholder="Nauja kategorija" class="border p-2">
    <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded">Pridėti</button>
</form>

{{-- Esamos kategorijos --}}
<table class="w-full border">
    <tr class="bg-gray-200">
        <th class="p-2 border">Kategorija</th>
        <th class="p-2 border">Veiksmai</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td class="p-2 border">{{ $category->name }}</td>
        <td class="p-2 border">
            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 bg-red-500 text-white rounded">Ištrinti</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
