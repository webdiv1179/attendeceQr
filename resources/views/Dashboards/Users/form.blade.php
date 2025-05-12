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
                        Edit User
                           @else
                        Create User
                           @endif</h4>
                    {{-- was-validated --}}
                </div>
                <div class="card-body">
                    <form class="needs-validation" id="myForm" action="{{ $action }}" method="POST" enctype="multipart/form-data" novalidate>
                        {{ csrf_field() }}
                        @if (isset($method))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <!-- Name -->
                            <div class="col-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="nameInput">Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="name" id="nameInput"
                                            value="{{ old('name', $User->name) }}" required>
                                        <div class="invalid-tooltip">
                                            Please provide a valid name.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="emailInput">Email</label>
                                    <div class="input-group">
                                        <input type="email" class="form-control" name="email" id="emailInput"
                                            value="{{ old('email', $User->email) }}" required>
                                        <div class="invalid-tooltip">
                                            Please enter a valid email address.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="phoneInput">Phone</label>
                                    <div class="input-group">
                                        <input type="tel" class="form-control" name="phone" id="phoneInput"
                                            value="{{ old('phone', $User->phone) }}" required>
                                        <div class="invalid-tooltip">
                                            Please enter a valid phone number.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Password -->
                            <div class="col-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="passwordInput">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password" id="passwordInput"
                                            placeholder="Password">
                                        <div class="invalid-tooltip">
                                            Please enter a valid password.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-4">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="confirmPasswordInput">Repeat Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password_confirmation" id="confirmPasswordInput"
                                            placeholder="Repeat Password">
                                        <div class="invalid-tooltip">
                                            Passwords don't match.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="col-2">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="genderSelect">Gender</label>
                                    <div class="input-group">
                                        <select class="form-control" name="gender" id="genderSelect" required>
                                            <option value="" {{ old('gender', $User->gender) == '' ? 'selected' : '' }}>Select</option>
                                            <option value="male" {{ old('gender', $User->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender', $User->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                        <div class="invalid-tooltip">
                                            Please select a valid gender.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="col-2">
                                <div class="position-relative mb-3">
                                    <label class="form-label" for="roleSelect">Role</label>
                                    <div class="input-group">
                                        <select class="form-control" name="role" id="roleSelect" required>
                                            <option value="" {{ old('role', $User->role) == '' ? 'selected' : '' }}>Select</option>
                                            <option value="admin" {{ old('role', $User->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="student" {{ old('role', $User->role) == 'student' ? 'selected' : '' }}>student</option>
                                            <option value="teacher" {{ old('role', $User->role) == 'teacher' ? 'selected' : '' }}>teacher</option>

                                        </select>


                                        <div class="invalid-tooltip">
                                            Please select a valid role.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Image -->
                        <div class="position-relative mb-3">
                            <label class="form-label" for="imageInput">Image</label>
                            <div class="input-group">
                                <input type="file" class="form-control" name="image" id="imageInput" onchange="previewImage(event)">
                            </div>

                            @if (isset($method) && $method == 'PUT')
                                <img src="{{ asset($User->image) }}" alt="Current Image" width="80" height="80">
                            @endif

                            <div id="imagePreviewContainer" style="display: none; margin-top: 10px;">
                                <img id="imagePreview" src="" alt="Selected Image" width="80" height="80">
                            </div>
                        </div>

                        <!-- Submit -->
                        <button class="btn btn-primary" id="submitBtn" type="submit">Submit Form</button>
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









            function previewImage(event) {
                var file = event.target.files[0];
                var previewContainer = document.getElementById('imagePreviewContainer');
                var imagePreview = document.getElementById('imagePreview');

                if (file) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        previewContainer.style.display = 'block';
                    };

                    reader.readAsDataURL(file);
                } else {
                    previewContainer.style.display = 'none';
                }
            }

        </script>


        @endsection
