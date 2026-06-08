<div class="flex justify-between items-center mb-6">

    <form action="{{ route('dashboard') }}" method="GET">
        <button type="submit"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md">
                Grįžti į dashboard
        </button>
    </form>
    <a href="{{ route('tickets.index') }}">
        <button type="button"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md mb-4">
            Grįžti į biletus
        </button>
    </a>

</div>

<h1>Sukurti naują ticket</h1>

@if ($errors->any())
    <div class="bg-red-200 text-red-800 p-3 rounded mb-4">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <label>Pavadinimas:</label>
    <input type="text" name="title" class="border p-2 w-full" required>

    <label>Komentaras:</label>
    <textarea name="comment" class="border p-2 w-full" required></textarea>

    <label>Kategorija:</label>
    <select name="category_id" class="border p-2 w-full" required>
    @foreach($categories as $category)
        <option value="{{ $category->id }}">{{ $category->name }}</option>
    @endforeach
    </select>

<button type="submit">Sukurti</button>
</form>
