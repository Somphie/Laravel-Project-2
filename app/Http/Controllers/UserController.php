<?php

namespace App\Http\Controllers;
use Illuminate\Console\View\Components\Task;
use App\Models\User;

class TaskController extends Controller
{
    public function index()
    {
        $users = User::all();
    }
}