<!-- Modal -->
<div class="modal fade" id="mycreateModalOpen" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createListOfVerseForm" action="{{ route('admin.list.of.verse.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create New Verse</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12">
                        <div class="server_side_error" role="alert"></div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Title<span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="title" class="form-control" placeholder="Title" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Sub Title<span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="sub_title" class="form-control" placeholder="Sub Title"
                                required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="">Select Language <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select name="language" class="form-control" id="language" required>
                                <option value="0" disabled selected>Select Language</option>
                                @foreach ($languages as $lang)
                                    <option value="{{ $lang->lang }}"
                                        @if ($lang->lang != 'ro') disabled @endif>
                                        @if ($lang->lang == 'de')
                                            Germana
                                        @elseif($lang->lang == 'hu')
                                            Maghiară
                                        @elseif($lang->lang == 'ro')
                                            Română
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="">Select Book <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select name="book" class="form-control" id="book" required>
                                <option value="0" disabled selected>Select Book</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="">Select Chapter <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select name="chapter" class="form-control" id="chapter" required>
                                <option value="0" disabled selected>Select Chapter <span
                                        class="text-danger">*</span></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="">Select Verse <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select name="verse" class="form-control" id="selectverse" required>
                                <option value="0" selected disabled>Select Verse</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Serial<span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="parent_serial" value="{{ $nextSerial ?? null }}"
                                class="form-control" placeholder="Serial" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="d-block step_btn step_btn_1">
                        <button type="submit" id="createListOfVerseSubmit" class="btn btn-primary "
                            data-check-area="step_2">Add</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="AddNewModalOpen" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>
<div class="modal fade" id="OrderModalOpen" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>


{{-- edit modal  --}}
<div class="modal fade" id="editListOfVerseModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>
