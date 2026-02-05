<form id="editTagForm" action="{{ route('admin.tag.update', $tag->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Tag</h5>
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
                        <label for="" class="col-sm-3 col-form-label">Select Theme <span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="theme_id" class="form-control" required>
                                @foreach ($themse as $theme)
                                    <option @if ($tag->theme_id == $theme->id) selected @else disabled @endif
                                        value="{{ $theme->id }}">{{ $theme->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Tag</label>
                        <div class="col-sm-9">
                            <input type="text" name="tag" readonly value="{{ '<' . $tag->tag . '>' }}"
                                class="form-control">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Font Family</label>
                        <div class="col-sm-9">
                            <select name="font_family" class="form-control" id="font_family">
                                <option value="">None</option>
                                <option value="Young Serif" @if ($tag->font_family == 'Young Serif') selected @endif>Young
                                    Serif</option>
                                <option value="Poppins" @if ($tag->font_family == 'Poppins') selected @endif>Poppins
                                </option>
                                <option value="Playfair Display" @if ($tag->font_family == 'Playfair Display') selected @endif>
                                    Playfair Display</option>
                            </select>

                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Font Color </label>
                        <div class="col-sm-9">
                            <input type="color" name="font_color" value="{{ $tag->font_color }}" title="Font Color">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Font Style</label>
                        <div class="col-sm-9">
                            <select name="font_style" class="form-control" id="font_style">
                                <option value="">None</option>
                                <option value="italic" @if ($tag->font_style == 'italic') selected @endif>italic</option>
                                <option value="bold" @if ($tag->bold == 'italic') selected @endif>bold</option>
                                <option value="underline" @if ($tag->font_style == 'underline') selected @endif>underline
                                </option>
                            </select>
                        </div>
                    </div>


                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Before</label>
                        <div class="col-sm-9">
                            <input type="text" name="before_bracket" value="{{ $tag->before_bracket }}"
                                class="form-control">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">After</label>
                        <div class="col-sm-9">
                            <input type="text" name="after_bracket" value="{{ $tag->after_bracket }}"
                                class="form-control">
                        </div>
                    </div>

                    {{-- <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Status<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="status" class="form-control" id="button_status">
                                <option value="1">Active</option>
                                <option value="2">Inactive</option>
                            </select>
                        </div>
                    </div> --}}

                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <button type="submit" id="editTagSubmit" class="btn btn-primary " data-check-area="step_2">Update</button>
        </div>
    </div>
</form>
