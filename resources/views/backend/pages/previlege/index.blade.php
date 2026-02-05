@extends('backend.layout.app')
@section('title', 'Json| ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')
    <div class="container-fluid px-4">
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Previlege Password List</h5>
                        </div>
                        {{-- @if (Helper::hasRight('previlege.create'))
                            <button type="button" class="btn btn-primary btn-create-user create_modal_open"
                                data-bs-toggle="modal" data-bs-target="#create_modal"><i class="fa-solid fa-plus"></i>
                                Add</button>
                        @endif --}}
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered reportDatatable" id="dataTable">
                    <thead>
                        <tr>
                            <th>Password</th>
                            <th>Last updated</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.previlege.modal')
    @push('footer')
        <script type="text/javascript">
            function getnews(date = null, title = null, status = null) {
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ordering: false,
                    ajax: {
                        url: "{{ url('admin/previleges/get/list') }}",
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
                            data: 'show_password',
                            name: 'show_password'
                        },
                        {
                            data: 'updated',
                            name: 'updated'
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
            $(document).on('click', '.edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{ url('/admin/previleges') }}/" + id + "/edit",
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editModal .modal-content').html(data);
                        $('#editModal').modal('show');
                        initSummerNote();
                    }
                })
            });



            $(document).on('click', '#editSubmitBtn', function(e) {
                e.preventDefault();

                let form = $('#editForm')[0];
                let formData = new FormData(form);
                formData.append('_method', 'PATCH');

                let id = $('#update_id').val();

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/admin/previleges/' + id, // must point to update route
                    type: 'POST', // send as POST with _method=PATCH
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
                        $('#editModal').modal('hide');
                        window.location.reload();
                    },
                    error: function(xhr) {
                        console.log(xhr.responseJSON);
                    }
                });

            })
        </script>
    @endpush
@endsection
