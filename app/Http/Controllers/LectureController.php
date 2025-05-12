<?php

namespace App\Http\Controllers;

use App\Models\courses;
use App\Models\lectures;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LectureController extends Controller
{
    //
    public function index()
{
    $lectures = lectures::with('course')->latest()->paginate(10);
    return view('Dashboards.lecturess.index', compact('lectures'));
}

public function create()
{
    $action = route('lectures.store');
    $lecture = new lectures();
    $courses = courses::all();
    return view('Dashboards.lecturess.form', compact('courses','action','lecture'));
}


public function store(Request $request)
{
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'start_time' => 'required|date',
        'end_time' => 'nullable|date|after:start_time',
    ]);

    $qrContent = 'CourseID:' . $request->course_id . '|Start:' . $request->start_time;

    $qrCodeSvg = QrCode::format('svg')->size(200)->generate($qrContent);

    lectures::create([
        'course_id'   => $request->course_id,
        'start_time'  => $request->start_time,
        'end_time'    => $request->end_time,
        'qr_code'     => $qrCodeSvg,
        'token' => Str::uuid(),
    ]);

    return redirect()->route('lectures.index')->with('success', 'Lecture created successfully.');
}


public function edit(lectures $lecture)
{
    $action = route('courses.update', $lecture);
    $method = true;
    $courses = courses::all();
    return view('Dashboards.lecturess.form',
     compact('lecture', 'courses','action','method'));
}

public function update(Request $request, lectures $lecture)
{
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'start_time' => 'required|date',
        'end_time' => 'nullable|date|after:start_time',
    ]);

    $qrContent = 'CourseID:' . $request->course_id . '|Start:' . $request->start_time;

    $qrCodeSvg = QrCode::format('svg')->size(200)->generate($qrContent);

    $lecture->update([
        'course_id'   => $request->course_id,
        'start_time'  => $request->start_time,
        'end_time'    => $request->end_time,
        'qr_code'     => $qrCodeSvg,

    ]);

    return redirect()->route('lectures.index')->with('success', 'Lecture updated successfully.');
}

public function destroy($id)
{
    $lecture = lectures::findOrFail($id);
    $lecture->delete();
    return redirect()->route('lectures.index')->with('success', 'Lecture deleted.');
}
}
