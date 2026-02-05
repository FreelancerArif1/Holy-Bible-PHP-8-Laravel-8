@extends('backend.layout.app')
@section('title', ' Theme | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')
    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0"> Theme List</h5>
                        </div>
                        @if (Helper::hasRight('theme.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#createButtonThemeModal"><i
                                    class="fa-solid fa-plus"></i> Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered buttonthemeDatatable" id="dataTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Primary color</th>
                            <th>Menu Box Background Color</th>
                            <th>Menu Box Main Title Text Color</th>
                            <th>Button Text Color</th>
                            <th>Font Family</th>
                            <th>Default?</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>


    </div>
    @include('backend.pages.buttontheme.modal')
    @push('footer')
        <script type="text/javascript">
            function getnews(date = null, title = null, status = null) {
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ url('admin/button-theme/get/list') }}",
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
                        [2, 'asc']
                    ],
                    columns: [

                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'primary_color',
                            name: 'primary_color'
                        },
                        {
                            data: 'box_background_color',
                            name: 'box_background_color'
                        },
                        {
                            data: 'box_text_color',
                            name: 'box_text_color'
                        },
                        {
                            data: 'button_text_color',
                            name: 'button_text_color'
                        },

                        {
                            data: 'font_family',
                            name: 'font_family'
                        },
                        {
                            data: 'default',
                            name: 'default'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            "className": "text-center"
                        },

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


            // $(document).on('click', '#filterBtn', function(e) {
            //     e.preventDefault();  
            //     let date = $('#filter_form #date').val();
            //     let title = $('#filter_form #title').val();
            //     let status = $('#filter_form #status').val();

            //     $('#dataTable').DataTable().destroy();
            //     getnews(date, title, status);
            // })

            $(document).on('click', '#createButtonThemeBtn', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#createButtonThemeModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#createButtonThemeBtn').prop('disabled', true);
                    // let descriptions = $('#descriptions').summernote('code');
                    let form = document.getElementById('createButtonThemeForm');
                    var formData = new FormData(form);
                    // formData.append('descriptions', descriptions);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#createButtonThemeForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#createButtonThemeBtn').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            getnews();
                            $('#createButtonThemeModal').modal('hide');
                        },
                        error: function(xhr) {
                            $('#createButtonThemeBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#createButtonThemeForm .server_side_error').empty();
                            $('#createButtonThemeForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            })

            $(document).on('click', '.edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{ url('/admin/button-theme/edit/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editModal .modal-content').html(data);
                        $('#editModal').modal('show');
                        initSummerNote();
                    }
                })
            });

            $(document).on('click', '.make_default', function(e) {
                e.preventDefault();
                let id = $(this).val();
                $.ajax({
                    url: "{{ url('/admin/button-theme/change-default/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        if (data == '1') {
                            $.toast({
                                heading: 'Success',
                                text: 'This theme is dfault now.',
                                position: 'top-center',
                                icon: 'success'
                            });
                            window.location.reload();
                        } else {
                            $.toast({
                                heading: 'Error',
                                text: 'Something went wrong.',
                                position: 'top-center',
                                icon: 'error'
                            });
                        }
                    }
                })
            });



            $(document).on('click', '#editButtonThemeBtnSubmit', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#editButtonThemeBtnSubmit').prop('disabled', true);
                    // let descriptions = $('#edit_descriptions').summernote('code');
                    let form = document.getElementById('editButtonThemeForm');
                    var formData = new FormData(form);
                    // formData.append('descriptions', descriptions);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editButtonThemeForm').attr('action'),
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
                            $('#editButtonThemeBtnSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editButtonThemeForm .server_side_error').empty();
                            $('#editButtonThemeForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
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
                            url: "{{ url('/admin/button-theme/delete/') }}/" + id,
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
