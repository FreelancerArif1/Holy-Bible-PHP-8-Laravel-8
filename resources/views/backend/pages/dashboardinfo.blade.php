
<div class="container-fluid" id="dashboard_info">
    <div class="row">
        <div class="col-md-4">
            <div class="info info1">
                <h5>Total verses</h5>
                <b> <i class="fa fa-book" aria-hidden="true" style="font-size: 14px;color: #1f98f2;margin-right: 5px;"></i> {{ $data['total_verses'] }}</b>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info info2">
                <h5>Total translated  verses</h5>
                <b><i class="fa fa-book" aria-hidden="true" style="font-size: 14px;color: #1f98f2;margin-right: 5px;"></i> {{ $data['translated_verses'] }}</b>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info info3">
                <h5>Total untranslated  verses</h5>
                <b><i class="fa fa-book" aria-hidden="true" style="font-size: 14px;color: #1f98f2;margin-right: 5px;"></i>{{ $data['untranslated_verses'] }}</b>
            </div>
        </div>
    </div>
</div>