<!-- Modal -->
<div class="modal fade" id="createannouncementModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createannouncementForm" action="{{ route('admin.announcement.store') }}" method="post" enctype="multipart/form-data">
                @csrf 
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Announcement</h5>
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
                                    <label for="" class="col-sm-3 col-form-label"> Title</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="title" class="form-control" placeholder="Title">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Announcement <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <textarea name="announcement" class="tinymceText form-control"  cols="30" rows="8" required></textarea>
                                    </div>
                                </div>

                                {{-- <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> URL</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="url" class="form-control" placeholder="URL">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Start Date<span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="datetime-local" name="start_date" class="form-control" placeholder="Button Text" required>
                                    </div>
                                </div>

                            
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> End Date<span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="datetime-local" name="end_date" class="form-control" placeholder="Button Text" required>
                                    </div>
                                </div> --}}

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Status<span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select name="status" class="form-control" id="button_status">
                                            <option value="1">Active</option>
                                            <option value="2">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="d-block step_btn step_btn_1">
                        <button type="submit" id="createannouncementBtn" class="btn btn-primary " data-check-area="step_2">Add</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit modal  --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>
