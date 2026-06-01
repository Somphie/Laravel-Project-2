@extends ("layouts.app")
@section("content")

    <body class="bg-zinc-800 h-dvh ">
        <div class="h-160">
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

            <div class=" flex justify-end mr-20  ">
            @if(auth()->user()->isAdmin)
                <a href="{{ route('groups.create') }}" class=" bg-zinc-200 w-2/20 pl-5 h-4/4 rounded-t-xl">Create Group</a>
            @endif 
            </div>

            <!--de br weghalen voor als je styling wilt doen-->
            

            <!--if else die de gruppe een voor een laat zien-->
            <div class=" flex justify-center h-4/5">
                @if($groups->isEmpty())
                    <p class="text-white">No groups found.</p>
                @else
                    <div class=" h-8/9 justify-center">
                        <ul class="text-white bg-zinc-500 w-350 h-144 overflow-y-auto flex content-center flex-col rounded-xl">
                            @foreach($groups as $group)
                                <div class="flex justify-center">
                                    
                                    <li class="bg-zinc-400 w-19/20 my-3 h-35 rounded-xl flex flex-row justify-between shadow-2xl">
                                        
                                        <div class="flex flex-col mt-2">

                                        <a href="{{ route('tickets.tasks', $group->id) }}">
                                            <h1 class="text-6xl font-bold">{{ $group->name }}</h1>
                                            </a>
                                        

                                            <div class="flex flex-row text-2xl mt-6">
                                                <p>👥 {{ $group->users_count }}</p>
                                                <p>🕒 {{ $group->deadline }}</p>
                                            </div>
                                        </div>

                                        <div class="w-2/10  flex justify-end">
                                        @if(auth()->user()->isAdmin)
                                                <a href="{{ route('groups.edit', $group->id) }}" class="text-blue-500 text-2xl mt-2">✎</a>
                                            @endif
                                        </div>
                                        <p class="bg-blue-900 w-4/8 h-9/10 text-white flex  mt-2 mr-8 rounded-xl p-2">{{ $group->description }}</p>
                                        
                                        </a>
                                    </li>
                                </div>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

        </div>
    </body>
@endsection