<form id="editorderverseFormparent" action="{{ route('admin.list.of.verse.order.parent', $listofverse->id) }}"
    method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="col-sm-12">
            <div class="server_side_error" role="alert"></div>
        </div>
        <div class="form-group row">
            <label for="" class="col-sm-3 col-form-label"> Title<span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" name="title" class="form-control" value="{{ $listofverse->title }}" required>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="col-sm-3 col-form-label"> Serial<span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" name="parent_serial" class="form-control"
                    value="{{ $listofverse->parent_serial }}" required>
                <input type="hidden" name="language" id="lang" value="{{ $listofverse->lang }}">
                <input type="hidden" name="listofverse_id" value="{{ $listofverse->id }}">
            </div>
        </div>



    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <button type="submit" id="editorderverseParentSubit" class="btn btn-primary ">Update</button>
        </div>
    </div>
</form>
