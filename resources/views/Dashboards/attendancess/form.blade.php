@extends('layouts.app')

@section('content')
<h1>Edit Attendance</h1>

<form method="POST" action="{{ route('attendances.update', $attendance) }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Student</label>
        <select name="user_id" class="form-control" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $attendance->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Lecture</label>
        <select name="lecture_id" class="form-control" required>
            @foreach($lectures as $lecture)
                <option value="{{ $lecture->id }}" {{ $attendance->lecture_id == $lecture->id ? 'selected' : '' }}>
                    {{ $lecture->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>Present</option>
            <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>Absent</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
