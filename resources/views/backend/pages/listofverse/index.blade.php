@extends('backend.layout.app')
@section('title', 'List of verse | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')

    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">List of verse </h5>
                        </div>
                        @if (Helper::hasRight('list-of-verses.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#mycreateModalOpen"><i class="fa-solid fa-plus"></i>
                                Create List</button>
                        @endif
                    </div>
                </div>
            </div>

            @foreach ($events as $event)
                <div class="row" style="margin: 0;border-bottom: 1px solid #c9c9c9;">
                    <div class="col-md-2 text-center d-flex justify-content-center align-items-center mobiledate">
                        <span title="Delete full verse">{{ $event->title }}
                            <br>
                            <i style="color: #0082ec;
    font-size: 12px;
    margin-left: 4px;
    background: #d5d5d5;
    padding: 3px;
    cursor: pointer;"
                                class="fa fa-pencil list_of_verse_edit_btn" data-id="{{ $event->id }}"
                                aria-hidden="true"></i>
                            <i style="color: #cb1717;    font-size: 12px;
    margin-left: 0px;
    background: #d5d5d5;
    padding: 3px;
    cursor: pointer;"
                                class="fa fa-trash list_of_verse_delete_btn" data-slug="{{ $event->slug }}"
                                aria-hidden="true"></i>


                        </span>

                    </div>
                    <div class="col-md-10 verslistchunk">
                        <ul>
                            @php
                                $items = \DB::table('listofverse')
                                    ->where('slug', $event->slug)
                                    ->orderBy('serial', 'asc')
                                    ->get();
                                $serial = [];
                            @endphp
                            @foreach ($items as $item)
                                <li>
                                    <div class="rightverse">
                                        <b>{{ $item->sub_title }} </b>
                                        @if (Helper::hasRight('list-of-verses.delete'))
                                            <a class="delete_btn" data-id="{{ $item->id }}" href="#"
                                                title="Delete this verse"><i
                                                    style="color: #cb1717;font-size:16px;margin-left:15px;float: right;"
                                                    class="fa fa-trash" aria-hidden="true"></i></a>
                                            <a class="edit_verse" data-id="{{ $item->id }}" href="#"
                                                title="Edit this verse"><i
                                                    style="color: #0082ec;font-size:16px;margin-left:15px;float: right;"
                                                    class="fa fa-pencil" aria-hidden="true"></i></a>
                                        @endif
                                        <br>
                                        <p style="margin: 0px;"> {{ strip_tags($item->text) }} </p>
                                    </div>
                                    @php
                                        $serial[] = $item->serial;
                                    @endphp
                                </li>
                            @endforeach

                            @if (Helper::hasRight('list-of-verses.create'))
                                <button type="button" class="btn btn-info text-white btn-create-user add_new_form_btn"
                                    data-ids="{{ implode(',', $serial) }}" data-slug="{{ $item->slug }}"
                                    style="margin: 5px 0px; float: right; padding: 5px 8px;"><i class="fa-solid fa-plus">
                                    </i> Add New</button>
                            @endif
                        </ul>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
    @include('backend.pages.listofverse.modal')
    @push('footer')
        <script type="text/javascript">
            $(document).on('change', '#book', function() {
                $book = $(this).find('option:selected').val();
                $.ajax({
                    url: '/admin/books/get-chapters-by-book',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        book: $book
                    },
                    success: function(data) {
                        $('#chapter').empty();
                        $('#chapter2').empty();
                        $('#chapter').append(data.html);
                        $('#chapter2').append(data.html);

                        //console.log(data.html);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

            });
            $(document).on('change', '#language', function() {
                $language = $(this).find('option:selected').val();
                $.ajax({
                    url: '/admin/books/get-book-by-language',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        language: $language
                    },
                    success: function(data) {
                        $('#book').empty();
                        $('#book').append(data.html);

                        // console.log('books=', data.books);
                        // console.log('Total=', data.Total);

                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

            });
            $(document).on('click', '#versefilterBtn', function() {
                $book = $('#book').find('option:selected').val();
                $chapter = $('#chapter').find('option:selected').val();
                $language = $('#language').find('option:selected').val();
                $testament = $('#testament').find('option:selected').val();

                if (!$book || $book < 1 || !$chapter || $chapter < 1 || !$language || $language < 1) {
                    //alert('Select Book and chapter');
                    $.toast({
                        heading: 'Error',
                        text: 'Select Languade, Book and chapter',
                        position: 'top-center',
                        icon: 'error'
                    });
                } else {
                    $('#verselist').empty();
                    $.ajax({
                        url: '/admin/books/get-verse-by-filter',
                        type: 'GET',
                        dataType: 'html',
                        data: {
                            book: $book,
                            chapter: $chapter,
                            language: $language,
                            testament: $testament,
                        },
                        success: function(data) {
                            $('#verselist').empty();
                            $('#verselist').html(data);
                            const windowWidth = window.innerWidth;
                            if (windowWidth < 992) {
                                $('#verselistshow').show();
                                window.location = "/admin/books#verselistshow";
                            } else {
                                $('#verselistshow').hide();
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });



            $(document).on('click', '#editorderverseParentSubit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#mycreateModalOpen .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#editorderverseParentSubit').prop('disabled', true);
                    let form = document.getElementById('editorderverseFormparent');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editorderverseFormparent').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#editorderverseParentSubit').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();

                            $('#mycreateModalOpen, modal').modal('hide');
                            location.reload();
                        },
                        error: function(xhr) {
                            $('#editorderverseParentSubit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editorderverseFormparent .server_side_error').empty();
                            if (errorMessage) {
                                $('#editorderverseFormparent .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + errorMessage +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );

                            } else {
                                $('#editorderverseFormparent .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + xhr.responseJSON
                                    .message +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            }


                        },
                    })
                }
            });



            $(document).on('click', '#createListOfVerseSubmit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#mycreateModalOpen .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#createListOfVerseSubmit').prop('disabled', true);
                    let form = document.getElementById('createListOfVerseForm');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#createListOfVerseForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#createListOfVerseSubmit').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();

                            $('#mycreateModalOpen, modal').modal('hide');
                            location.reload();
                        },
                        error: function(xhr) {
                            $('#createListOfVerseSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#createListOfVerseForm .server_side_error').empty();
                            if (errorMessage) {
                                $('#createListOfVerseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + errorMessage +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );

                            } else {
                                $('#createListOfVerseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + xhr.responseJSON
                                    .message +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            }


                        },
                    })
                }
            });
            $(document).on('click', '#AaddNewListOfVerseSubmit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#AddNewModalOpen .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#AaddNewListOfVerseSubmit').prop('disabled', true);
                    let form = document.getElementById('AddNewListOfVerseForm');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#AddNewListOfVerseForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#AaddNewListOfVerseSubmit').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();

                            $('#AddNewModalOpen, modal').modal('hide');
                            location.reload();
                        },
                        error: function(xhr) {
                            $('#AaddNewListOfVerseSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#AddNewListOfVerseForm .server_side_error').empty();
                            if (errorMessage) {
                                $('#AddNewListOfVerseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + errorMessage +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            } else {
                                $('#AddNewListOfVerseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + xhr
                                    .responseJSON
                                    .message +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            }
                        },
                    })
                }
            });
            $(document).on('click', '#editorderverse', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#OrderModalOpen .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#editorderverse').prop('disabled', true);
                    let form = document.getElementById('editorderverseForm');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editorderverseForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#editorderverse').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();

                            $('#OrderModalOpen, modal').modal('hide');
                            location.reload();
                        },
                        error: function(xhr) {
                            $('#editorderverse').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editorderverseForm .server_side_error').empty();
                            $('#editorderverseForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            });

            $(document).on('click', '.add_new_form_btn', function(e) {
                e.preventDefault();
                // let slug = $(this).attr('data-slug');
                let slug = $(this).data('slug');
                let ids = $(this).data('ids');



                $.ajax({
                    url: "{{ url('/admin/list-of-verse/slug/') }}/" + slug,
                    type: "GET",
                    data: {
                        slug: slug,
                        ids: ids,
                    },
                    dataType: "html",
                    success: function(data) {
                        $('#AddNewModalOpen .modal-content').html(data);
                        $('#AddNewModalOpen').modal('show');
                        initSummerNote();
                    }
                })
            });
            $(document).on('click', '.edit_verse', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{ url('/admin/list-of-verse/edit/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#OrderModalOpen .modal-content').html(data);
                        $('#OrderModalOpen').modal('show');
                        initSummerNote();
                    }
                })
            });

            $(document).on('click', '.list_of_verse_edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{ url('/admin/list-of-verse/edit/parent/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#OrderModalOpen .modal-content').html(data);
                        $('#OrderModalOpen').modal('show');
                        initSummerNote();
                    }
                })
            });


            $(document).on('click', '.delete_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('/admin/list-of-verse/delete/') }}/" + id,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (data.success) {
                                    $.toast({
                                        heading: 'Success',
                                        text: data.success,
                                        position: 'top-center',
                                        icon: 'success'
                                    });
                                    location.reload();
                                } else {
                                    $.toast({
                                        heading: 'Error',
                                        text: data.error,
                                        position: 'top-center',
                                        icon: 'error'
                                    })
                                }
                                $('#dataTable').DataTable().destroy();

                            }
                        })

                    }
                })
            });

            $(document).on('click', '.list_of_verse_delete_btn', function(e) {
                e.preventDefault();
                let slug = $(this).attr('data-slug');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.full.list.of.verse.delete', ':slug') }}".replace(
                                ':slug', slug),
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (data.success) {
                                    $.toast({
                                        heading: 'Success',
                                        text: data.success,
                                        position: 'top-center',
                                        icon: 'success'
                                    });
                                    location.reload();
                                } else {
                                    $.toast({
                                        heading: 'Error',
                                        text: data.error,
                                        position: 'top-center',
                                        icon: 'error'
                                    })
                                }
                                $('#dataTable').DataTable().destroy();

                            }
                        })

                    }
                })
            });


            $(document).on('change', '#chapter', function() {
                $book = $('#book').find('option:selected').val();
                $chapter = $('#chapter').find('option:selected').val();
                $language = $('#language').find('option:selected').val();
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
                        $('#selectverse').empty();
                        $('#selectverse').append(data.html);
                        // console.log(data);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

            });


            // $(document).ready(function() {
            // $('select').material_select();
            // });
        </script>
    @endpush
@endsection
