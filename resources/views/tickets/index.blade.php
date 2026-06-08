<div class="flex justify-between items-center mb-6">

    <form action="{{ route('dashboard') }}" method="GET">
        <button type="submit"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md">
            Grįžti į Dashboard
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md">
            Logout
        </button>
    </form>

</div>

@can('isAdmin')
<form action="{{ route('categories.index') }}" method="GET" class="mb-4">
    <button type="submit"
            class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md">
        Kategoriju redagavimas
    </button>
</form>
@endcan

<h1>Visi biletai</h1>

<a href="{{ route('tickets.create') }}">
    <button class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-md mb-4">
        Sukurti naują bileta
    </button>
</a>


<table border="1">
    <tr>
        <th>Pavadinimas</th>
        <th>Kategorija</th>
        <th>data</th>
        <th>statusas</th>
        <th>Savininkas</th>
        <th>Veiksmai</th>
    </tr>

    @foreach($tickets as $ticket)
<tr>
    <td>{{ $ticket->title }}</td>
    <td>{{ $ticket->category->name }}</td>
    <td>{{ $ticket->created_at->format('Y-m-d') }}</td>
    <td>
    @can('changeStatus', $ticket)
        <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <select name="status" onchange="this.form.submit()" class="border p-1 rounded">
                <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>New</option>
                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="done" {{ $ticket->status == 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </form>
    @else
        {{ $ticket->status }}
    @endcan
    </td>
    <td>{{ $ticket->user->name }}</td>
    <td>
        @can('update', $ticket)
            <a href="{{ route('tickets.edit', $ticket->id) }}">
                <button class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md">
                    Redaguoti
                </button>
            </a>

        @endcan

        @can('delete', $ticket)
            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Trinti</button>
            </form>
        @endcan
    </td>

</tr>

<tr>
    <td colspan="5" class="bg-gray-50 p-3">

        @if($ticket->comments->count() == 0)
            <p class="text-gray-500">Nėra komentarų.</p>
        @else
            <table class="mt-2 w-full border border-gray-300">
                <tr class="bg-gray-200">
                    <th class="p-2 border">Komentaras</th>
                </tr>
                 @php
                    $lastCommentId = $ticket->comments->last()->id ?? null;
                @endphp
                @foreach($ticket->comments as $comment)
                    <tr>
                        <td class="p-2 border">
    <strong>{{ strtoupper($comment->user->role) }}:</strong>
    {{ $comment->text }}

@if(
    $comment->id === $lastCommentId &&
    $ticket->status !== 'done' &&
    (
        auth()->id() === $ticket->user_id ||
        auth()->user()->role === 'support' ||
        auth()->user()->role === 'admin'
    )
)

    <div id="reply-{{ $comment->id }}" class="mt-2">
        <form action="{{ route('comments.reply', $ticket->id) }}" method="POST">
            @csrf
            <textarea name="text" rows="2" class="border p-2 w-full" placeholder="..."></textarea>
            <button type="submit" class="mt-1 px-3 py-1 bg-green-500 text-white rounded">
                Siųsti
            </button>
        </form>
    </div>
@endif

</td>

                    </tr>
                    <tr><td colspan="5" class="py-4"></td></tr>

                @endforeach
            </table>
        @endif
    </td>
</tr>

<tr><td colspan="5" class="py-4"></td></tr>

@endforeach
</table>