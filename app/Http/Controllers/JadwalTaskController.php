<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class jadwalTaskController extends Controller
{
    public function create()
    {
        return view('admin.jadwal-task.form.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }
}
