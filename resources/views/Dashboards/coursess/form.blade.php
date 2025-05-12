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
                        Edit courses
                        @else
                        Create courses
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

                            <!-- Name -->
                            <div class="col-md-5">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="nameInput">Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="name" id="nameInput" value="{{ old('name', $course->name ?? '') }}" required>
                                        <div class="invalid-tooltip">
                                            Please provide a valid name.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doctor -->
                            <div class="col-md-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="roleSelect">Doctor</label>
                                    <div class="input-group">
                                        <select class="form-control" name="teacher_id" id="roleSelect" required>
                                            @foreach($teachers as $teacher)
                                                <option value="{{ $teacher->id }}" {{ (isset($course) && $course->teacher_id == $teacher->id) ? 'selected' : '' }}>
                                                    {{ $teacher->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-tooltip">
                                            Please select a valid role.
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
