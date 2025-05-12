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
                    <h4 class="card-title">Courses</h4>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <a href="" type="button" class="btn btn-secondary">Exports</a>

                        <a href="{{route('courses.create')}}" class="btn btn-dark">
                            <i class="mdi mdi-plus"></i>Create Courses</a>


                    </form>

                </div>


                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">

                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Teacher</th>
                                    <th>Created at</th>
                                    <th>Updated at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($courses->count() > 0)
                                @foreach($courses as $course)
                                <tr>



                                    <td>{{ $course->name }}</td>
                                    <td>{{ $course->teacher->name }}</td>

                                    <td>{{ $course->created_at->diffForHumans() }}</td>
                                    <td>{{ $course->updated_at->diffForHumans() }}</td>

                                    <td>
                                        <div class="btn btn-group">

                                            <a href="{{ route('courses.edit', $course->id) }}" class="text-reset fs-16 px-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="javascript:void(0);" class="text-reset fs-16 px-1" title="Delete" onclick="confirmDelete({{ $course->id }})">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                            <form id="deleteForm-{{ $course->id }}" action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display: none;">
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
                @if ($courses->hasPages())
                <ul class="pagination pagination-rounded mb-0">
                    <li class="page-item {{ $courses->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $courses->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">«</span>
                        </a>
                    </li>

                    @foreach ($courses->links()->elements as $element)
                    @if (is_array($element))
                    @foreach ($element as $page => $url)
                    <li class="page-item {{ $page == $courses->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach
                    @endif
                    @endforeach

                    <li class="page-item {{ !$courses->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $courses->nextPageUrl() }}" aria-label="Next">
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
