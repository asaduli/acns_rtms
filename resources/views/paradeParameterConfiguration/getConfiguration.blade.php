{{-- @if (!empty($msg))
    <div class="alert alert-danger alert-dismissable">
        <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
    </div>
@endif --}}
<hr>
<div class="row">
    <div class="col-md-12">
        {{-- <div class="form-group"> --}}
            {{-- <label class="control-label col-md-10" for="dailyPeriod">@lang('label.TOTAL_DAILY_PERIOD_FOR_THIS_(:BATCH)_BATCH', ['batch' => $batch->name]) :<span class="text-danger">
                    *</span></label> --}}
            <h5 class="label label-info pull-right">
                @lang('label.TOTAL_DAILY_PERIOD_FOR_THIS_(:BATCH)_BATCH', ['batch' => $batch->name]):
                <span id="dailyPeriod">{{ $batch->daily_period }}</span>
            </h5>

            {{-- <div class="col-md-2">
                {!! Form::number('daily_period', $batch->daily_period, [
                    'id' => 'dailyPeriod',
                    'class' => 'form-control',
                    'min' => '1',
                    'autocomplete' => 'off',
                    'tabindex' => '6',
                    'readonly'
                ]) !!}
                <span class="text-danger">{{ $errors->first('full_name') }}</span>
            </div> --}}
        {{-- </div> --}}
    </div>
</div>
<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter">
                <div class="md-checkbox has-success">
                    {!! Form::checkbox('check_all', 1, false, ['id' => 'checkAll', 'class' => 'md-check']) !!}
                    <label for="checkAll">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>&nbsp;&nbsp;
                    <span class="bold">@lang('label.CHECK_ALL')</span>
                </div>
            </th>
            <th class="vcenter">@lang('label.PARADE_STATE_PARAMETER')</th>
            <th class="vcenter">@lang('label.TYPE')</th>
            <th class="vcenter">@lang('label.ABSENT_PERIOD_COUNT')</th>
        </tr>
    </thead>
    <tbody>
        @forelse($paradeStateParameters as $parameter)
            {{-- @php
                    $checked = '';
                    $title = __('label.CHECKED');
                    if (!empty($previousDataList['subject_id'][$target->id])) {
                        if (in_array($previousDataList['subject_id'][$target->id], $previousDataList['subject_id'])) {
                            $checked = 'checked';
                            $title = __('label.UNCHECK');
                        }
                    }

                    //module assign and disable subject
                    $disabledSubject = in_array($target->id, array_keys($disabledSubjectArr)) ? 'disabled' : '';
                    $disabledSubjectSpec = $disabledSubjectArr[$target->id] ?? '';
                    $moduleSpec = $moduleList[$disabledSubjectSpec] ?? '';
                    $assignedModule = in_array($target->id, array_keys($disabledSubjectArr)) ? $moduleSpec : '';
                    $title = !empty($assignedModule) ? 'Assigned to ' . $assignedModule.' Module' : '';
                @endphp --}}
            <tr>
                <td class="vcenter">

                    <div class="md-checkbox has-success tooltips"
                        title="{{ $batch->paradeStateParameters->where('id', $parameter->id)->isNotEmpty() ? __('label.ALREADY_ASSIGNED_TO_THIS_BATCH_(:BATCH)', ['batch' => $batch->name]) : null }}">
                        {!! Form::checkbox(
                            "parade_state_parameter_id[]",
                            $parameter->id,
                            $batch->paradeStateParameters->where('id', $parameter->id)->isNotEmpty(),
                            ['id' => $parameter->id, 'class' => 'md-check check-individual'],
                        ) !!}
                        <label for={{ $parameter->id }}>
                            <span class="inc"></span>
                            <span class="check mark-caheck tooltips"></span>
                            <span class="box mark-caheck tooltips"></span>
                        </label>
                    </div>

                </td>
                <td class="vcenter">{{ $parameter->name }}</td>
                <td class="vcenter">
                    @if ($parameter->type == '1')
                        <span class="label label-sm label-primary">@lang('label.PRESENT')</span>
                    @else
                        <span class="label label-sm label-default">@lang('label.ABSENT')</span>
                    @endif
                </td>
                <td class="vcenter">
                    <div>
                    @if ($parameter->type == '2')
                        {!! Form::number(
                            "absent_period_count[$parameter->id]",
                            $batch->paradeStateParameters->where('id', $parameter->id)->first()?->pivot?->absent_period_count,
                            [
                                'id' => "absent-period-count-$parameter->id",
                                'class' => 'absent-period-count form-control',
                                'min' => '1',
                                'data-type' => $parameter->type,
                                $parameter->type == '1' || $batch->paradeStateParameters->where('id', $parameter->id)->isEmpty()
                                    ? 'disabled'
                                    : 'null',
                                'autocomplete' => 'off',
                                'tabindex' => '6',
                            ],
                        ) !!}
                    @else
                        @lang('label.NOT_APPLICABLE')
                    @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="vcenter">@lang('label.NO_PARAMETER_FOUND')</td>
            </tr>
        @endforelse
    </tbody>
</table>
{{-- @if (empty($msg)) --}}
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('subjectToModule') }}"
            class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
{{-- @endif --}}
{{-- <script type="text/javascript">
    $(document).ready(function () {
        @if (empty($msg))
        $('#checkAll').change(function () {  //'check all' change
            $('.subject-to-module').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
        });
        @endif
        $('.subject-to-module').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            }

            //check 'check all' if all checkbox items are checked
            if ($('.subject-to-module:checked').length == $('.subject-to-module').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });
    });
</script> --}}

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {

        $('#dataTable').dataTable({
            "paging": false,
            "info": false,
            "searching": false
        });

        $('#checkAll').change(function() { //'check all' change
            var oTable = $('#dataTable').dataTable();
            var allPages = oTable.fnGetNodes();
            $('.check-individual', allPages).prop('checked', $(this).prop(
            'checked')); //change all 'checkbox' checked status

            if (this.checked) {

                // $(".absent-period-count").each(function(index, element){
                //     if(element.getAttribute('data-type') == '2') element.disabled = false
                // });

                $(".absent-period-count").each(function(){
                 $(this).prop('disabled', false).val($('#dailyPeriod').text());;

                });
               


            } else {
                // $(".absent-period-count").each(function(index, element){
                //     if(element.getAttribute('data-type') == '2') element.disabled = true
                // });
                $(".absent-period-count").prop('disabled', true).val(null);
            }
        });

        $('.check-individual').change(function() {
            //check 'check all' if all checkbox items are checked
            if ($('.check-individual:checked').length == $('.check-individual').length) {
                $('#checkAll')[0].checked = true; //change 'check all' checked status to true
            }

            if (this.checked == false) { //if this item is unchecked
                $('#checkAll')[0].checked = false; //change 'check all' checked status to false
                $("#absent-period-count-" + this.id).prop('disabled', true).val(null);
            } else {
                $("#absent-period-count-" + this.id).prop('disabled', false).val($('#dailyPeriod').text());
                // if($("#absent-period-count-" + this.id).attr("data-type") == '2') $("#absent-period-count-" + this.id).prop('disabled', false)
                // $("#absent-period-count-" + this.id).prop('disabled', false);
            }
        });

        // $('#dailyPeriod').keyup(function() {
        //     $('.absent-period-count').val(this.value)
        // })

    });
</script>
