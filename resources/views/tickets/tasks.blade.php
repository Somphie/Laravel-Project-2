@extends ("layouts.app")
@section("content")

    <body>
        <h1 class="flex justify-center font-bold">Tasks</h1>
        <div class="flex justify-center">
            <ul>
                @foreach ($tasks as $task)
                    <li>
                        <a href="{{ route('tasks.edit', $task->id) }}"
                            class="block no-underline hover:no-underline hover:text-green-500">
                            <strong>{{ $task->naam }}</strong><br>
                            Description: {{ $task->content }}<br>
                            Status: {{ $task->status }}<br>
                            Prioriteit: {{ $task->prioriteit }}<br>
                            Deadline: {{ $task->deadline ?? 'Geen deadline' }}<br>
                            Aangemaakt: {{ $task->created_at }}
                        </a>

                    </li>
                @endforeach

            </ul>
        </div>

    </body>
@endsection