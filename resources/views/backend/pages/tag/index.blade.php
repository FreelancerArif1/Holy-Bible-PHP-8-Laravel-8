@extends('backend.layout.app')
@section('title', ' Tag | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')


    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Tag List</h5>
                        </div>
                        @if (Helper::hasRight('tag.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#createTagModal"><i class="fa-solid fa-plus"></i> Add
                                New</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>

                            <th>Tag</th>
                            <th>Theme</th>
                            <th>Font Family</th>
                            <th>Font Color</th>
                            <th>Font Style</th>
                            <th>Before</th>
                            <th>After</th>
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
    @include('backend.pages.tag.modal')
    @push('footer')
        <script type="text/javascript">
            function getnews(date = null, title = null, status = null) {
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ url('admin/tag/get/list') }}",
                        type: 'GET',
                        data: {
                            'date': date,
                            'title': title,
                            'status': status
                        },
                    },
                    aLengthMenu: [
                        [25, 50, 100, 500, 5000, -1],
                        [25, 50, 100, 500, 5000, "All"]
                    ],
                    iDisplayLength: 25,
                    "order": [
                        [1, 'desc']
                    ],
                    columns: [{
                            data: 'tag',
                            name: 'tag'
                        },
                        {
                            data: 'theme',
                            name: 'theme'
                        },

                        {
                            data: 'font_family',
                            name: 'font_family'
                        },
                        {
                            data: 'font_color',
                            name: 'font_color'
                        },
                        {
                            data: 'font_style',
                            name: 'font_style'
                        },
                        {
                            data: 'before_bracket',
                            name: 'before_bracket'
                        },
                        {
                            data: 'after_bracket',
                            name: 'after_bracket'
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
            $(document).on('click', '#createTagBtn', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#createTagModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#createTagBtn').prop('disabled', true);
                    // let descriptions = $('#descriptions').summernote('code');
                    let form = document.getElementById('createClasseForm');
                    var formData = new FormData(form);
                    // formData.append('descriptions', descriptions);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#createClasseForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#createTagBtn').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            getnews();
                            $('#createTagModal').modal('hide');
                        },
                        error: function(xhr) {
                            $('#createTagBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#createClasseForm .server_side_error').empty();
                            if (errorMessage) {
                                $('#createClasseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + errorMessage +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );

                            } else {
                                $('#createClasseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + xhr.responseJSON
                                    .message +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );

                            }
                        },
                    })
                }
            })


            $(document).on('click', '.edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{ url('/admin/tag/edit/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editModal .modal-content').html(data);
                        $('#editModal').modal('show');
                        initSummerNote();
                    }
                })
            });

            $(document).on('click', '#editTagSubmit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#editTagSubmit').text('Loading..');
                    $('#editTagSubmit').prop('disabled', true);
                    // let descriptions = $('#edit_descriptions').summernote('code');
                    let form = document.getElementById('editTagForm');
                    var formData = new FormData(form);
                    // formData.append('descriptions', descriptions);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editTagForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            getnews();
                            $('#editModal').modal('hide');
                        },
                        error: function(xhr) {
                            $('#editTagSubmit').text('Update');
                            $('#editTagSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editTagForm .server_side_error').empty();
                            $('#editTagForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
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
                            url: "{{ url('/admin/tag/delete/') }}/" + id,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (data.success) {
                                    $.toast({
                                        heading: 'Success',
                                        text: data.success,
                                        position: 'top-center',
                                        icon: 'success'
                                    })
                                } else {
                                    $.toast({
                                        heading: 'Error',
                                        text: data.error,
                                        position: 'top-center',
                                        icon: 'error'
                                    })
                                }
                                $('#dataTable').DataTable().destroy();
                                getnews();
                            }
                        })

                    }
                })
            })
        </script>
    @endpush
@endsection
