<!-- Modal -->
<div class="modal fade" id="noteAddModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="addNoteForm" action="{{ route('admin.note.submit') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="verse_id" id="verse_id" hidden>
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Note</h5>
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
                                    <label for="" class="col-sm-3 col-form-label">Title</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="title" class="form-control" placeholder="Title">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-3 col-form-label">Note</label>
                                    <div class="col-sm-9">
                                        <textarea name="note" class="form-control" cols="30" rows="8" required></textarea>
                                    </div>
                                </div>

                                @if (Auth::user()->role == 11)
                                    <div class="form-group row">
                                        <label for="" class="col-sm-3 col-form-label">Privilege User
                                            Password</label>
                                        <div class="col-sm-9">
                                            <input type="password" name="privilege_password"
                                                class="form-control rememberpass" placeholder="Privilege User Password"
                                                required>
                                            <div class="passworderror" style="display: none;color:#f00;"></div>
                                            <div class="checkobx">
                                                <input type="checkbox" name="remember" class="remember3"> <span>Remeber
                                                    Me </span>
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
                    <button type="submit" id="addNoteFormBtn" class="btn btn-primary "
                        data-check-area="modal-body">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editVerseModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>


<div class="modal fade" id="translateVerseModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>



<div class="modal fade" id="uploadAudioModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="uploadAudioForm" action="{{ route('admin.audio.submit') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="verse_id" id="verse_id" hidden>
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Audio</h5>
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
                                    <label for="" class="col-sm-3 col-form-label">Audio</label>
                                    <div class="col-sm-9">
                                        <input type="file" name="audio" accept="audio/*" required>
                                    </div>
                                </div>
                                @if (Auth::user()->role == 11)
                                    <div class="form-group row">
                                        <label for="" class="col-sm-3 col-form-label">Privilege User
                                            Password</label>
                                        <div class="col-sm-9">
                                            <input type="password" name="privilege_password" class="form-control"
                                                placeholder="Privilege User Password" required>
                                            <div class="passworderror" style="display: none;color:#f00;"></div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-3 col-form-label">Remeber Me</label>
                                        <div class="col-sm-9">
                                            <input type="checkbox" name="remember" class="form-control remember2">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a type="button" class="modal__btn_space" data-bs-dismiss="modal">Close</a>
                    <button type="submit" id="uploadAudioBtnSubmit" class="btn btn-primary "
                        data-check-area="modal-body">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="bookmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Select Book</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <ul id="bookmodalcontent">
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a type="button" class="modal__btn_space" data-bs-dismiss="modal">Close</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="chapterModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Select Chapter</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <ul id="chaptermodalcontent">
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a type="button" class="modal__btn_space" data-bs-dismiss="modal">Close</a>
            </div>
        </div>
    </div>
</div>

<div class="verseModalopened modal fade" id="verseModal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Select Verse</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <ul id="versemodalcontent">
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a type="button" class="modal__btn_space" data-bs-dismiss="modal">Close</a>
            </div>
        </div>
    </div>
</div>
