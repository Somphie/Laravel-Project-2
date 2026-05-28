@extends ("layouts.app")
@section("content")

    <body class="bg-zinc-800">
        <nav class="bg-zinc-600 w-full h-15 ">

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit"
                    style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer; padding: 0;">
                    Uitloggen
                </button>
            </form>
        </nav>

    <h1 class="text-white">helo word</h1>
    @if(auth()->user()->isAdmin)
    <a href="{{ route('groups.create') }}" class="text-white">Create Group</a>
    @endif
    <!--de br weghalen voor als je styling wilt doen-->
    <br>

    <!--if else die de gruppe een voor een laat zien-->
    @if($groups->isEmpty())
        <p class="text-white">No groups found.</p>
    @else
        <ul class="text-white">
            @foreach($groups as $group)
           
                <li> 
                    <a href="{{ route('tickets.tasks', $group->id) }}"
                    <h1 class="text-xl">{{ $group->name }}</h1>
                    <p>{{ $group->description }}</p>
                    <p>{{ $group->deadline }}</p>
                    <p>Aantal leden: {{ $group->users_count }}</p>
                     @if(auth()->user()->isAdmin)
                    <a href="{{ route('groups.edit', $group->id) }}" class="text-blue-500">Edit</a>
                    @endif
                    </a>
                </li>
            @endforeach
        </ul>
    @endif



    </body>
@endsection