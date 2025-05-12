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
                    <h4 class="card-title">Attendances</h4>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <a href="{{route('attend.scan')}}" type="button" class="btn btn-secondary">Attendances Scan</a>

                        <a href="{{route('attendances.create')}}" class="btn btn-dark">
                            <i class="mdi mdi-plus"></i>Create Attendances</a>


                    </form>

                </div>


                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">

                            <thead class="table-dark">
                                <tr>
                                    <th>User</th>
                                    <th>Lecture</th>
                                    <th>Attended At</th>
                                    <th>Token</th>
                                    <th>Created at</th>
                                    <th>Updated at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($attendances->count() > 0)
                                @foreach($attendances as $attendance)
                                <tr>



                                    <td>{{ $attendance->user->name }}</td>
                                    <td>{{ $attendance->lecture->id }}</td>
                                    <td>{{ $attendance->attended_at }}</td>
                                    <td>{{ $attendance->token }}</td>



                                    <td>{{ $attendance->created_at->diffForHumans() }}</td>
                                    <td>{{ $attendance->updated_at->diffForHumans() }}</td>

                                    <td>
                                        <div class="btn btn-group">

                                            <a href="{{ route('attendances.edit', $attendance->id) }}" class="text-reset fs-16 px-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="javascript:void(0);" class="text-reset fs-16 px-1" title="Delete" onclick="confirmDelete({{ $attendance->id }})">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                            <form id="deleteForm-{{ $attendance->id }}" action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" style="display: none;">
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
                @if ($attendances->hasPages())
                <ul class="pagination pagination-rounded mb-0">
                    <li class="page-item {{ $attendances->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $attendances->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">«</span>
                        </a>
                    </li>

                    @foreach ($attendances->links()->elements as $element)
                    @if (is_array($element))
                    @foreach ($element as $page => $url)
                    <li class="page-item {{ $page == $attendances->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach
                    @endif
                    @endforeach

                    <li class="page-item {{ !$attendances->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $attendances->nextPageUrl() }}" aria-label="Next">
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
            title: 'هل أنت متأكد؟'
            , text: "لن تتمكن من التراجع عن هذا!"
            , icon: 'warning'
            , showCancelButton: true
            , confirmButtonColor: '#3085d6'
            , cancelButtonColor: '#d33'
            , confirmButtonText: 'نعم، احذفه!'
            , cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm-' + id).submit();
            }
        });
    }

</script>




@endsection
