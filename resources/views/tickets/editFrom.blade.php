@extends ("layouts.app")
@section("content")

<body>
    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="bg-zinc-500 p-4">
        @csrf
        @method('PUT')

        <label>Taak Naam</label>
        <input name="naam" type="text" value="{{ $task->naam }}" required>

        <label>Beschrijving</label>
        <input name="content" type="text" value="{{ $task->content }}">

        <label>Deadline</label>
        <input name="deadline" type="date" value="{{ $task->deadline }}">

        <label>Prioriteit</label>
        <select name="prioriteit" required>
            <option value="0" {{ $task->prioriteit == 0 ? 'selected' : '' }}>low</option>
            <option value="1" {{ $task->prioriteit == 1 ? 'selected' : '' }}>medium</option>
            <option value="2" {{ $task->prioriteit == 2 ? 'selected' : '' }}>high</option>
        </select>

        <button type="submit">Taak opslaan</button>
    </form>
</body>
@endsection
