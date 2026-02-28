@extends('layouts.app')
@section('title', 'Package Master List')
@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- Alert Messages --}}
                @include('common.alert')

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="d-flex justify-content-between card-header">
                                <h5 class="card-title mb-0">Package Master List</h5>
                                <a href="{{ route('PackageMaster.create') }}" class="btn btn-sm btn-primary">
                                    <i data-feather="plus"></i> Add New
                                </a>
                            </div>
                            <div class="card-body">

                                <table id="scroll-horizontal" class="table nowrap align-middle" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th width="1%">No</th>
                                            <th width="2%"> Name</th>
                                            <th width="5%">Title</th>
                                            <th width="5%">Rate</th>
                                            <th width="5%">Preparation</th>
                                            <th width="5%">Turnaround Time</th>
                                            <th width="5%">Image</th>
                                            <th width="1%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach ($PackageMaster as $Package)
                                            <tr class="text-center">
                                                <td>{{ $i + $PackageMaster->perPage() * ($PackageMaster->currentPage() - 1) }}
                                                </td>
                                                <td>{{ $Package->name ?? '' }}</td>
                                                <td>{{ $Package->title ?? '' }}</td>
                                                <td>{{ $Package->rate ?? '' }}</td>
                                                <td>{{ $Package->Preparation ?? '' }}</td>
                                                <td>{{ $Package->TurnaroundTime ?? '' }}</td>
                                                <td class="text-center">
                                                    @if ($Package->image)
                                                        <img src="{{ asset('uploads/Package') . '/' . $Package->image }}"
                                                            style="width: 50px;height: 50px;">
                                                    @else
                                                        <img src="{{ asset('assets/images/noimage.png') }}"
                                                            style="width: 50px;height: 50px;">
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="gap-2">
                                                        <a class="mx-1" title="Edit"
                                                            href="{{ route('PackageMaster.edit', $Package->id) }}">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        <a class="" href="#" data-bs-toggle="modal"
                                                            title="Delete" data-bs-target="#deleteRecordModal"
                                                            onclick="deleteData(<?= $Package->id ?>);">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </a>

                                                        <a class="mx-1" title="Add Description"
                                                            href="{{ route('PackageDescription.create', $Package->id) }}">
                                                            <i class="fa fa-plus-circle text-success"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $PackageMaster->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Delete Modal Start -->
                <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="btn-close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mt-2 text-center">
                                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                        colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px">
                                    </lord-icon>
                                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                        <h4>Are you Sure ?</h4>
                                        <p class="text-muted mx-4 mb-0">Are you Sure You want to Remove this Record
                                            ?</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                    <a class="btn btn-primary mx-2" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('user-delete-form').submit();">
                                        Yes,
                                        Delete It!
                                    </a>
                                    <button type="button" class="btn w-sm btn-primary mx-2"
                                        data-bs-dismiss="modal">Close</button>
                                    <form id="user-delete-form" method="POST"
                                        action="{{ route('PackageMaster.delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="Packageid" id="deleteid" value="">

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Delete modal End -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function deleteData(id) {
            $("#deleteid").val(id);
        }
    </script>

@endsection
