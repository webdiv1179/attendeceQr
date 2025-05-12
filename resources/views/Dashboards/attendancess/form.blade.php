@extends('Dashboards.layouts.master')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class=".card-title"> @if (isset($method) && $method == 'PUT')
                        Edit Attendance
                        @else
                        Create Attendance
                        @endif</h4>
                    {{-- was-validated --}}
                </div>
                <div class="card-body">
                    <form class="needs-validation" id="myForm" action="{{ $action }}" method="POST" enctype="multipart/form-data" novalidate>
                        {{ csrf_field() }}
                        @if (isset($method))
                        @method('PUT')
                        @endif

                        <div class="row align-items-end">

                            <!-- USER -->
                            <div class="col-md-3">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="roleSelect">User</label>
                                    <div class="input-group">
                                        <select class="form-control" name="user_id" id="roleSelect" required>
                                            @if(auth()->user()->role === 'student')
                                                <option value="{{ auth()->id() }}" selected>{{ auth()->user()->name }}</option>
                                            @else
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        {{ (isset($attendance) && $attendance->user_id == $user->id) ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div class="invalid-tooltip">
                                            Please select a valid User.
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="roleSelect">Lecture</label>
                                    <div class="input-group">
                                        <select class="form-control" name="lecture_id" id="roleSelect" required>
                                            @foreach($lectures as $lecture)
                                            <option value="{{ $lecture->id }}" {{ (isset($attendance) && $attendance->lecture_id == $lecture->id) ? 'selected' : '' }}>Lecture #{{ $lecture->id }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-tooltip">
                                            Please select a valid Lecture.
                                        </div>
                                    </div>
                                </div>
                            </div>


                             <!-- Name -->
                             <div class="col-md-3">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="nameInput">Attended At</label>
                                    <div class="input-group">
                                        <input type="datetime-local" class="form-control" name="attended_at"
                                        id="nameInput"
                                        value="{{ isset($attendance) ? $attendance->attended_at : now()->format('Y-m-d\TH:i') }}" required>
                                        <div class="invalid-tooltip">
                                            Please provide a valid Attended At.
                                        </div>
                                    </div>
                                </div>
                            </div>












                            <!-- Submit Button -->
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label d-block invisible">Submit</label>
                                    <button class="btn btn-primary w-100" id="submitBtn" type="submit">
                                        @if (isset($method) && $method == 'PUT')
                                        Edit
                                        @else
                                        Create
                                        @endif
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>



                </div>
            </div>
        </div>
        <script>
            document.getElementById('submitBtn').addEventListener('click', function(event) {
                var form = document.getElementById('myForm');
                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.classList.add('was-validated');
                    return;
                }

                var submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Loading...';

                setTimeout(function() {
                    form.submit();
                }, 1000);

                event.preventDefault();
            });

        </script>


        @endsection
