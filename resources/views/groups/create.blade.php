@extends ("layouts.app")
@section("content")



  <body class="bg-zinc-800 text-center">
    <nav class="bg-zinc-600 w-full h-20 text-white text-5xl  ">create</nav>
    <div class="w-full h-158 place-content-center">
      <form action="{{ route('tickets.store') }}" method="POST"
        class="bg-zinc-500 flex flex-row justify-evenly w-8/9 mx-auto h-7/8 rounded-lg text-xl">
        @csrf
        <div id="leftForm" class="flex flex-col">
          <label class="text-2xl text-white">Groep naam</label>
          <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="naam" type="text " required>

          <label class="text-2xl text-white">Beschrijving</label>
          <input class="bg-zinc-400 w-140 h-90 rounded-lg text-white shadow-lg " name="content" type="text">
        </div>
        <div name="dibert" class="flex flex-col mt-8 ">

          <div class="absolute overflow-y-scroll  w-3/8 h-3/9">
          
          <details class="flex flex-col bg-zinc-400 rounded-lg h-25 ">
            <summary class="mt-8">Collabarateurs</summary>
              <div class="flex flex-col h-50 bg-zinc-400 mt-5 ">

              <div class="flex flex-row  ml-10">
              <input type="checkbox" class="">
              <span class="">Technology & IT</span>
            </div>


            <div class="flex flex-row ">
              <input type="checkbox" class="">
              <span class="">balzuur holy peak</span>
            </div>

            <div class="flex flex-row">
              <input type="checkbox" class="">
              <span class="">Technology & IT</span>
            </div>

            <div class="flex flex-row">
              <input type="checkbox" class="">
              <span class="">Technology & IT</span>
            </div>

            <div class="flex flex-row ">
              <input type="checkbox" class="">
              <span class="">Technology & IT</span>
            </div>

            <div class="flex flex-row ">
              <input type="checkbox" class="">
              <span class="">Technology & IT</span>
            </div>


            
              </div>
          </details>
</div>
          





          <div class="h-4/4 justify-end mb-7 flex flex-col">

          <label class="text-2xl text-white ">Deadline</label>
          <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="deadline" type="Date">

            <button class="bg-blue-900 w-140 h-25 rounded-lg text-white shadow-lg text-2xl mt-5" type="submit">Taak
              opslaan
            </button>
          </div>

      </form>
    </div>
  </body>
@endsection