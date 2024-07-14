@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.EDIT_POST_CODE')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('postCode.update', $target->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            {{csrf_field()}}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-offset-1 col-md-7">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="divisionId">@lang('label.DIVISION') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('division_id', $divisionList, null, ['class' => 'form-control js-source-states', 'id' => 'divisionId']) !!} 
                                <span class="text-danger">{{ $errors->first('division_id') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="districtId">@lang('label.DISTRICT') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('district_id', $districtList, null, ['class' => 'form-control js-source-states', 'id' => 'districtId']) !!} 
                                <span class="text-danger">{{ $errors->first('district_id') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="thanaId">@lang('label.THANA') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('thana_id', $thanaList, null, ['class' => 'form-control js-source-states', 'id' => 'thanaId']) !!} 
                                <span class="text-danger">{{ $errors->first('thana_id') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="postOffice">@lang('label.POST_OFFICE') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('post_office',  null, ['id'=> 'postOffice', 'class' => 'form-control', 'autocomplete' => 'off']) !!} 
                                <span class="text-danger">{{ $errors->first('post_office') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="code">@lang('label.CODE') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('code', null, ['id'=> 'code', 'class' => 'form-control', 'autocomplete' => 'off']) !!} 
                                <span class="text-danger">{{ $errors->first('code') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('label.STATUS') :</label>
                            <div class="col-md-8">
                                {!! Form::select('status', ['1' => __('label.ACTIVE'), '2' => __('label.INACTIVE')], '1', ['class' => 'form-control', 'id' => 'status']) !!}
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('/postCode'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>	
    </div>
    <!-- END BORDERED TABLE PORTLET-->
</div>
<script type="text/javascript">
    $(function () {
        //PRESENT DIVISION ID on change district
        $(document).on('change', '#divisionId', function (e) {
            var divisionId = $(this).val();
            $('#districtId').html('<option value="0">@lang("label.SELECT_DISTRICT_OPT")</option>');
            $('#thanaId').html('<option value="0">@lang("label.SELECT_THANA_OPT")</option>');
            $.ajax({
                url: "{{ URL::to('postCode/getDivisionWiseDistrict') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    division_id: divisionId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#districtId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        $('#districtId').html('<option value="0">@lang("label.SELECT_DISTRICT_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
        // EOF --Present Division Wise District Load
        // Present District Wise Thana
        $(document).on('change', '#districtId', function (e) {
            var districtId = $(this).val();
            $.ajax({
                url: "{{ URL::to('postCode/getDistrictWiseThana') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    district_id: districtId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#thanaId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        $('#thanaId').html('<option value="0">@lang("label.SELECT_THANA_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
    });
</script>
@stop