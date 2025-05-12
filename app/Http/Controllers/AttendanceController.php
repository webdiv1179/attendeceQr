<?php

namespace App\Http\Controllers;

use App\Models\attendances;
use App\Models\lectures;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function scan(Request $request)
    {
        $token = $request->query('token');
        $user = Auth::user();

        $lecture = attendances::where('token', $token)->first();

        if (!$lecture) {
            return redirect()->back()->with('error', 'رمز QR غير صالح.');
        }

        if ($user->role !== 'student') {
            return redirect()->back()->with('error', 'فقط الطلاب يمكنهم تسجيل الحضور.');
        }

        $isEnrolled = $lecture->course->users()->where('user_id', $user->id)->exists();

        if (!$isEnrolled) {
            return redirect()->back()->with('error', 'أنت غير مشترك في هذه الدورة.');
        }

        $alreadyPresent = attendances::where('lecture_id', $lecture->id)
                                    ->where('user_id', $user->id)
                                    ->exists();

        if ($alreadyPresent) {
            return redirect()->back()->with('info', 'لقد تم تسجيل حضورك مسبقًا.');
        }

        attendances::create([
            'lecture_id' => $lecture->id,
            'user_id'    => $user->id,
            'status'     => 'present',
        ]);

        return redirect()->back()->with('success', 'تم تسجيل حضورك بنجاح.');
    }

    public function index()
{
    $attendances = attendances::with('user', 'lecture')->get();
    return view('attendances.index', compact('attendances'));
}

public function create()
{
    $users = User::where('role', 'student')->get();
    $lectures = lectures::all();
    return view('attendances.create', compact('users', 'lectures'));
}

public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'lecture_id' => 'required|exists:lectures,id',
        'status' => 'required|in:present,absent',
    ]);

    attendances::create($request->all());

    return redirect()->route('attendances.index')->with('success', 'Attendance recorded.');
}

public function edit(attendances $attendance)
{
    $users = User::where('role', 'student')->get();
    $lectures = lectures::all();
    return view('attendances.edit', compact('attendance', 'users', 'lectures'));
}

public function update(Request $request, attendances $attendance)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'lecture_id' => 'required|exists:lectures,id',
        'status' => 'required|in:present,absent',
    ]);

    $attendance->update($request->all());

    return redirect()->route('attendances.index')->with('success', 'Attendance updated.');
}

public function destroy(attendances $attendance)
{
    $attendance->delete();
    return redirect()->route('attendances.index')->with('success', 'Attendance deleted.');
}

}
