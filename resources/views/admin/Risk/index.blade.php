@extends('layouts.app')
@section('title', 'Risk List')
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
                                <h5 class="card-title mb-0">Risk List</h5>
                                <a data-bs-toggle="modal" data-bs-target="#AddModal" class="btn btn-sm btn-primary">
                                    <i data-feather="plus"></i> Add New
                                </a>
                                {{-- <button type="button" class="btn btn-danger btn-sm" onclick="setBulkDelete()"
                                    data-bs-toggle="modal" data-bs-target="#deleteRecordModal">
                                    Delete Selected
                                </button> --}}
                                <button type="button" class="btn btn-danger btn-sm" onclick="setBulkDelete()">
                                    Delete Selected
                                </button>
                            </div>
                            <div class="card-body">

                                <table id="scroll-horizontal" class="table nowrap align-middle" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th width="1%">
                                                <input type="checkbox" id="selectAll">
                                            </th>
                                            <th width="1%">No</th>

                                            <th width="2%"> Name</th>
                                            <th width="5%">Image</th>
                                            <th width="1%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach ($Risk as $cat)
                                            <tr class="text-center">
                                                <td>
                                                    <input type="checkbox" class="rowCheckbox" value="{{ $cat->id }}">
                                                </td>
                                                <td>{{ $i + $Risk->perPage() * ($Risk->currentPage() - 1) }}
                                                </td>

                                                <td>{{ $cat->name ?? '' }}</td>
                                                <td class="text-center">
                                                    @if ($cat->image)
                                                        <img src="{{ asset('uploads/Risk') . '/' . $cat->image }}"
                                                            style="width: 50px;height: 50px;">
                                                    @else
                                                        <img src="{{ asset('assets/images/noimage.png') }}"
                                                            style="width: 50px;height: 50px;">
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="gap-2">
                                                        <a class="mx-1" title="Edit" href="#"
                                                            onclick="getEditData(<?= $cat->id ?>)" data-bs-toggle="modal"
                                                            data-bs-target="#showModal">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        <a class="" href="#" data-bs-toggle="modal"
                                                            title="Delete" data-bs-target="#deleteRecordModal"
                                                            onclick="setSingleDelete(<?= $cat->id ?>);">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $Risk->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Add Modal Start-->
                <div class="modal fade flip" id="AddModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel">Add Risk</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>
                            <form method="POST" action="{{ route('Risk.store') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Name
                                        <input type="text" class="form-control" name="name" placeholder="Enter Name"
                                            autocomplete="off" required>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Image
                                        <input type="file" class="form-control" name="image" placeholder="Enter Image"
                                            autocomplete="off" required>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <div class="hstack gap-2 justify-content-end">
                                        <button type="submit" class="btn btn-primary mx-2" id="add-btn">Submit</button>
                                        <button type="button" class="btn btn-primary mx-2"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--Add Modal End -->

                <!--Edit Modal Start-->
                <div class="modal fade flip" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel">Edit Risk</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>
                            <form method="POST" action="{{ route('Risk.update') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="Riskid" id="Riskid" value="">

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Name
                                        <input type="text" class="form-control" name="name" id="Editname"
                                            placeholder="Enter Name" value="" maxlength="100" autocomplete="off"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Image
                                        <input type="file" class="form-control" name="image" id="Editimage">
                                    </div>

                                    <div class="mb-3">
                                        <img id="oldImagePreview" src="" style="width:70px;height:70px;">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="hstack gap-2 justify-content-end">
                                        <button type="submit" class="btn btn-primary mx-2"
                                            id="add-btn">Update</button>
                                        <button type="button" class="btn btn-primary mx-2"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--Edit Modal End -->

                <!--Delete Modal Start -->
                {{-- <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-hidden="true">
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
                                    <form id="user-delete-form" method="POST" action="{{ route('Risk.delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="Riskid" id="deleteid" value="">

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <!--Delete modal End -->

                <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body text-center">
                                <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                    colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px">
                                </lord-icon>

                                <h4>Are you sure?</h4>
                                <p class="text-muted">You want to delete selected record(s)?</p>

                                <form id="delete-form" method="POST" action="{{ route('Risk.delete') }}">
                                    @csrf
                                    @method('DELETE')

                                    <!-- yaha ids store honge -->
                                    <input type="hidden" name="ids" id="deleteIds">

                                    <div class="d-flex gap-2 justify-content-center mt-4">
                                        <button type="submit" class="btn btn-danger">
                                            Yes, Delete It!
                                        </button>

                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')

    <script>
        function getEditData(id) {
            var url = "{{ route('Risk.edit', ':id') }}";
            url = url.replace(":id", id);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {

                    console.log(response);

                    if (response.status) {

                        $("#Riskid").val(response.data.id);
                        $("#Editname").val(response.data.name);

                        if (response.data.image) {
                            $("#oldImagePreview").attr("src", "/uploads/Risk/" + response.data.image);
                        } else {
                            $("#oldImagePreview").attr("src", "/assets/images/noimage.png");
                        }

                    }
                }
            });
        }
    </script>

    <script>
        // Select All
        $("#selectAll").click(function() {
            $(".rowCheckbox").prop('checked', $(this).prop('checked'));
        });

        // Single Delete
        function setSingleDelete(id) {
            $("#deleteIds").val(id);
        }

        // Bulk Delete
        // function setBulkDelete() {

        //     let selected = [];

        //     $(".rowCheckbox:checked").each(function() {
        //         selected.push($(this).val());
        //     });

        //     if (selected.length === 0) {
        //         alert("Please select at least one record.");
        //         event.stopPropagation(); // modal open hone se rokega
        //         return false;
        //     }

        //     $("#deleteIds").val(selected.join(','));
        // }

        function setBulkDelete() {

            let selected = [];

            $(".rowCheckbox:checked").each(function() {
                selected.push($(this).val());
            });

            if (selected.length === 0) {

                Swal.fire({
                    icon: 'warning',
                    title: 'No Record Selected',
                    text: 'Please select at least one record.',
                    confirmButtonColor: '#d33'
                });

                return false;
            }

            $("#deleteIds").val(selected.join(','));

            // Agar checkbox select hai tabhi modal open karo
            var myModal = new bootstrap.Modal(document.getElementById('deleteRecordModal'));
            myModal.show();
        }
    </script>

@endsection
