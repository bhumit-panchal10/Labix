@extends('layouts.app')
@section('title', 'Test Master List')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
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
                                <h5 class="card-title mb-0">Test Master List</h5>
                                <a data-bs-toggle="modal" data-bs-target="#AddModal" class="btn btn-sm btn-primary">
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
                                            <th width="5%">Amount</th>
                                            <th width="1%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @foreach ($TestMaster as $Test)
                                            <tr class="text-center">
                                                <td>{{ $i + $TestMaster->perPage() * ($TestMaster->currentPage() - 1) }}
                                                </td>
                                                <td>{{ $Test->name ?? '' }}</td>
                                                <td>{{ $Test->title ?? '' }}</td>
                                                <td>{{ $Test->amount ?? '' }}</td>
                                                <td>
                                                    <div class="gap-2">
                                                        <a class="mx-1" title="Edit" href="#"
                                                            onclick="getEditData(<?= $Test->id ?>)" data-bs-toggle="modal"
                                                            data-bs-target="#showModal">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        <a class="" href="#" data-bs-toggle="modal"
                                                            title="Delete" data-bs-target="#deleteRecordModal"
                                                            onclick="deleteData(<?= $Test->id ?>);">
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
                                    {{ $TestMaster->links() }}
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
                                <h5 class="modal-title" id="exampleModalLabel">Add Package Master</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>
                            <form method="POST" action="{{ route('TestMaster.store') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Name
                                        <input type="text" class="form-control" name="name" placeholder="Enter Name"
                                            autocomplete="off" required>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Title
                                        <input type="text" class="form-control" name="title" placeholder="Enter Title"
                                            autocomplete="off" required>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Specialty
                                        <select name="specialty[]" id="specialty" class="form-control checkbox-select"
                                            multiple required>
                                            @foreach ($Specialty as $spec)
                                                <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Habit
                                        <select name="Habit[]" id="habit" class="form-control checkbox-select" multiple
                                            required>
                                            @foreach ($Habit as $Hab)
                                                <option value="{{ $Hab->id }}">{{ $Hab->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Symptom
                                        <select name="Symptom[]" class="form-control checkbox-select" multiple>
                                            @foreach ($Symptom as $Symp)
                                                <option value="{{ $Symp->id }}">{{ $Symp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Risk
                                        <select name="Risk[]" class="form-control checkbox-select" multiple>
                                            @foreach ($Risk as $Ris)
                                                <option value="{{ $Ris->id }}">{{ $Ris->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Amount
                                        <input type="text" class="form-control" name="amount"
                                            placeholder="Enter Amount" autocomplete="off"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="hstack gap-2 justify-content-end">
                                        <button type="submit" class="btn btn-primary mx-2"
                                            id="add-btn">Submit</button>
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
                                <h5 class="modal-title" id="exampleModalLabel">Edit Test Master</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>
                            <form method="POST" action="{{ route('TestMaster.update') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="testid" id="testid" value="">

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Name
                                        <input type="text" class="form-control" name="name" id="Editname"
                                            placeholder="Enter Name" value="" maxlength="100" autocomplete="off"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Title
                                        <input type="text" class="form-control" name="title" id="EditTitle"
                                            placeholder="Enter Title" maxlength="100" autocomplete="off" required>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Specialty
                                        <select name="specialty[]" id="EditSpecialty"
                                            class="form-control checkbox-select" multiple required>

                                            @foreach ($Specialty as $spec)
                                                <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Habit
                                        <select name="Habit[]" id="EditHabit" class="form-control checkbox-select"
                                            multiple required>

                                            @foreach ($Habit as $Hab)
                                                <option value="{{ $Hab->id }}">{{ $Hab->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Symptom
                                        <select name="Symptom[]" id="EditSymptom" class="form-control checkbox-select"
                                            multiple>
                                            @foreach ($Symptom as $Symp)
                                                <option value="{{ $Symp->id }}">{{ $Symp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Risk
                                        <select name="Risk[]" id="EditRisk" class="form-control checkbox-select"
                                            multiple>
                                            @foreach ($Risk as $Ris)
                                                <option value="{{ $Ris->id }}">{{ $Ris->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Amount
                                        <input type="text" class="form-control" name="amount" id="Editamount"
                                            placeholder="Enter Amount" maxlength="100" autocomplete="off" required>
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
                                        action="{{ route('TestMaster.delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="testid" id="deleteid" value="">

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
        // Store all Choices instances here
        let choicesInstances = {};

        document.addEventListener('DOMContentLoaded', function() {

            // Initialize Choices only once for all multi-selects
            document.querySelectorAll('.checkbox-select').forEach(function(el) {

                choicesInstances[el.id] = new Choices(el, {
                    removeItemButton: true,
                    searchEnabled: true,
                    shouldSort: false,
                    itemSelectText: ''
                });

            });

        });


        function getEditData(id) {

            var url = "{{ route('TestMaster.edit', ':id') }}";
            url = url.replace(":id", id);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {

                    data = typeof data === 'string' ? JSON.parse(data) : data;

                    // Basic fields
                    $("#testid").val(data.id);
                    $("#Editname").val(data.name);
                    $("#EditTitle").val(data.title);
                    $("#Editamount").val(data.amount);

                    // Clear previous selections
                    choicesInstances['EditSpecialty'].removeActiveItems();
                    choicesInstances['EditHabit'].removeActiveItems();
                    choicesInstances['EditSymptom'].removeActiveItems();
                    choicesInstances['EditRisk'].removeActiveItems();

                    // Set selected values
                    if (data.Specialty_id)
                        choicesInstances['EditSpecialty'].setChoiceByValue(data.Specialty_id);

                    if (data.Habit_id)
                        choicesInstances['EditHabit'].setChoiceByValue(data.Habit_id);

                    if (data.Symptom_id)
                        choicesInstances['EditSymptom'].setChoiceByValue(data.Symptom_id);

                    if (data.Risk_id)
                        choicesInstances['EditRisk'].setChoiceByValue(data.Risk_id);

                }
            });
        }


        function deleteData(id) {
            $("#deleteid").val(id);
        }
    </script>
@endsection
