@extends ("layouts.app")
@section("content")

    <body class="bg-zinc-800 text-center flex justify-center items-center">
        <div class="bg-zinc-500 w-3/7 mx-auto h-3/7 rounded-lg text-xl">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <br>
                <div class="mb-3">
                    <label for="email" class="form-label"></label>
                    <input class="bg-zinc-200 w-3/4 h-1/4 rounded-lg text-black shadow-lg text-5xl" type="email" class="form-control" id="email" name="email" value="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label"></label>
                    <input class="bg-zinc-200 w-3/4 h-1/5 rounded-lg text-black shadow-lg" type="password" class="form-control" id="password" name="password" required>
                </div>
                <br>
                <button  class="bg-blue-900 w-2/3 h-1/5 rounded-lg text-white shadow-lg text-2xl mb-5" type="submit" class="btn btn-primary">Login</button>
            </form>
        </div>
    </body>