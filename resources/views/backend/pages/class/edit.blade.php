<form id="editClassForm" action="{{ route('admin.class.update', $classlist->id) }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Class</h5>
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
                                    <option @if ($classlist->theme_id == $theme->id) selected @else disabled @endif
                                        value="{{ $theme->id }}">{{ $theme->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Class Name<span
                                class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" readonly name="class_name" class="form-control"
                                value="{{ $classlist->class_name }}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Font Family</label>
                        <div class="col-sm-9">
                            <select name="font_family" class="form-control" id="font_family">
                                <option value="">None</option>
                                <option value="Young Serif" @if ($classlist->font_family == 'Young Serif') selected @endif>Young
                                    Serif</option>
                                <option value="Poppins" @if ($classlist->font_family == 'Poppins') selected @endif>Poppins
                                </option>
                                <option value="Playfair Display" @if ($classlist->font_family == 'Playfair Display') selected @endif>
                                    Playfair Display</option>
                                <option @if ($classlist->font_family == 'EB Garamond') selected @endif value="EB Garamond">EB
                                    Garamond</option>
                                <option @if ($classlist->font_family == 'Crimson Text') selected @endif value="Crimson Text">Crimson
                                    Text</option>
                                <option @if ($classlist->font_family == 'Literata') selected @endif value="Literata">Literata
                                </option>
                                <option @if ($classlist->font_family == 'Noto Serif') selected @endif value="Noto Serif">Noto Serif
                                </option>
                                <option @if ($classlist->font_family == 'Merriweather') selected @endif value="Merriweather">
                                    Merriweather</option>
                                <option @if ($classlist->font_family == 'Lora') selected @endif value="Lora">Lora</option>
                                <option @if ($classlist->font_family == 'Source Serif Pro') selected @endif value="Source Serif Pro">
                                    Source Serif Pro</option>
                            </select>

                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Font Color </label>
                        <div class="col-sm-9">
                            <input type="color" name="font_color" value="{{ $classlist->font_color }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label"> Font Style</label>
                        <div class="col-sm-9">
                            <select name="font_style" class="form-control" id="font_style">
                                <option value="">None</option>
                                <option value="italic" @if ($classlist->font_style == 'italic') selected @endif>italic
                                </option>
                                <option value="bold" @if ($classlist->bold == 'italic') selected @endif>bold</option>
                                <option value="underline" @if ($classlist->font_style == 'underline') selected @endif>underline
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Before</label>
                        <div class="col-sm-9">
                            <input type="text" name="before_bracket" value="{{ $classlist->before_bracket }}"
                                class="form-control" placeholder="Before">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">After</label>
                        <div class="col-sm-9">
                            <input type="text" name="after_bracket" value="{{ $classlist->after_bracket }}"
                                class="form-control" placeholder="After">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">Font weight</label>
                        <div class="col-sm-9">
                            <select name="font_weight" class="form-control" id="font_weight">
                                <option @if ($classlist->font_weight == 400) selected @endif value="400">400</option>
                                <option @if ($classlist->font_weight == 500) selected @endif value="500">500</option>
                                <option @if ($classlist->font_weight == 600) selected @endif value="600">600</option>
                                <option @if ($classlist->font_weight == 700) selected @endif value="700">700</option>
                                <option @if ($classlist->font_weight == 800) selected @endif value="800">800</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <button type="submit" id="editClassSubmit" class="btn btn-primary "
                data-check-area="step_2">Update</button>
        </div>
    </div>
</form>
