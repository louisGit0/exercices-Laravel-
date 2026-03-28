<?php

namespace App\Http\Controllers;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = ['Apprendre Laravel', 'Faire du sport'];
        return view('tasks.index', compact('tasks'));
    }

    public function store()
    {
        return redirect()->route('tasks.index');
    }
}
