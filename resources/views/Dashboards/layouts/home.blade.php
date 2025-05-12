@extends('Dashboards.layouts.master')

@section('content')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Dashboard</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>        <!-- end page title -->

        <div class="row">
            <!-- Students -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <span class="text-muted mb-3 lh-1 d-block text-truncate">Students</span>
                                <h4 class="mb-3">
                                    <span class="counter-value" data-target="{{ $studentsCount }}">0</span>
                                </h4>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <i class="fa fa-users fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-success-subtle text-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teachers -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <span class="text-muted mb-3 lh-1 d-block text-truncate">Teachers</span>
                                <h4 class="mb-3">
                                    <span class="counter-value" data-target="{{ $teachersCount }}">0</span>
                                </h4>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <i class="fa fa-chalkboard-teacher fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-info-subtle text-info">Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admins -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <span class="text-muted mb-3 lh-1 d-block text-truncate">Admins</span>
                                <h4 class="mb-3">
                                    <span class="counter-value" data-target="{{ $adminsCount }}">0</span>
                                </h4>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <i class="fa fa-user-shield fa-2x text-danger"></i>
                                </div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-danger-subtle text-danger">Privileged</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses -->
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <span class="text-muted mb-3 lh-1 d-block text-truncate">Courses</span>
                                <h4 class="mb-3">
                                    <span class="counter-value" data-target="{{ $coursesCount }}">0</span>
                                </h4>
                            </div>
                            <div class="col-6">
                                <div class="text-end">
                                    <i class="fa fa-book fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <span class="badge bg-primary-subtle text-primary">Available</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row-->


        <div class="row">
            {{-- <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Attendece table</h4>
                        <p class="card-title-desc">Use one of two modifier classes to make
                            <code>&lt;thead&gt;</code>s appear light or dark gray.</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table mb-0">

                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Username</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>Mark</td>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">2</th>
                                        <td>Jacob</td>
                                        <td>Thornton</td>
                                        <td>@fat</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">3</th>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- end card body -->
                </div>
                <!-- end card -->
            </div> --}}
            <!-- end col -->

        </div>

    </div>
    <!-- container-fluid -->
</div>

@endsection
