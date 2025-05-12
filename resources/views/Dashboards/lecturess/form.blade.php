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
                        Edit Lecture
                        @else
                        Create Lecture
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

                            <!-- Doctor -->
                            <div class="col-md-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="roleSelect">Course</label>
                                    <div class="input-group">
                                        <select class="form-control" name="course_id" id="roleSelect" required>
                                            @foreach ($courses as $course)
                                            <option value="{{ $course->id }}" {{ $lecture->course_id == $course->id ? 'selected' : '' }}>
                                                {{ $course->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-tooltip">
                                            Please select a valid Course.
                                        </div>
                                    </div>
                                </div>
                            </div>


                              <!-- Name -->
                              <div class="col-md-3">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="nameInput">Start Time</label>
                                    <div class="input-group">
                                        <input type="datetime-local" class="form-control" name="start_time"
                                        id="nameInput" value="{{ \Carbon\Carbon::parse($lecture->start_time)->format('Y-m-d\TH:i') }}" required>
                                        <div class="invalid-tooltip">
                                            Please provide a valid Start time.
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="col-md-3">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="nameInput">End Time</label>
                                    <div class="input-group">
                                        <input type="datetime-local" class="form-control" name="end_time"
                                        id="nameInput" value="{{ \Carbon\Carbon::parse($lecture->end_time)->format('Y-m-d\TH:i') }}" required>
                                        <div class="invalid-tooltip">
                                            Please provide a valid End time.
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
