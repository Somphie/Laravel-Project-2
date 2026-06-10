@extends ("layouts.app")
@section("content")

    <body class="bg-zinc-800">
        <nav class="bg-zinc-600 w-full h-15 flex items-center relative px-4">

            <div class="absolute left-1/2 transform -translate-x-1/2 text-white font-bold">
                @if(request()->route('group'))
                   <h1 class="text-5xl">{{ request()->route('group')->name }}</h1>
                @else
                    <h1>Geen groep geselecteerd</h1>
                @endif
            </div>

            <div class="flex items-center">
                <a href="{{ route('groups.groups') }}"class="text-white underline hover:text-gray-300">Terug</a>
            </div>

            <div class="ml-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer; padding: 0;">Uitloggen
                    </button>
                </form>
            </div>

        </nav>

        <form method="GET" class="flex justify-center my-2  ">
            <select name="sort" onchange="this.form.submit()" class="bg-zinc-300 w-4/24 text-center">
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

            <input type="text" name="search" placeholder="Zoek taak..." value="{{ request('search') }}" class="bg-zinc-300 mx-2 w-4/24 text-center">

                
            @if(auth()->user()->isAdmin)
                <select name="user" onchange="this.form.submit()" class="bg-zinc-300 w-4/24 text-center">
                    <option value="">Gebruiker...</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            @endif
        </form>

        <div class="flex flex-row justify-evenly h-155">
            <div class="flex items-center bg-zinc-500 h-19/20 w-2/5 rounded-lg flex-col">
                <div class="flex items-center bg-zinc-500 h-19/20 rounded-t-lg flex-col">
                    <h1 class="flex justify-center font-bold text-5xl text-white">Taken</h1>
                    @if ($tasksNietAf && count($tasksNietAf) > 0)
                        <ul class="overflow-auto scrollbar-none">
                            @foreach ($tasksNietAf as $task)
                                <li class="bg-zinc-300 rounded-lg shadow-lg w-140 flex flex-row mb-4  ">

                                    <form class="flex gap-2 cursor-pointer select-none"
                                        action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="0">
                                        <input type="checkbox" name="status" value="1" onchange="this.form.submit()" {{ $task->status ? 'checked' : '' }}
                                            class=" mt-2 ml-2  w-10 h-6 rounded-full appearance-none bg-gray-300 dark:bg-gray-600 relative checked:bg-blue-500 transition-colors before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:shadow-md before:top-1 before:left-1 checked:before:translate-x-4 before:transition-transform" />
                                    </form>

                                    <div class="flex  justify-around w-22/20 ">
                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                            class="block no-underline hover:no-underline ">
                                            <strong class="text-2xl">{{ $task->naam }}</strong><br>
                                            @if($task->deadline && \Carbon\Carbon::parse($task->deadline)->isPast())
                                                <span class="text-red-500">Deadline: {{ $task->deadline }}</span><br>
                                            @else
                                                <span>Deadline: {{ $task->deadline ?? 'Geen deadline' }}</span><br>
                                            @endif
                                            Aangemaakt: {{ $task->created_at }}
                                        </a>
                                        <div class="flex items-end w-3/5 flex-col mr-1">
                                        @if($task->user_name)
                                            <br>
                                            <strong>Toegewezen aan:</strong>
                                            {{ $task->user_name }}
                                        @endif
                                    
                                        @switch($task->prioriteit)
                                            @case(0)
                                                <div class="w-15 h-15 bg-green-500 my-3 rounded-lg shadow-lg mr-3"></div>
                                                @break
                                            @case(1)
                                                <div class="w-15 h-15 bg-amber-300 my-3 rounded-lg shadow-lg mr-3"></div>
                                                @break
                                            @case(2)
                                                <div class="w-15 h-15 bg-red-700 my-3 rounded-lg shadow-lg mr-3"></div>
                                                @break
                                            @default
                                                <div class="w-15 h-15 bg-blue-900 my-3 rounded-lg shadow-lg mr-3"></div>
                                        @endswitch
                                        </div>
                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    @else
                        <p>Geen onvoltooide taken.</p>
                    @endif
                </div>
                <a class=" bg-blue-900 w-full rounded-b-lg text-white flex justify-center"
                    href="{{ route('tickets.form', $group->id) }}">
                    <span class="">Nieuwe Taak</span>
                </a>
            </div>

            <div class="flex items-center bg-zinc-500 h-19/20 w-2/5 rounded-lg flex-col">
                <h1 class="flex justify-center font-bold text-5xl text-white">Afgeronde Taken</h1>
                @if ($tasksAf && count($tasksAf) > 0)
                    <ul class="overflow-auto scrollbar-none">
                        @foreach ($tasksAf as $task)
                            <li class="bg-zinc-300 rounded-lg shadow-lg w-140 flex flex-row mb-4">

                                <form class="flex gap-2 cursor-pointer select-none"
                                    action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="0">
                                    <input type="checkbox" checked name="status" value="1" onchange="this.form.submit()" {{ $task->status ? 'checked' : '' }}
                                        class=" mt-2 ml-2  w-10 h-6 rounded-full appearance-none bg-gray-300 dark:bg-gray-600 relative checked:bg-blue-500 transition-colors before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:shadow-md before:top-1 before:left-1 checked:before:translate-x-4 before:transition-transform" />
                                </form>

                                <div class="flex  justify-around w-22/20">
                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                        class="block no-underline hover:no-underline ">
                                        <strong class="text-2xl">{{ $task->naam }}</strong><br>
                                        @if($task->deadline && \Carbon\Carbon::parse($task->deadline)->isPast())
                                            <span class="text-red-500">Deadline: {{ $task->deadline }}</span><br>
                                        @else
                                            <span>Deadline: {{ $task->deadline ?? 'Geen deadline' }}</span><br>
                                        @endif
                                        Aangemaakt: {{ $task->created_at }}
                                    </a>
                                    <div class="flex items-end w-3/5 flex-col mr-1">
                                    @if($task->user_name)
                                        <br>
                                        <strong>Toegewezen aan:</strong>
                                        {{ $task->user_name }}
                                    @endif
                                    <div class="w-15 h-15 bg-blue-900 my-3 rounded-lg shadow-lg mr-3"></div>
                                    </div>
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