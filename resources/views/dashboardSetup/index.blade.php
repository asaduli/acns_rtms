@extends('layouts.default.master')
@section('data_count')@if (session('status'))
<div class="alert alert-success">
    {{ session('status') }}
</div>
@endif

<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-wrench"></i>@lang('label.DASHBOARD_SETUP')
            </div>
            <div class="actions">

            </div>
        </div>
        <div class="portlet-body">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <div class="panel panel-grey-mint">
                            <div class="panel-heading">
                                <h1 class="panel-title">@lang('label.DASHBOARD_CONTENT_LIST')</h1>
                            </div>
                            <div id="listContainer" class="panel-body box-container">
                                @if(!empty($userDashboard))
                                @if(!in_array(1, $dashboardLayout[1]) && !in_array(1, $dashboardLayout[2]))
                                <div itemid="slider" data-content-id="1" class="btn blue-hoki dashboard-content-item box-item text-center margin-bottom-10">
                                    <span>@lang('label.SLIDER')</span>
                                </div>
                                @endif
                                @if(!in_array(2, $dashboardLayout[1]) && !in_array(2, $dashboardLayout[2]))
                                <div itemid="majorEvents" data-content-id="2" class="btn green-seagreen dashboard-content-item box-item text-center  margin-bottom-10">
                                    <span>@lang('label.MAJOR_EVENTS')</span>
                                </div>
                                @endif
                                @if(!in_array(3, $dashboardLayout[1]) && !in_array(3, $dashboardLayout[2]))
                                <div itemid="recStat" data-content-id="3" class="btn red-soft dashboard-content-item box-item text-center  margin-bottom-10">
                                    <span>@lang('label.RECRUIT_STATISTICS')</span>
                                </div>
                                @endif
                                @if(!in_array(4, $dashboardLayout[1]) && !in_array(4, $dashboardLayout[2]))
                                <div itemid="absentToday" data-content-id="4" class="btn purple-sharp dashboard-content-item box-item text-center  margin-bottom-10">
                                    <span>@lang('label.ABSENT') (@lang('label.TODAY'))</span>
                                </div>
                                @endif
                                @else
                                <div itemid="slider" data-content-id="1" class="btn blue-hoki dashboard-content-item box-item text-center margin-bottom-10">
                                    <span>@lang('label.SLIDER')</span>
                                </div>
                                <div itemid="majorEvents" data-content-id="2" class="btn green-seagreen dashboard-content-item box-item text-center  margin-bottom-10">
                                    <span>@lang('label.MAJOR_EVENTS')</span>
                                </div>
                                <div itemid="recStat" data-content-id="3" class="btn red-soft dashboard-content-item box-item text-center  margin-bottom-10">
                                    <span>@lang('label.RECRUIT_STATISTICS')</span>
                                </div>
                                <div itemid="absentToday" data-content-id="4" class="btn purple-sharp dashboard-content-item box-item text-center  margin-bottom-10">
                                    <span>@lang('label.ABSENT') (@lang('label.TODAY'))</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <div class="panel panel-grey-mint">
                            <div class="panel-heading">
                                <h1 class="panel-title">@lang('label.DASHBOARD_COLUMN_1')</h1>
                            </div>
                            <div id="containerCol1" data-container-id="1" class="panel-body box-container">
                                @if(!empty($dashboardLayout[1]))
                                @foreach($dashboardLayout[1] as $layout)
                                @if($layout == 1)
                                <div itemid="slider" data-content-id="1" class="btn blue-hoki dashboard-content-item box-item text-center margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.SLIDER')</span>
                                </div>
                                @elseif($layout == 2)
                                <div itemid="majorEvents" data-content-id="2" class="btn green-seagreen dashboard-content-item box-item text-center  margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.MAJOR_EVENTS')</span>
                                </div>
                                @elseif($layout == 3)
                                <div itemid="recStat" data-content-id="3" class="btn red-soft dashboard-content-item box-item text-center  margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.RECRUIT_STATISTICS')</span>
                                </div>
                                @elseif($layout == 4)
                                <div itemid="absentToday" data-content-id="4" class="btn purple-sharp dashboard-content-item box-item text-center  margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.ABSENT') (@lang('label.TODAY'))</span>
                                </div>
                                @endif
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <div class="panel panel-grey-mint">
                            <div class="panel-heading">
                                <h1 class="panel-title">@lang('label.DASHBOARD_COLUMN_2')</h1>
                            </div>
                            <div id="containerCol2" data-container-id="2" class="panel-body box-container">
                                @if(!empty($dashboardLayout[2]))
                                @foreach($dashboardLayout[2] as $layout)
                                @if($layout == 1)
                                <div itemid="slider" data-content-id="1" class="btn blue-hoki dashboard-content-item box-item text-center margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.SLIDER')</span>
                                </div>
                                @elseif($layout == 2)
                                <div itemid="majorEvents" data-content-id="2" class="btn green-seagreen dashboard-content-item box-item text-center  margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.MAJOR_EVENTS')</span>
                                </div>
                                @elseif($layout == 3)
                                <div itemid="recStat" data-content-id="3" class="btn red-soft dashboard-content-item box-item text-center  margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.RECRUIT_STATISTICS')</span>
                                </div>
                                @elseif($layout == 4)
                                <div itemid="absentToday" data-content-id="4" class="btn purple-sharp dashboard-content-item box-item text-center  margin-bottom-10 ui-draggable ui-draggable-handle">
                                    <span>@lang('label.ABSENT') (@lang('label.TODAY'))</span>
                                </div>
                                @endif
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row margin-top-20">
                    <div class = "col-md-12 text-center">
                        <button class = "set-dashboard-layout btn blue-madison" type="button">
                            <i class = "fa fa-check"></i> @lang('label.SAVE_CHANGES')
                        </button>
                        <a href = "{{ URL::to('dashboardSetup') }}" class = "btn btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
        </div>	
    </div>
