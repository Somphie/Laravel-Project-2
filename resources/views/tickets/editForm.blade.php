@extends ("layouts.app")
@section("content")



    <body class="bg-zinc-800 text-center">
        <nav class="bg-zinc-600 w-full h-20 text-white text-5xl">Edit</nav>
        <div class="w-full h-158 place-content-center">
            <form action="{{ route('tasks.update', $task->id) }}" method="POST"
                class="bg-zinc-500 flex flex-row justify-evenly w-8/9 mx-auto h-7/8 rounded-lg text-xl">
                @csrf
                @method('PUT')

                <div id="leftForm" class="flex flex-col">
                    <label class="text-2xl text-white">Taak Naam</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="naam" type="text"
                        value="{{ $task->naam }}" required>

                    <label class="text-2xl text-white">Beschrijving</label>
                    <input class="bg-zinc-400 w-140 h-90 rounded-lg text-white shadow-lg" name="content" type="text"
                        value="{{ $task->content }}">
                </div>

                <div class="flex flex-col">
                    <label class="text-2xl text-white">Deadline</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="deadline" type="date"
                        value="{{ $task->deadline }}">

                    <label class="text-2xl text-white">Prioriteit</label>
                    <select class="bg-zinc-400 w-140 h-25 rounded-lg mb-20 text-white shadow-lg" name="prioriteit" required>
                        <option value="0" {{ $task->prioriteit == 0 ? 'selected' : '' }}>low</option>
                        <option value="1" {{ $task->prioriteit == 1 ? 'selected' : '' }}>medium</option>
                        <option value="2" {{ $task->prioriteit == 2 ? 'selected' : '' }}>high</option>
                    </select>

                    <button class="bg-blue-900 w-140 h-25 rounded-lg text-white shadow-lg text-2xl mb-5" type="submit">
                        Taak opslaan
                    </button>
                </div>
            </form>

            <form action="{{ route('tasks.delete', $task->id) }}" method="POST"
                onsubmit="return confirm('Weet je zeker dat je deze taak wilt verwijderen?');"
                class="bg-zinc-500 flex flex-row justify-evenly w-8/9 mx-auto rounded-lg text-xl -mt-20 pointer-events-auto">
                @csrf
                @method('DELETE')
                <div class="flex justify-end w-8/9 mr-3">
                    <button class="bg-red-950 w-140 h-15 rounded-lg text-white shadow-lg text-2xl">
                        Verwijderen
                    </button>
                </div>
            </form>

        </div>

    </body>
@endsection