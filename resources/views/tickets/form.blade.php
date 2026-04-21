@extends ("layouts.app")
@section("content")
    <body class="bg-zinc-800">

        <form action="{{ route('tickets.store') }}" method="POST" class="bg-zinc-500 flex flex-row p-4">
            @csrf

            <div id="leftForm" class="flex flex-col">
                <label>Taak Naam</label>
                <input class="bg-zinc-400" name="naam" type="text" required>

                <label>Beschrijving</label>
                <input class="bg-zinc-400" name="content" type="text">
            </div>

            <div class="flex flex-col">
                <label>Deadline</label>
                <input class="bg-zinc-400" name="deadline" type="date">

                <label>Prioriteit</label>
                <select class="bg-zinc-400" name="prioriteit" required>
                    <option value="0">low</option>
                    <option value="1">medium</option>
                    <option value="2">high</option>
                </select>

                <button type="submit">Taak opslaan</button>
            </div>

        </form>

    </body>
@endsection