<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter">@lang('label.SUBJECT')</th>
            <th class="vcenter">@lang('label.EVENT_BASED_DECISION')</th>
            <th class="vcenter">@lang('label.PASS_MKS')</th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($subjectArr))
        @foreach($subjectArr as $subjectId =>$subjectName)
        <?php
        $checked = '';
        if (!empty($previousDataList['event_based_decision'][$subjectId])) {
            if ($previousDataList['event_based_decision'][$subjectId] == '1') {
                $checked = 'checked';
            }
        }
        ?>
        <tr>
            <td class="vcenter">{!! $subjectName !!}</td>
            <td class="vcenter">
                <div class="col-md-3">
                    <div class="md-checkbox tooltips" title="" >
                        {!! Form::checkbox('event_based_decision['.$subjectId.']',$subjectId, false, ['id' => $subjectId,'data-id'=>$subjectId, 'class'=> 'md-check event-based-decision-check',$checked]) !!}
                        <label for="{!! $subjectId !!}">
                            <span class="inc"></span>
                            <span class="check mark-caheck"></span>
                            <span class="box mark-caheck"></span>

                        </label>
                    </div>
                </div>
                <div id="showEvent-{{$subjectId}}">

                </div> 
            </td>
            <td class="vcenter">
                <div class="col-md-6">
                    <div class="input-group">
                        {!! Form::text('pass_mks_percent['.$subjectId.']',!empty($previousDataList['pass_mks_percent'][$subjectId])?$previousDataList['pass_mks_percent'][$subjectId]:null, ['id' => 'centerId-'.$subjectId, 'class' => 'form-control integer-only text-right', 'autocomplete' => 'off']) !!}
                        <span class="input-group-addon">%</span>
                    </div>
                </div>
            </td>
            @endforeach

            @else
        <tr>
            <td colspan="10" class="vcenter">@lang('label.NO_CENTER_FOUND')</td>
        </tr>
        @endif
    </tbody>
</table>
<div class="form-actions">
    <div class="row text-center">
        <div class=" col-md-12">

            <button class="btn btn-circle green button-submit" type="submit">
                <i class="fa fa-check"></i> @lang('label.SUBMIT')
            </button>
            <a href="{!! URL::to('configuration') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i> @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
<script type="text/javascript">
    $(function () {

        $('.event-based-decision-check').change(function () {
            var subjectId = $(this).attr('data-id');
            var batchId = $("#batchId").val();
            var centerId = $("#centerId").val();
            if (this.checked) {
                $.ajax({
                    url: "{{ URL::to('configuration/getEvent')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        subject_id: subjectId,
                        batch_id: batchId,
                        center_id: centerId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        $('#showEvent-' + subjectId).html(res.event);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });
            } else {
                $('#showEvent-' + subjectId).html('');
            }

        });
        $('.event-based-decision-check').each(function() {
            var subjectId = $(this).attr('data-id');
            var batchId = $("#batchId").val();
            var centerId = $("#centerId").val();
             if (this.checked) {
                $.ajax({
                    url: "{{ URL::to('configuration/getEvent')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        subject_id: subjectId,
                        batch_id: batchId,
                        center_id: centerId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        $('#showEvent-' + subjectId).html(res.event);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });
            } else {
                $('#showEvent-' + subjectId).html('');
            }
        });
    });
</script>