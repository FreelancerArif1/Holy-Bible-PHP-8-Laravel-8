<form id="editButtonThemeForm" action="{{ route('admin.button.theme.update', $buttontheme->id)}}" method="post" enctype="multipart/form-data">
    @csrf 
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Theme</h5>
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
                        <label for="" class="col-sm-3 col-form-label"> Title<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="title" value="{{ $buttontheme->title }}" class="form-control" placeholder="Title" required>
                        </div>
                    </div>
                    
                    {{-- <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Description <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <textarea name="description" class="form-control"  cols="30" rows="8" required>{!! $buttontheme->description !!}</textarea>
                        </div>
                    </div> --}}

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Background <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="color" name="background" value="{{ $buttontheme->background }}" title="Background" required>
                        </div>
                    </div>

                    {{-- <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Button Background <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="color" name="button_background" value="{{ $buttontheme->button_background }}" title="Background" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Button Text <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="button_text" value="{{ $buttontheme->button_text }}" class="form-control" placeholder="Button Text" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Button Text Color <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="color" name="button_text_color" value="{{ $buttontheme->button_text_color }}"  title="Button Text Color" required>
                        </div>
                    </div> --}}

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Border  Color <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="color" name="border_color" value="{{ $buttontheme->border_color }}"  title="Border Color" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Font Family<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            {{-- <input type="text" name="font_family" value="{{ $buttontheme->font_family }}"  class="form-control" placeholder="Font Family" required> --}}
                            <select name="font_family" class="form-control" id="font_family">
                                <option @if($buttontheme->font_family == 'Young Serif') selected @endif value="Young Serif">Young Serif</option>
                                <option @if($buttontheme->font_family == 'Poppins') selected  @endif value="Poppins">Poppins</option>
                                <option @if($buttontheme->font_family == 'Playfair Display') selected  @endif value="Playfair Display">Playfair Display</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Font Size<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="font_size" class="form-control" id="font_size">
                                <option @if($buttontheme->font_size == 10) selected @endif value="10">10 pixel</option>
                                <option @if($buttontheme->font_size == 11) selected @endif value="11">11 pixel</option>
                                <option @if($buttontheme->font_size == 12) selected @endif value="12">12 pixel</option>
                                <option @if($buttontheme->font_size == 13) selected @endif value="13">13 pixel</option>
                                <option @if($buttontheme->font_size == 14) selected @endif value="14">14 pixel</option>
                                <option @if($buttontheme->font_size == 15) selected @endif value="15">15 pixel</option>
                                <option @if($buttontheme->font_size == 16) selected @endif value="16">16 pixel</option>
                                <option @if($buttontheme->font_size == 17) selected @endif value="17">17 pixel</option>
                                <option @if($buttontheme->font_size == 18) selected @endif value="18">18 pixel</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Status<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="status" class="form-control" id="button_status">
                                <option @if($buttontheme->status == 1) selected @endif value="1">Active</option>
                                <option @if($buttontheme->status == 2) selected  @endif value="2">Inactive</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <button type="submit" id="editButtonThemeBtnSubmit" class="btn btn-primary " data-check-area="step_2">Update</button>
        </div>
    </div>
</form>