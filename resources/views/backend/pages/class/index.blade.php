@extends('backend.layout.app')
@section('title', ' Class | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')
    <link href="{{ asset('assets/css/backend/custom.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/backend/class.css') }}" rel="stylesheet" />


    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0"> Class List</h5>
                        </div>
                        @if (Helper::hasRight('class.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#createClassModal"><i class="fa-solid fa-plus"></i>
                                Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered buttonthemeDatatable" id="dataTable">
                    <thead>
                        <tr>
                            <th>Class Name</th>
                            <th>Theme Name</th>

                            <th>Font Family</th>
                            <th>Font Color</th>
                            <th>Font Style</th>
                            <th>Font Weight</th>
                            <th>Before</th>
                            <th>After</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>


    </div>
    @include('backend.pages.class.modal')
    @push('footer')
        <script type="text/javascript">
            function getnews(date = null, title = null, status = null) {
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ url('admin/classes/get/list') }}",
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
                        [0, 'desc']
                    ],
                    columns: [

                        {
                            data: 'class_name',
                            name: 'class_name'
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
                            data: 'font_weight',
                            name: 'font_weight'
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

            $(document).on('click', '#createClassBtn', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#createClassModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#createClassBtn').prop('disabled', true);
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
                            $('#createClassBtn').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            getnews();
                            $('#createClassModal').modal('hide');
                        },
                        error: function(xhr) {
                            $('#createClassBtn').prop('disabled', false);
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
                    url: "{{ url('/admin/classes/edit/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editModal .modal-content').html(data);
                        $('#editModal').modal('show');
                        initSummerNote();
                    }
                })
            });

            $(document).on('click', '#editClassSubmit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#editClassSubmit').prop('disabled', true);
                    // let descriptions = $('#edit_descriptions').summernote('code');
                    let form = document.getElementById('editClassForm');
                    var formData = new FormData(form);
                    // formData.append('descriptions', descriptions);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editClassForm').attr('action'),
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

                            console.log('xhr=', xhr);
                            console.log('xhr.responseJSON=', xhr.responseJSON);
                            console.log('xhr.responseJSON.message=', xhr.responseJSON.message);
                            $('#editClassSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editClassForm .server_side_error').empty();
                            $('#editClassForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + xhr.responseJSON
                                .message +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );


                        },
                    })
                }
            })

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
                            url: "{{ url('/admin/classes/delete/') }}/" + id,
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
