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
                    <h4 class="card-title">Lectures</h4>
                    <form action="" method="POST" enctype="multipart/form-data">

                        <a href="" type="button" class="btn btn-secondary">Lectures</a>

                        <a href="{{route('lectures.create')}}" class="btn btn-dark">
                            <i class="mdi mdi-plus"></i>Create Lectures</a>


                    </form>

                </div>


                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">

                            <thead class="table-dark">
                                <tr>
                                    <th>Course</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>QR</th>
                                    <th>Created at</th>
                                    <th>Updated at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($lectures->count() > 0)
                                @foreach($lectures as $lecture)
                                <tr>



                                    <td>{{ $lecture->course->name }}</td>
                                    <td>{{ $lecture->start_time }}</td>
                                    <td>{{ $lecture->end_time }}</td>
                                    {{-- <td>{!! $lecture->qr_code !!}</td> --}}
                                    <td> <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ route('attendances.scan', ['token' => $lecture->token]) }}&size=200x200" alt="Lecture QR Code">
                                    </td>



                                    <td>{{ $lecture->created_at->diffForHumans() }}</td>
                                    <td>{{ $lecture->updated_at->diffForHumans() }}</td>

                                    <td>
                                        <div class="btn btn-group">

                                            <a href="{{ route('lectures.edit', $lecture->id) }}" class="text-reset fs-16 px-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="javascript:void(0);" class="text-reset fs-16 px-1" title="Delete" onclick="confirmDelete({{ $lecture->id }})">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>

                                            <form id="deleteForm-{{ $lecture->id }}" action="{{ route('lectures.destroy', $lecture->id) }}" method="POST" style="display: none;">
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
                @if ($lectures->hasPages())
                <ul class="pagination pagination-rounded mb-0">
                    <li class="page-item {{ $lectures->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $lectures->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">«</span>
                        </a>
                    </li>

                    @foreach ($lectures->links()->elements as $element)
                    @if (is_array($element))
                    @foreach ($element as $page => $url)
                    <li class="page-item {{ $page == $lectures->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach
                    @endif
                    @endforeach

                    <li class="page-item {{ !$lectures->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $lectures->nextPageUrl() }}" aria-label="Next">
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
