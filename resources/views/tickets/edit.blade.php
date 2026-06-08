<h1>Redaguoti ticket</h1>

<form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Pavadinimas:</label>
    <input type="text" name="title" value="{{ $ticket->title }}">

    <label>Aprašymas:</label>
    <textarea name="description">{{ $ticket->description }}</textarea>

    <label>Kategorija:</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @if($ticket->category_id == $category->id) selected @endif>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Atnaujinti</button>
</form>
