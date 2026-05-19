@extends ("layouts.app")
@section("content")

    <body>
        <h1 class="flex justify-center font-bold">Tasks</h1>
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
        <!-- de logout knop zet deze in de header wanneer je die hebt -->
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit"
                style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer; padding: 0;">
                Uitloggen
            </button>
        </form>
        <div> <!-- maak deze zodat beide lijsten naast elkaar staan -->
            <div class="flex justify-center">
                @if ($tasksNietAf && count($tasksNietAf) > 0)
                    <ul>
                        @foreach ($tasksNietAf as $task)
                            <li>
                                <a href="{{ route('tasks.edit', $task->id) }}"
                                    class="block no-underline hover:no-underline hover:text-green-500">
                                    <strong>{{ $task->naam }}</strong><br>
                                    Description: {{ $task->content }}<br>
                                    Status: {{ $task->status }}<br>
                                    Prioriteit: {{ $task->prioriteit }}<br>
                                    Deadline: {{ $task->deadline ?? 'Geen deadline' }}<br>
                                    Aangemaakt: {{ $task->created_at }}
                                    @if(auth()->user()->isAdmin)
                                        <br>
                                        <p><strong>Toegewezen aan:</strong> {{ $task->user->name }}</p>
                                    @endif
                                </a>
                            </li>
                        @endforeach

                    </ul>
                @else
                    <p>Geen onvoltooide taken.</p>
                @endif
            </div>
            <div class="flex justify-center">
                @if ($tasksAf && count($tasksAf) > 0)
                    <ul>
                        @foreach ($tasksAf as $task)
                            <li>
                                <a href="{{ route('tasks.edit', $task->id) }}"
                                    class="block no-underline hover:no-underline hover:text-green-500">
                                    <strong>{{ $task->naam }}</strong><br>
                                    Description: {{ $task->content }}<br>
                                    Status: {{ $task->status }}<br>
                                    Prioriteit: {{ $task->prioriteit }}<br>
                                    Deadline: {{ $task->deadline ?? 'Geen deadline' }}<br>
                                    Aangemaakt: {{ $task->created_at }}
                                    @if(auth()->user()->isAdmin)
                                        <br>
                                        <p><strong>Toegewezen aan:</strong> {{ $task->user->name }}</p>
                                    @endif
                                </a>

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