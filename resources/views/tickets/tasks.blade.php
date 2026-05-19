@extends ("layouts.app")
@section("content")

    <body class="bg-zinc-800">
        <nav class="bg-zinc-600 w-full h-15 text-white text-5xl flex items-center justify-center relative">
            Taken

            <form action="{{ route('logout') }}" method="POST" class="absolute right-5">
                @csrf
                <button type="submit"
                    class="bg-none border-none text-blue-400 underline cursor-pointer p-0 text-base">
                    Uitloggen
                </button>
            </form>
        </nav>

        @if(auth()->user()->isAdmin)
            <form method="GET">
                <select name="sort" onchange="this.form.submit()">
                    <option value="">Sort by</option>
                    <option value="date_Asc" {{ request('sort') == 'date_Asc' ? 'selected' : '' }}>Date ASCENDING</option>
                    <option value="date_Desc" {{ request('sort') == 'date_Desc' ? 'selected' : '' }}>Date DESCENDING</option>
                    <option value="prioriteit_Asc" {{ request('sort') == 'prioriteit_Asc' ? 'selected' : '' }}>Prioriteit
                        ASCENDING</option>
                    <option value="prioriteit_Desc" {{ request('sort') == 'prioriteit_Desc' ? 'selected' : '' }}>Prioriteit
                        DESCENDING</option>
                    <option value="deadline_Asc" {{ request('sort') == 'deadline_Asc' ? 'selected' : '' }}>Deadline ASCENDING
                    </option>
                    <option value="deadline_Desc" {{ request('sort') == 'deadline_Desc' ? 'selected' : '' }}>Deadline DESCENDING
                    </option>
                </select>

                <input type="text" name="search" placeholder="Zoek taak..." value="{{ request('search') }}">
                
                <select name="user" onchange="this.form.submit()">
                    <option value="">Gebruiker...</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
        
        <div class=" flex flex-row justify-evenly h-155 "> <!-- maak deze zodat beide lijsten naast elkaar staan -->
            <div class="flex flex-col ">
                <div class="flex items-center bg-zinc-500 h-19/20 w-22/20 rounded-t-lg flex-col">
                    <h1 class="flex justify-center font-bold text-5xl text-white">Taken</h1>
                    @if ($tasksNietAf && count($tasksNietAf) > 0)
                        <ul>
                            @foreach ($tasksNietAf as $task)
                                <li class="bg-zinc-300 rounded-lg shadow-lg w-140 flex flex-row  ">

                                    <div class="flex  gap-2 cursor-pointer select-none">
                                        <input type="checkbox"
                                            class=" mt-2 ml-2  w-10 h-6 rounded-full appearance-none bg-gray-300 dark:bg-gray-600 relative checked:bg-blue-500 transition-colors before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:shadow-md before:top-1 before:left-1 checked:before:translate-x-4 before:transition-transform" />
                                    </div>

                                    <div class="flex  justify-around w-22/20">
                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                            class="block no-underline hover:no-underline hover:text-green-500">
                                            <strong class="text-2xl">{{ $task->naam }}</strong><br>

                                            Prioriteit: {{ $task->prioriteit }}<br>
                                            Deadline: {{ $task->deadline ?? 'Geen deadline' }}<br>
                                            Aangemaakt: {{ $task->created_at }}

                                        </a>
                                        <div class="w-15 h-15 bg-amber-300 mt-6 rounded-lg shadow-lg ml-2  "></div>
                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    @else
                        <p>Geen onvoltooide taken.</p>
                    @endif
                </div>
                <a class=" bg-blue-900 w-11/10 rounded-b-lg text-white flex justify-center">
                    <span class="">Nieuwe Taak</span>
                </a>
            </div>

            <div <div class="flex items-center bg-zinc-500 h-19/20 w-2/5 rounded-lg flex-col">
                <h1 class="flex justify-center font-bold text-5xl text-white">Afgeronde Taken</h1>
                @if ($tasksAf && count($tasksAf) > 0)
                    <ul>
                        @foreach ($tasksAf as $task)
                            <li class="bg-zinc-300 rounded-lg shadow-lg w-140 flex flex-row">

                                <div class="flex  gap-2 cursor-pointer select-none">
                                    <input type="checkbox"
                                        class=" mt-2 ml-2  w-10 h-6 rounded-full appearance-none bg-gray-300 dark:bg-gray-600 relative checked:bg-blue-500 transition-colors before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:shadow-md before:top-1 before:left-1 checked:before:translate-x-4 before:transition-transform" />
                                </div>

                                <div class="flex  justify-around w-22/20">
                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                        class="block no-underline hover:no-underline hover:text-green-500">
                                        <strong class="text-2xl">{{ $task->naam }}</strong><br>
                                        Prioriteit: {{ $task->prioriteit }}<br>
                                            Deadline: {{ $task->deadline ?? 'Geen deadline' }}<br>
                                            Aangemaakt: {{ $task->created_at }}
                                    </a>
                                    @if(auth()->user()->isAdmin)
                                        <br>
                                        <p><strong>Toegewezen aan:</strong> {{ $task->user->name }}</p>
                                    @endif
                                    <div class="w-15 h-15 bg-blue-900 mt-6 rounded-lg shadow-lg ml-2  "></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>Geen voltooide taken.</p>
                @endif
            </div>
        </div>

    </body>
@endsection