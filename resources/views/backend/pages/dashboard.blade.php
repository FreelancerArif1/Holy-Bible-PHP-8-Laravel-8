@extends('backend.layout.app')
@section('title', 'Dashboard | '.Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')
    <div class="container-fluid px-4 dboard">
        <h4> <b>Dashboard</b> </h4>
    </div>
    <hr>
    <div class="container-fluid px-4">
        <div class="card pb-3"> 
        <form method="" id="filter_form">
            <div class="row">
                <div class="col-md-6">
                    <h5> <span class="testament_title">All</span> Testament </h5>
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-2">
                    <div class="form-group" style="margin-bottom: 10px;">
                        <select name="testament" class="form-control" id="testament">
                            <option value="all">All</option>
                            <option value="old">Old</option>
                            <option value="new">New</option>
                        </select>
                    </div>
                </div>
                
            </div>
        </form>
        <div id="dashboardinfo"></div>
        </div>
    </div>


    
    


    @include('backend.pages.news.modal')
    @push('footer')
        <script type="text/javascript">
        

            $(document).on('change', '#testament', function(e) {
                e.preventDefault();  
                let testament = $('#testament').val();
                
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{  url('/admin/dashboard-information') }}/"+testament,
                    type: "GET",
                    dataType: "html",
                    success: function (data) {
                        $('#dashboardinfo').html(data);
                        if(testament == 'old'){
                            $('.testament_title').text('Old');
                        }else if(testament == 'new'){
                            $('.testament_title').text('New');
                        }else{
                            $('.testament_title').text('All');
                        }
                    }
                });
            });



            $(document).ready(function() {
                setTimeout(() => {
                    let testament = $('#testament').val();
                    
                    let id = $(this).attr('data-id');
                    $.ajax({
                        url: "{{  url('/admin/dashboard-information') }}/"+testament,
                        type: "GET",
                        dataType: "html",
                        success: function (data) {
                            $('#dashboardinfo').html(data);
                        }
                    });
                    console.log('Time outed..');
                    
                }, 500); 
            });

            
        </script>
    @endpush
@endsection


