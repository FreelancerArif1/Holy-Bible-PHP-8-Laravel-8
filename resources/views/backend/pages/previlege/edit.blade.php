<form id="editForm" action="{{ route('previleges.update', $previlege->id) }}" method="PATCH" enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Password</h5>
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
                        <label for="" class="col-sm-3 col-form-label"> Password <span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="hidden" id="update_id" name="id" value="{{ $previlege->id }}">
                            <input type="text" name="password" class="form-control"
                                value="{{ $previlege->show_password }}" required>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <div id="editSubmitBtn" class="btn btn-primary " data-check-area="step_2">Update</div>
        </div>
    </div>
</form>
