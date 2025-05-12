<?php

namespace App\Http\Controllers;

use App\Models\course_user;
use App\Models\courses;
use App\Models\User;
use Illuminate\Http\Request;

class CourseUserController extends Controller
{
    //

    public function index()
    {
        if (auth()->user()->role === 'student') {
            $courseUsers = course_user::with('course', 'user')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);
        } else {
            $courseUsers = course_user::with('course', 'user')
                ->latest()
                ->paginate(10);
        }

        return view('Dashboards.courseUserss.index', compact('courseUsers'));
    }
    // public function index()
    // {
    //     $query = course_user::with('course', 'user')->latest();

    //     if (auth()->user()->role === 'student') {
    //         $query->where('user_id', auth()->id());
    //     }

    //     $courseUsers = $query->paginate(10);

    //     return view('Dashboards.courseUserss.index', compact('courseUsers'));
    // }




    public function create()
{
    $action = route('course-users.store');
    $courseUser = new course_user();
    $users = User::whereIn('role', ['student', 'teacher'])->get();
    $courses = courses::all();
    return view('Dashboards.courseUserss.form',
     compact('users', 'courses','action','courseUser'));
}

public function store(Request $request)
{
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'user_id' => 'required|exists:users,id',
    ]);

    course_user::create($request->all());

    return redirect()->route('course-users.index')->with('success', 'User assigned to course.');
}

public function edit(course_user $courseUser)
{
    $action = route('course-users.update', $courseUser);
    $method = true;
    $users = User::whereIn('role', ['student', 'teacher'])->get();
    $courses = courses::all();
    return view('Dashboards.courseUserss.form',
     compact('courseUser', 'users', 'courses','action','method'));
}

public function update(Request $request, course_user $courseUser)
{
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'user_id' => 'required|exists:users,id',
    ]);

    $courseUser->update($request->all());
    return redirect()->route('course-users.index')->with('success', 'Assignment updated.');
}

public function destroy(course_user $courseUser)
{
    $courseUser->delete();
    return redirect()->route('course-users.index')->with('success', 'Assignment deleted.');
}

}
