@extends ("layouts.app")
@section("content")

<body class="bg-zinc-800 text-center">
    <nav class="bg-zinc-600 w-full h-20 text-white text-5xl  ">edit</nav>
    <div class="w-full h-158 place-content-center">
      <form action="{{ route('groups.update', $group->id) }}" method="POST"
                class="bg-zinc-500 flex flex-row justify-evenly w-8/9 mx-auto h-7/8 rounded-lg text-xl">
                @csrf
                @method('PUT')

                <div id="leftForm" class="flex flex-col">
                    <label class="text-2xl text-white">group Naam</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="name" type="text"
                        value="{{ $group->name }}" required>

                    <label class="text-2xl text-white">Beschrijving</label>
                    <input class="bg-zinc-400 w-140 h-90 rounded-lg text-white shadow-lg" name="description" type="text"
                        value="{{ $group->description }}">
                </div>

                <details class="flex flex-col bg-zinc-400 rounded-lg h-25 ">

              <summary class="mt-8">Collaborateurs</summary>
              <div class="flex flex-col h-50 bg-zinc-400 mt-5 ">
                @if($users)
                  @foreach($users as $user)
                    <div class="flex flex-row  ml-10">
                      <input type="checkbox" class=""name="users[]" value="{{ $user->id }}">
                      <span class="">{{ $user->name }}</span>
                    </div>
                  @endforeach
                @else
                  <p class="text-white">Geen users gevonden.</p>
                @endif
              </div>
            </details>

                <div class="flex flex-col">
                    <label class="text-2xl text-white">Deadline</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="deadline" type="date"
                        value="{{ $group->deadline }}">

                    <button class="bg-blue-900 w-140 h-25 rounded-lg text-white shadow-lg text-2xl mb-5" type="submit">
                        Groep opslaan
                    </button>
                </div>
            </form>
    </div>
  </body>
@endsection