@extends('Dashboards.layouts.master')

@section('content')
<div class="page-content">
    <div class="container-fluid">
<div class="text-center">
    <h3>Lecture: {{ $lecture->id }} - {{ $lecture->start_time->format('Y-m-d H:i') }}</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <form method="POST" action="{{ route('attend.submit') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <button class="btn btn-primary mt-3">Confirm Attendance</button>
    </form>
</div>
</div>
</div>
@endsection
