@extends('layouts.app')

@section('content')
<h1>Attendances</h1>
<a href="{{ route('attendances.create') }}" class="btn btn-primary">Record Attendance</a>

@if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
@endif

<table class="table mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Lecture</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendances as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->user->name ?? '' }}</td>
            <td>{{ $a->lecture->title ?? '' }}</td>
            <td>{{ ucfirst($a->status) }}</td>
            <td>
                <a href="{{ route('attendances.edit', $a) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('attendances.destroy', $a) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
