@extends('backend.layout.app')
@section('title', 'Book Mark | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')



    
    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center"><h5 class="m-0"> Book Mark</h5></div>
                        @if (Helper::hasRight('bookmark.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn" data-bs-toggle="modal" data-bs-target="#bookMarkModalOpen"><i class="fa-solid fa-plus"></i> Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Language</th>
                            <th>Book</th>
                            <th>Chapter</th> 
                            <th>Verse</th>
                            <th>Update Date</th>
                            {{-- <th>Status</th> --}}
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    @include('backend.pages.bookmark.modal')
    @push('footer')
        <script type="text/javascript">
            function getnews(date = null, title = null, status = null){
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ url('admin/book-mark/get/list') }}",
                        type: 'GET',
                        data:{
                            'status': status
                        },
                    },
                    aLengthMenu: [
                        [25, 50, 100, 500, 5000, -1],
                        [25, 50, 100, 500, 5000, "All"]
                    ],
                    iDisplayLength: 25,
                    "order": [
                        [1, 'ASC']
                    ],
                    columns: [
                        
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'lang',
                            name: 'lang'
                        },
                        {
                            data: 'book',
                            name: 'book'
                        },

                        {
                            data: 'chapter',
                            name: 'chapter'
                        },
                        {
                            data: 'verse',
                            name: 'verse'
                        },
                        {
                            data: 'update_date',
                            name: 'update_date'
                        },
                        // {
                        //     data: 'status',
                        //     name: 'status',
                        //     "className": "text-center"
                        // },
        
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            "className": "text-center w-10"
                        },
                    ],
                    createdRow: function(row, data, dataIndex) {
                        $(row).css('font-size', '13px');
                    }
                });
            }
            getnews();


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
                        $('#chapter').append(data.html);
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
            $(document).on('click', '#bookMarkSubmit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#bookMarkModalOpen .'+$(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#bookMarkSubmit').prop('disabled', true);
                    let form = document.getElementById('bookMarkForm');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        url: $('#bookMarkForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
							$('#bookMarkSubmit').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                        
                            $('#bookMarkModalOpen, modal').modal('hide');
                            location.reload();
                        },
                        error: function (xhr) {
                            $('#bookMarkSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key,value) {
                                errorMessage +=(''+value+'<br>');
                            });
                            $('#bookMarkForm .server_side_error').empty();
                            $('#bookMarkForm .server_side_error').html('<div class="alert alert-danger" role="alert">'+errorMessage+'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        },
                    })
                }
            });
            $(document).on('click', '.edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{  url('/admin/button-theme/edit/') }}/"+id,
                    type: "GET",
                    dataType: "html",
                    success: function (data) {
                        $('#editListOfVerseModal .modal-content').html(data);
                        $('#editListOfVerseModal').modal('show');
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
                            url: "{{  url('/admin/book-mark/delete/') }}/"+id,
                            type: "GET",
                            dataType: "json",
                            success: function (data) {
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
