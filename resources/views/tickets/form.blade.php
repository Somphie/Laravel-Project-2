@extends ("layouts.app")
@section("content")



    <body class="bg-zinc-800 text-center">
        <nav class="bg-zinc-600 w-full h-20 text-white text-5xl ">create</nav>
        <div class="w-full h-158 place-content-center">
            <form action="{{ route('tickets.store', $group->id) }}" method="POST"
                class="bg-zinc-500 flex flex-row justify-evenly w-8/9 mx-auto h-7/8 rounded-lg text-xl">
                @csrf
                 <input type="hidden" name="group_id" value="{{ request()->route('group')->id }}">
                <div id="leftForm" class="flex flex-col">
                    <label class="text-2xl text-white">Taak Naam</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="naam" type="text " required>

                    <label class="text-2xl text-white">Beschrijving</label>
                    <input class="bg-zinc-400 w-140 h-90 rounded-lg text-white shadow-lg " name="content" type="text">
                </div>
                <div class="flex flex-col">
                    <label class="text-2xl text-white">Deadline</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="deadline" type="Date">

                    <label class="text-2xl text-white">Priotiteit</label>
                    <select class="bg-zinc-400 w-140 h-25 rounded-lg mb-40 text-white shadow-lg" name="prioriteit" required>
                        <option value="0">low</option>
                        <option value="1">medium</option>
                        <option value="2">high</option>
                    </select>

                    @if(auth()->user()->isAdmin)
                        <label class="text-2xl text-white">Gebruiker</label>
                        <select class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="user">
                            <option value="">Gebruiker...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    <button class="bg-blue-900 w-140 h-25 rounded-lg text-white shadow-lg text-2xl" type="submit">Taak
                        oplsaan
                    </button>
                </div>
            </form>
        </div>
    </body>
@endsection