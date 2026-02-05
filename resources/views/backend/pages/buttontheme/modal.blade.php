<!-- Modal -->
<div class="modal fade" id="createButtonThemeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="createButtonThemeForm" action="{{ route('admin.button.theme.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Theme</h5>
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
                                    <label for="" class="col-sm-3 col-form-label"> Title<span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="title" class="form-control" placeholder="Title"
                                            required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Bible Background Color <span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="bible_background_color"
                                            title="Bible Background Color" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Bible Text Color <span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="bible_text_color" title="Bible Text Color "
                                            required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Primary Color <span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="primary_color" title="Primary Color" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Menu Box Background Color
                                        <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="box_background_color" title="Box Background Color"
                                            required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Menu Box Main Title Text Color
                                        <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="box_text_color" title="Box Text Color" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Button Text Color <span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="button_text_color" title="Button Text Color"
                                            required>
                                    </div>
                                </div>



                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Font Family<span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select name="font_family" class="form-control" id="font_family">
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
                                    <label for="" class="col-sm-3 col-form-label">Is Dark ?</label>
                                    <div class="col-sm-9">
                                        <input type="checkbox" class="is_dark" name="is_dark">
                                    </div>
                                </div>
                                <div class="form-group row darkable">
                                    <label for="" class="col-sm-3 col-form-label">Book Background
                                        Color <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="book_background_color" title="Box Text Color"
                                            required>
                                    </div>
                                </div>
                                <div class="form-group row darkable">
                                    <label for="" class="col-sm-3 col-form-label">Book Text Color <span
                                            class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="color" name="book_text_color" title="Button Text Color"
                                            required>
                                    </div>
                                </div>
                                @php

                                    $bookMap = [
                                        'Gen',
                                        'Ex',
                                        'Lev',
                                        'Num',
                                        'Deut',
                                        'Ios',
                                        'Jud',
                                        'Rut',
                                        '1Sam',
                                        '2Sam',
                                        '1Reg',
                                        '2Reg',
                                        '1Cron',
                                        '2Cron',
                                        'Ezra',
                                        'Neem',
                                        'Este',
                                        'Iov',
                                        'Ps',
                                        'Prov',
                                        'Ecle',
                                        'Cant',
                                        'Isaia',
                                        'Iere',
                                        'Plang',
                                        'Ezec',
                                        'Dan',
                                        'Osea',
                                        'Ioel',
                                        'Amos',
                                        'Obad',
                                        'Iona',
                                        'Mica',
                                        'Naum',
                                        'Haba',
                                        'Tefa',
                                        'Haga',
                                        'Zaha',
                                        'Male',
                                        'Mate',
                                        'Marcu',
                                        'Luca',
                                        'Ioan',
                                        'Fapte',
                                        'Roma',
                                        '1Cori',
                                        '2Cori',
                                        'Galat',
                                        'Efes',
                                        'Filip',
                                        'Colos',
                                        '1Tes',
                                        '2Tes',
                                        '1Tim',
                                        '2Tim',
                                        'Tit',
                                        'Film',
                                        'Evrei',
                                        'Iacov',
                                        '1Pet',
                                        '2Pet',
                                        '1Ioan',
                                        '2Ioan',
                                        '3Ioan',
                                        'Iuda',
                                        'Apoc',
                                    ];
                                @endphp
                                <div class="form-group row darkable">
                                    <label for="" class="col-sm-3 col-form-label">Book Colors</label>
                                    <div class="col-sm-9">
                                        <div class="row">
                                            @foreach ($bookMap as $book)
                                                <div class="col-sm-2"
                                                    style="text-align: center;border: 1px solid #ebebeb8c;">
                                                    <label
                                                        class="col-sm-12 col-form-label"><?= htmlspecialchars($book) ?></label>
                                                    <div class="col-sm-12">
                                                        <input type="color"
                                                            name="book_colors[<?= htmlspecialchars($book) ?>]">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>


                                {{-- <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Font Size<span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select name="font_size" class="form-control" id="font_size">
                                            <option value="10">10 pixel</option>
                                            <option value="11">11 pixel</option>
                                            <option value="12">12 pixel</option>
                                            <option value="13">13 pixel</option>
                                            <option value="14">14 pixel</option>
                                            <option value="15">15 pixel</option>
                                            <option value="16">16 pixel</option>
                                            <option value="17">17 pixel</option>
                                            <option value="18">18 pixel</option>
                                        </select>
                                    </div>
                                </div> --}}

                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label"> Status<span
                                            class="text-danger">*</span></label>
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
                        <button type="submit" id="createButtonThemeBtn" class="btn btn-primary "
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
<script>
    $(document).ready(function() {
        // On page load, check the checkbox state
        toggleDarkable();

        // On checkbox click
        $(document).on('change', '.is_dark', function() {
            toggleDarkable();
        });

        function toggleDarkable() {
            console.log('trogolin...');

            if ($('.is_dark').is(':checked')) {
                $('.darkable').show();
                console.log('checked..');

            } else {
                $('.darkable').hide();
                console.log('unchecked..');
            }
        }
    });
</script>
