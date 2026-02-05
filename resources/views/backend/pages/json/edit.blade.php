<form id="editreportForm" action="{{ route('admin.json.update', $json->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update json</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="server_side_error" role="alert">
                </div>
            </div>
            <div class="col-sm-12 tab-content" id="v-pills-tabContent">
                <div class="step step_1 tab-pane fade show active">

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Title <span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="title" class="form-control" value="{{ $json->title }}"
                                required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Details <span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <textarea name="details" class="tinymceText form-control" cols="30" rows="8" required>{!! $json->details !!}</textarea>
                        </div>
                    </div>
                    {{--                                 
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Status<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="status" class="form-control" id="button_status">
                                <option @if ($json->status == 1) selected @endif value="1">Active</option>
                                <option @if ($json->status == 2) selected  @endif value="2">Inactive</option>
                            </select>
                        </div>
                    </div> --}}

                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <button type="submit" id="editreportBtnSubmit" class="btn btn-primary "
                data-check-area="step_2">Update</button>
        </div>
    </div>
</form>
