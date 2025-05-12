<?php

namespace App\Http\Controllers;

use App\Models\courses;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //
    public function index()
{
    $courses = courses::with('teacher')->latest()->paginate(10);
    return view('Dashboards.coursess.index', compact('courses'));
}

public function create()
{
    $action = route('courses.store');
    $course = new courses();
    $teachers = User::where('role', 'teacher')->get();
    return view('Dashboards.coursess.form',
     compact('teachers','action','course'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'teacher_id' => 'required|exists:users,id',
    ]);

    courses::create($request->all());

    return redirect()->route('courses.index')->with('success', 'Course created.');
}

public function edit(courses $course)
{
    $action = route('courses.update', $course);
    $method = true;
    $teachers = User::where('role', 'teacher')->get();
    return view('Dashboards.coursess.form',
     compact('course', 'teachers','action','method'));
}

public function update(Request $request, courses $course)
{
    $request->validate([
        'name' => 'required',
        'teacher_id' => 'required|exists:users,id',
    ]);

    $course->update($request->all());

    return redirect()->route('courses.index')->with('success', 'Course updated.');
}

public function destroy($id)
{
    $courses = courses::findOrFail($id);
    $courses->delete();
    return redirect()->route('courses.index')->with('success', 'Course deleted.');
}
}
