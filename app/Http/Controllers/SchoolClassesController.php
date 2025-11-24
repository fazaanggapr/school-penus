<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SchoolClassesController extends Controller
{
    // ...existing code...

    public function create()
    {
        $teachers = Teacher::all();
        return view('school_classes.create', compact('teachers'));
    }

    // ...existing code...
}