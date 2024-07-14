@extends('layouts.default.master') 
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RCT_STATE') (@lang('label.UNLOCK_REQ_LIST'))
            </div>
        </div>
        <div class="portlet-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                    <th class="vcenter">@lang('label.DATE_OF_STATE')</th>
                                    <th class="vcenter">@lang('label.BATCH')</th>
                                    <th class="vcenter">@lang('label.PLATOON')</th>
                                    <th class="vcenter">@lang('label.UNLOCK_REASON')</th>
                                    <th class="vcenter">@lang('label.REQUEST_BY')</th>
                                    <th class="text-center vcenter">@lang('label.ACTION')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($targetArr))<!-- check targetArr-->
                                <?php $sl = 0; ?>
                                @foreach($targetArr as $target)<!-- foreach targetArr -->
                                <tr>
                                    <td class="vcenter">{!! ++$sl !!}</td>
                                    <td class="vcenter">{!! $target['state_date'] !!}</td>
                                    <td class="vcenter">{!! $target['batch'] !!}</td>
                                    <td class="vcenter">{!! $target['platoon'] !!}</td>
                                    <td class="vcenter">{!! $target['unlock_message'] !!}</td>
                                    <td class="vcenter">{!! $target['rank'] .' '. $target['full_name'] .'('. $target['official_name'] .')' !!}</td>
                                    <td>
                                        <div class="text-center vcenter">
                                            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
                                            <button class="btn btn-sm btn-primary tooltips" title="@lang('label.CLICK_HERE_TO_UNLOCK')" id="unlock" data-id="{!! $target['id'] !!}" type="button" data-placement="top" data-rel="tooltip" data-original-title="@lang('label.CLICK_HERE_TO_UNLOCK')">
                                                <i class="fa fa-unlock text-white"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger tooltips" title="@lang('label.CLICK_HERE_TO_DENY')" id="deny" data-id="{!! $target['id'] !!}" type="button" data-placement="top" data-rel="tooltip" data-original-title="@lang('label.CLICK_HERE_TO_DENY')">
                                                <i class="fa fa-close text-white"></i>
                                            </button>
                                            {{ Form::close() }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach<!-- foreach targetArr -->
                                @else
                                <tr>
                                    <td class="vcenter" colspan="7">@lang('label.UNLOCK_REQUEST_NOT_AVAILABLE_HERE')</td>
                                </tr>
                                @endif<!-- check targetArr-->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>
<script type="text/javascript">

    $(function () {

        $(document).on("click", "#unlock", function () {
            var id = $(this).data('id');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                text: "You will not be able to recover this data!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, unlock it',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ URL::to('rctState/unlock')}}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id
                        },
                        beforeSend: function () {
                            App.blockUI({boxed: true});
                        },
                        success: function (res) {
                            toastr.success('@lang("label.REQUEST_HAS_BEEN_UNLOCKED")', options);
                            setTimeout(function () {
                                location.reload();
                            }, 1000)
                            App.unblockUI();
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 404) {
                                toastr.error(jqXhr.responseJSON.message, options);
                                setTimeout(function () {
                                    location.reload();
                                }, 1000)
                            } else {
                                toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                            }
                            App.unblockUI();
                        }
                    });//ajax
                }
                ;//if
            });//is confirm
        });

        $(document).on("click", "#deny", function () {
            var id = $(this).data('id');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                text: "You will not be able to recover this data!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, deny it',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ URL::to('rctState/deny')}}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id
                        },
                        beforeSend: function () {
                            App.blockUI({boxed: true});
                        },
                        success: function (res) {
                            toastr.success('@lang("label.REQUEST_HAS_BEEN_DENIED")', options);
                            setTimeout(function () {
                                location.reload();
                            }, 1000)
                            App.unblockUI();
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 404) {
                                toastr.error(jqXhr.responseJSON.message, options);
                                setTimeout(function () {
                                    location.reload();
                                }, 1000)
                            } else {
                                toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                            }
                            App.unblockUI();
                        }
                    }); //ajax
                }; //if
            }); //is confirm
        });
    });



</script>
@stop