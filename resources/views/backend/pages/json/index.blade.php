@extends('backend.layout.app')
@section('title', 'Json| ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')
    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Json List</h5>
                        </div>
                        @if (Helper::hasRight('json.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_modal_open"
                                data-bs-toggle="modal" data-bs-target="#create_modal"><i class="fa-solid fa-plus"></i>
                                Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered reportDatatable" id="dataTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Json</th>
                            <th>Last updated</th>
                            <th>Runnig ?</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.json.modal')
    @push('footer')
        <script type="text/javascript">
            function getnews(date = null, title = null, status = null) {
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ordering: false,
                    ajax: {
                        url: "{{ url('admin/json/get/list') }}",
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
                    // "order": [
                    //     [1, 'desc']
                    // ],
                    columns: [

                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'file',
                            name: 'file'
                        },
                        {
                            data: 'updated',
                            name: 'updated'
                        },
                        {
                            data: 'is_running',
                            name: 'is_running'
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

            $(document).on('click', '#creatJsonBtn', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#create_modal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#creatJsonBtn').prop('disabled', true);
                    // let descriptions = $('#descriptions').summernote('code');
                    let form = document.getElementById('create_form');
                    var formData = new FormData(form);
                    // formData.append('descriptions', descriptions);
                    $('#creatJsonBtn').text('Loading..');
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#create_form').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#creatJsonBtn').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            $('#creatJsonBtn').text('Upload');
                            $('#create_modal').modal('hide');
                            window.location.reload();
                        },
                        error: function(xhr) {
                            $('#creatJsonBtn').text('Upload');
                            $('#creatJsonBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#create_form .server_side_error').empty();

                            if (errorMessage) {
                                $('#create_form .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + errorMessage +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            } else {
                                $('#create_form .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + xhr.responseJSON
                                    .message +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            }




                        },
                    })
                }
            });

            $(document).on('click', '.runCommand', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to change your database with the JSON file?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {

                        // Show loading
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Please wait while we update the database.',
                            allowOutsideClick: false,
                            showCancelButton: false,
                            showConfirmButton: false,
                        });

                        $.ajax({
                            url: "{{ url('/admin/json/running') }}/" + id,
                            type: "GET",
                            success: function(data) {
                                Swal.close(); // Hide loading
                                if (data.status == 1) {
                                    $.toast({
                                        heading: 'Success',
                                        text: 'Database changed.',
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
                            },
                            error: function() {
                                Swal.close(); // Hide loading on error too
                                $.toast({
                                    heading: 'Error',
                                    text: 'AJAX request failed.',
                                    position: 'top-center',
                                    icon: 'error'
                                });
                            }
                        });

                    }
                });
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
                            url: "{{ url('/admin/json/delete/') }}/" + id,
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
        </script>
    @endpush
@endsection
