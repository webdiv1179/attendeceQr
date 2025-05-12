<?php

namespace App\Http\Controllers;

use App\Models\attendances;
use App\Models\lectures;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{

public function scanPage(Request $request)
{
    $token = $request->query('token');
    $lecture = Lectures::where('token', $token)->first();

    if (!$lecture) {
        return abort(404, 'Invalid QR token');
    }

    return view('Dashboards.attendancess.scan', compact('lecture', 'token'));
}

public function storeFromScan(Request $request)
{
    $request->validate([
        'token' => 'required|exists:lectures,token',
    ]);

    $lecture = Lectures::where('token', $request->token)->first();

    // prevent double attendance
    $existing = attendances::where('user_id', auth()->id())
        ->where('lecture_id', $lecture->id)
        ->first();

    if ($existing) {
        return redirect()->back()->with('info', 'You have already checked in.');
    }

    attendances::create([
        'user_id' => auth()->id(),
        'lecture_id' => $lecture->id,
        'attended_at' => now(),
        'token' => Str::uuid(),
    ]);

    return redirect()->back()->with('success', 'Your attendance has been recorded.');
}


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
        if (auth()->user()->role === 'student') {

            $attendances = Attendances::with(['user', 'lecture'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);
        } else {

            $attendances = Attendances::with(['user', 'lecture'])
                ->latest()
                ->paginate(10);
        }

        return view('Dashboards.attendancess.index', compact('attendances'));
    }


    public function create()
    {
        $action = route('attendances.store');
        $attendance = new attendances();
        $users = User::all();
        $lectures = Lectures::all();
        return view(
            'Dashboards.attendancess.form',
            compact('users', 'lectures', 'action', 'attendance')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'lecture_id' => 'required|exists:lectures,id',
            'attended_at' => 'nullable|date',
        ]);

        attendances::create([
            'user_id' => $request->user_id,
            'lecture_id' => $request->lecture_id,
            'attended_at' => $request->attended_at ?? now(),
            'token' => Str::uuid(),
        ]);

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded.');
    }

    public function edit(attendances $attendance)
    {
        $action = route('attendances.update', $attendance);
        $method = true;
        $users = User::all();
        $lectures = lectures::all();
        return view(
            'Dashboards.attendancess.form',
            compact('attendance', 'users', 'lectures', 'action', 'method')
        );
    }

    public function update(Request $request, attendances $attendance)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'lecture_id' => 'required|exists:lectures,id',
            'attended_at' => 'nullable|date',
        ]);

        $attendance->update([
            'user_id' => $request->user_id,
            'lecture_id' => $request->lecture_id,
            'attended_at' => $request->attended_at,
        ]);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated.');
    }

    public function destroy(attendances $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Attendance deleted.');
    }
}
