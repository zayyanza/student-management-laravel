<?php

namespace App\Http\Controllers;

use App\Models\Teachers;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    public function create() {
        $item = new Teachers();
        $item->name = 'Klein';
        $item->save();

        return "Added";
    }

    public function read() {
        $item = Teachers::findOrFail(2);

        return $item;
    }

    public function update() {
        $item = Teachers::findOrFail(1);
        $item->name = 'Azik';
        $item->save();

    }
}
