@extends ("layouts.app")
@section("content")



    <body class="bg-zinc-800">
        <form class="bg-zinc-500 flex flex-row">

            <div id="leftForm" class="flex flex-col">
                <label>Taak Naam</label>
                <input class="bg-zinc-400" name="Name" type="text" required>

                <label>Beschrijving</label>
                <input class="bg-zinc-400" name="Description" type="text" >
            </div>
            <div class="flex flex-col">
                <label>Deadline</label>
                <input class="bg-zinc-400" name="Deadline" type="Date">

                <label>Priotiteit</label>
                <select class="bg-zinc-400" name="priority" required>
                    <option value="0">low</option>
                    <option value="1">medium</option>
                    <option value="2">high</option>
                </select>
                <button type="submit">Taak oplsaan</button>
            </div>

        </form>
    </body>
@endsection