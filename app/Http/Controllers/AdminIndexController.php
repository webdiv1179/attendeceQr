<?php

namespace App\Http\Controllers;

use App\Models\courses;
use App\Models\User;
use Illuminate\Http\Request;

class AdminIndexController extends Controller
{
    //
    public function index()
    {
        $studentsCount = User::where('role', 'student')->count();
        $teachersCount = User::where('role', 'teacher')->count();
        $adminsCount = User::where('role', 'admin')->count();
        $coursesCount = courses::count();

        return view('Dashboards.layouts.home', compact(
            'studentsCount',
            'teachersCount',
            'adminsCount',
            'coursesCount'
        ));
    }
}
