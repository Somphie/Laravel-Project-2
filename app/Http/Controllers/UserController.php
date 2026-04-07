<?php

namespace App\Http\Controllers;

abstract class Controller
{

    //user
    public function index() {}
    public function create() {}
    public function update() {}
    public function delete() {}
    public function search() {}
    public function sortByPriority() {}

    //admin

    public function adminIndex() {}
    public function adminCreate() {}
    public function adminUpdate() {}
    public function adminDelete() {}
    public function adminSearch() {}
    public function adminSortByPriority() {}
    public function adminSortByUser() {}

}
