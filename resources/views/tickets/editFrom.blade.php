@extends ("layouts.app")
@section("content")



<body>
    <form>
        <label>Taak Naam</label>
        <input name="Name" type="text" required>

        <label>Beschrijving</label>
        <input name="Description" type="text">

        <label>Deadline</label>
        <input name="Deadline" type="Date">

        <label>Priotiteit</label>
        <select name="priority" required>
            <option value="0">low</option>
            <option value="1">medium</option>
            <option value="2">high</option>
        </select>
        <button type="submit">Taak oplsaan</button>
        <button type="submit">Verwijderen</button>

    </form>
</body>
@endsection