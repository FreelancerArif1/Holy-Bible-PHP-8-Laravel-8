<form id="translateVerseForm" action="{{ route('admin.translate.update', $verse->id)}}" method="post" enctype="multipart/form-data">
    @csrf 

    <input type="hidden" name="verse_id" value="{{ $verse->id }}" hidden>
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Translate Verse</h5>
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
                    
                    
                        @if($old)
                            <div class="form-group row">
                                <label for="" class="col-sm-3 col-form-label">Old Testament</label>
                                <div class="col-sm-9">
                                    {{-- <textarea name="new_verse" class="tinymceText form-control"  cols="30" rows="4" required></textarea> --}}
                                    <div class="form-control">
                                        {!! $old !!}
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($new)
                            <div class="form-group row">
                                <label for="" class="col-sm-3 col-form-label">New Testament</label>
                                <div class="col-sm-9">
                                    {{-- <textarea name="new_verse" class="tinymceText form-control"  cols="30" rows="4" required></textarea> --}}
                                    <div class="form-control">
                                        {!! $new !!}
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                    


                        @if(!$old)
                            <div class="form-group row">
                                <label for="" class="col-sm-3 col-form-label">Old Testament</label>
                                <div class="col-sm-9">
                                    <textarea name="old" class="tinymceText form-control"  cols="30" rows="4" required></textarea>
                                </div>
                            </div>
                        @endif
                        @if(!$new)
                            <div class="form-group row">
                                <label for="" class="col-sm-3 col-form-label">New Testament</label>
                                <div class="col-sm-9">
                                    <textarea name="new" class="tinymceText form-control"  cols="30" rows="4" required></textarea>
                                </div>
                            </div>
                        @endif


                    

                    @if(Auth::user()->role == 11)
                        <div class="form-group row">
                            <label for="" class="col-sm-3 col-form-label">Privilege User Password</label>
                            <div class="col-sm-9">
                                <input type="text" name="privilege_password" class="form-control" placeholder="Privilege User Password" required>
                                <div class="passworderror" style="display: none;color:#f00;"></div>
                            </div>
                        </div>
                    @endif


                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a type="button" class="modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="submit" id="translateVerseSubmit" class="btn btn-primary " data-check-area="modal-body">Update</button>
    </div>
</form>

