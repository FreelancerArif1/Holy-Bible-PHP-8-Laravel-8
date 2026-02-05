<form id="editVerseForm" action="{{ route('admin.update.verse', $verse->id) }}" method="post"
    enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="verse_id" id="editng_verse_id" value="{{ $verse->id }}" hidden>
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Verse</h5>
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
                    <div class="form-group row m-0">
                        <label for="" class="col-sm-3 col-form-label">Current Verse</label>
                        <div class="col-sm-9 text-left currentverse m-0 pt-0 pb-0">
                            <span class="before_text">{!! preg_replace(
                                '/<p>([^<]*)<p class=/',
                                '<p>$1</p><p class=',
                                preg_replace('/<\/p>\s*<\/p>/', '</p>', $verse->text),
                            ) !!}
                            </span>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-3 col-form-label">New Verse</label>
                        <div class="col-sm-9">
                            <textarea name="new_verse" class="tinymceText form-control" id="tinymceText" cols="30" rows="4" required>
                                {!! preg_replace(
                                    '/<p>([^<]*)<p class=/',
                                    '<p>$1</p><p class=',
                                    preg_replace('/<\/p>\s*<\/p>/', '</p>', $verse->text),
                                ) !!}

                            </textarea>
                        </div>
                    </div>
                    @if (Auth::user()->role == 11)
                        <div class="form-group row">
                            <label for="" class="col-sm-3 col-form-label">Privilege User Password</label>
                            <div class="col-sm-9">
                                <input type="password" name="privilege_password" class="form-control rememberpass"
                                    placeholder="Privilege User Password" required>
                                <div class="passworderror" style="display: none;color:#f00;"></div>
                                <div class="checkobx">
                                    <input type="checkbox" name="remember" class="remember3"> <span>Remeber Me </span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a type="button" class="modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="submit" id="updateVerseFormBtn" class="btn btn-primary "
            data-check-area="modal-body">Update</button>
    </div>
</form>
