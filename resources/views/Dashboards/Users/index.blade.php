@extends('Dashboards.layouts.master')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

        <div class="col-xl-12">
            <div class="card">


                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Users</h4>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <a href="" type="button" class="btn btn-secondary">Exports</a>

                        <a href="{{route('Users.create')}}" class="btn btn-dark">
                            <i class="mdi mdi-plus"></i>Create Users</a>


                    </form>

                </div>


                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">

                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Phone</th>
                                    <th>Gender</th>
                                    <th>Created at</th>
                                    <th>Updated at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($Users->count() > 0)
                                @foreach ($Users as $list)
                                <tr>

                                    <td>
                                        <img src="{{ asset($list->image) }}" alt="" class="avatar-sm rounded-circle me-2">
                                        <a href="#" class="text-body"> {{ $list->name }}</a>
                                    </td>

                                    <td>{{ $list->email }}</td>
                                    <td>
                                        @if ($list->role == 'admin')
                                        <a href="#" class="badge bg-dark-subtle text-dark">Admin</a>
                                        @elseif($list->role == 'teacher')
                                        <a href="#" class="badge bg-primary-subtle text-primary">Doctor</a>
                                        @else
                                        <a href="#" class="badge bg-info-subtle text-info">Student</a>

                                        @endif

                                     </td>
                                    <td>{{ $list->phone }}</td>
                                    <td>
                                       @if ($list->gender == 'male')
                                       <a href="#" class="badge bg-dark-subtle text-dark">Male</a>
                                       @else
                                       <a href="#" class="badge bg-primary-subtle text-primary">Female</a>

                                       @endif

                                    </td>
                                    <td>{{ $list->created_at->diffForHumans() }}</td>
                                    <td>{{ $list->updated_at->diffForHumans() }}</td>

                                    <td>
                                        <div class="btn btn-group">






                                            <a href="{{ route('Users.edit', $list->id) }}" class="text-reset fs-16 px-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="javascript:void(0);" class="text-reset fs-16 px-1" title="Delete" onclick="confirmDelete({{ $list->id }})">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                            <form id="deleteForm-{{ $list->id }}" action="{{ route('Users.destroy', $list->id) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>





                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="6" class="text-center">Nothing in record</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <!-- pagination -->
                @if ($Users->hasPages())
                <ul class="pagination pagination-rounded mb-0">
                    <li class="page-item {{ $Users->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $Users->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">«</span>
                        </a>
                    </li>

                    @foreach ($Users->links()->elements as $element)
                    @if (is_array($element))
                    @foreach ($element as $page => $url)
                    <li class="page-item {{ $page == $Users->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach
                    @endif
                    @endforeach

                    <li class="page-item {{ !$Users->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $Users->nextPageUrl() }}" aria-label="Next">
                            <span aria-hidden="true">»</span>
                        </a>
                    </li>
                </ul>
                @endif
                <!-- end card body -->
            </div>
            <!-- end card -->
        </div>


    </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لن تتمكن من التراجع عن هذا!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم، احذفه!',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm-' + id).submit();
            }
        });
    }
</script>




@endsection
