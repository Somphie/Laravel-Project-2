@extends ("layouts.app")
@section("content")



    <body class="bg-zinc-800 text-center">
        <nav class="bg-zinc-600 w-full h-20 " ></nav>
        <div class="w-full h-158 place-content-center">
            <form class="bg-zinc-500 flex flex-row justify-evenly w-8/9 mx-auto h-7/8 rounded-lg text-xl">

                <div id="leftForm" class="flex flex-col">
                    <label class="text-2xl text-white">Taak Naam</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="Name" type="text " required>

                    <label class="text-2xl text-white">Beschrijving</label>
                    <input class="bg-zinc-400 w-140 h-90 rounded-lg text-white shadow-lg " name="Description" type="text">
                </div>
                <div class="flex flex-col">
                    <label class="text-2xl text-white">Deadline</label>
                    <input class="bg-zinc-400 w-140 h-25 rounded-lg text-white shadow-lg" name="Deadline" type="Date">

                    <label class="text-2xl text-white">Priotiteit</label>
                    <select class="bg-zinc-400 w-140 h-25 rounded-lg mb-20 text-white shadow-lg" name="priority" required>
                        <option value="0">low</option> 
                        <option value="1">medium</option>
                        <option value="2">high</option>
                    </select>

                    <button class="bg-blue-900 w-140 h-25 rounded-lg text-white shadow-lg text-2xl mb-5" type="submit">Taak oplsaan</button>
                    <button class="bg-red-950 w-140 h-15 rounded-lg text-white shadow-lg text-2xl ">Verwijderen</button>
                </div>

            </form>
        </div>
    </body>
@endsection