</div>
<script type="text/javascript">
    $(function () {
        $('.box-item').draggable({
            cursor: 'move',
            helper: "clone"
        });

        $("#listContainer").droppable({
            drop: function (event, ui) {
                var itemid = $(event.originalEvent.toElement).attr("itemid");
                $('.box-item').each(function () {
                    if ($(this).attr("itemid") === itemid) {
                        $(this).appendTo("#listContainer");
                    }
                });
            }
        });

        $("#containerCol1").droppable({
            drop: function (event, ui) {
                var itemid = $(event.originalEvent.toElement).attr("itemid");
                $('.box-item').each(function () {
                    if ($(this).attr("itemid") === itemid) {
                        $(this).appendTo("#containerCol1");
                    }
                });
            }
        });
        $("#containerCol2").droppable({
            drop: function (event, ui) {
                var itemid = $(event.originalEvent.toElement).attr("itemid");
                $('.box-item').each(function () {
                    if ($(this).attr("itemid") === itemid) {
                        $(this).appendTo("#containerCol2");
                    }
                });
            }
        });

        $(document).on("click", ".set-dashboard-layout", function (e) {
            e.preventDefault();

            var container1ContentList = [];
            var container2ContentList = [];

            $("#containerCol1 .dashboard-content-item").each(function () {

                var contentId = $(this).attr("data-content-id");
                container1ContentList.push(contentId);
            });
            $("#containerCol2 .dashboard-content-item").each(function () {
                var contentId = $(this).attr("data-content-id");
                container2ContentList.push(contentId);
            });
            var contentList = {
                "1": container1ContentList,
                "2": container2ContentList
            };
            var content_list = JSON.stringify(contentList);
//            alert(content_list);
//            return false;
//            
//            var content_list = $.serialize(contentList);
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save Changes',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('dashboardSetup/setDashboardLayout')}}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: "POST",
                        datatype: 'json',
                        data: {
                            content_list: content_list
                        },
                        success: function (res) {
                            toastr.success(res.message, res.heading, options);
                            ;

                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value[0] + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });


        });

    });
</script>
@stop