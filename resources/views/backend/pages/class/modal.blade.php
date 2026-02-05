<!-- Modal -->
<div class="modal fade" id="createClassModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createClasseForm" action="{{ route('admin.class.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Class</h5>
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
                                                <option value="{{ $theme->id }}">{{ $theme->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Class Name<span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="class_name" class="form-control" placeholder="Title"
                                            required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Font Family</label>
                                    <div class="col-sm-9">
                                        <select name="font_family" class="form-control" id="font_family">
                                            <option value="">None</option>
                                            <option value="Young Serif">Young Serif</option>
                                            <option value="Poppins">Poppins</option>
                                            <option value="Playfair Display">Playfair Display</option>
                                            <option value="EB Garamond">EB Garamond</option>
                                            <option value="Crimson Text">Crimson Text</option>
                                            <option value="Literata">Literata</option>
                                            <option value="Noto Serif">Noto Serif</option>
                                            <option value="Merriweather">Merriweather</option>
                                            <option value="Lora">Lora</option>
                                            <option value="Source Serif Pro">Source Serif Pro</option>
                                        </select>

                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Font Color </label>
                                    <div class="col-sm-9">
                                        <input type="color" name="font_color" title="Font Color">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Font Style</label>
                                    <div class="col-sm-9">
                                        <select name="font_style" class="form-control" id="font_style">
                                            <option value="">None</option>
                                            <option value="italic">italic</option>
                                            <option value="bold">bold</option>
                                            <option value="underline">underline</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Before</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="before_bracket" class="form-control"
                                            placeholder="Before">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">After</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="after_bracket" class="form-control"
                                            placeholder="After">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Font weight</label>
                                    <div class="col-sm-9">
                                        <select name="font_weight" class="form-control" id="font_weight">
                                            <option value="400">400</option>
                                            <option value="500">500</option>
                                            <option value="600">600</option>
                                            <option value="700">700</option>
                                            <option value="800">800</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="d-block step_btn step_btn_1">
                        <button type="submit" id="createClassBtn" class="btn btn-primary "
                            data-check-area="step_2">Add</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- edit modal  --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>
