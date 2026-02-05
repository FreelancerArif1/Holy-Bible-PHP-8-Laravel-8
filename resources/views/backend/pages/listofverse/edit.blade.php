<form id="AddNewListOfVerseForm" action="{{ route('admin.list.of.verse.new') }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Verse</h5>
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
                <input type="text" name="title" class="form-control" readonly value="{{ $listofverse->title }}"
                    required>
                <input type="hidden" name="language" id="lang" value="{{ $listofverse->lang }}">
                <input type="hidden" name="slug" value="{{ $listofverse->slug }}">
                <input type="hidden" name="listofverse_id" value="{{ $listofverse->id }}">
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="col-sm-3 col-form-label">Sub Title<span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" name="sub_title" class="form-control" placeholder="Sub Title" required>
            </div>
        </div>


        <div class="form-group row">
            <div class="col-md-3">
                <label for="">Select Book <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-9">
                <select name="book" class="form-control" id="book2" required>
                    <option value="0" disabled selected>Select Book</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->book }}">{{ $book->book }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-3">
                <label for="">Select Chapter <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-9">
                <select name="chapter" class="form-control" id="chapter2" required>
                    <option value="0" disabled selected>Select Chapter <span class="text-danger">*</span></option>
                </select>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-md-3">
                <label for="">Select Verse <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-9">
                <select name="verse" class="form-control" id="selectverse2" required>
                    <option value="0" selected disabled>Select Verse</option>
                </select>
            </div>
        </div>
        <div class="form-group row">

            <p></p>
            <label for="" class="col-sm-3 col-form-label"> Serial<span class="text-danger">*</span></label>
            <div class="col-sm-9">
                {{-- <p style="color:#bb6002;">Used serial: ({{ $ids ?? null }})</p> --}}
                <input type="text" name="serial" class="form-control" value="{{ $next ?? null }}" required>
                <input type="hidden" name="parent_serial" value="{{ $listofverse->parent_serial }}">
            </div>
        </div>


    </div>
    <div class="modal-footer">
        <div class="d-block step_btn step_btn_1">
            <button type="submit" id="AaddNewListOfVerseSubmit" class="btn btn-primary ">Add New</button>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(document).on('change', '#book2', function() {
        $book = $(this).find('option:selected').val();
        $.ajax({
            url: '/admin/books/get-chapters-by-book',
            type: 'GET',
            dataType: 'json',
            data: {
                book: $book
            },
            success: function(data) {
                $('#chapter2').empty();
                $('#chapter2').append(data.html);
                //console.log(data.html);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });

    });


    $(document).on('change', '#chapter2', function() {
        $book = $('#book2').find('option:selected').val();
        $chapter = $('#chapter2').find('option:selected').val();
        $language = $('#lang').val();

        $.ajax({
            url: '/admin/list-of-verse/get-verse-for-list',
            type: 'GET',
            dataType: 'json',
            data: {
                book: $book,
                chapter: $chapter,
                language: $language,
            },
            success: function(data) {
                $('#selectverse2').empty();
                $('#selectverse2').append(data.html);
                // console.log(data);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });

    });
</script>
