<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index() {

    }
    public function create() {
        return view('groups.create');
    }
}
