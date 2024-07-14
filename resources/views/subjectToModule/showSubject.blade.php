@if(!empty($msg))
<div class="alert alert-danger alert-dismissable">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
</div>
@endif
<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter">
                <div class="md-checkbox has-success">
                    {!! Form::checkbox('check_all',1,false, ['id' => 'checkAll', 'class'=> 'md-check']) !!}
                    <label for="checkAll">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>&nbsp;&nbsp;
                    <span class="bold">@lang('label.CHECK_ALL')</span>
                </div>
            </th>
            <th class="vcenter">@lang('label.SUBJECT')</th>
            <th class="vcenter">@lang('label.CODE')</th>
            {{-- <th class="vcenter">@lang('label.ASSIGNED')</th> --}}
        </tr>
    </thead>
    <tbody>
        @if (!$targetArr->isEmpty())
        @foreach($targetArr as $target)
        <?php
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
        ?>
        <tr>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="{!! $title !!}">
                    {!! Form::checkbox('subject_id['.$target->id.']',$target->id, false, ['id' => $target->id, 'data-id'=>$target->id,'class'=> 'md-check subject-to-module', $checked,$disabled,$disabledSubject]) !!}
                    <label for="{!! $target->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck tooltips"></span>
                        <span class="box mark-caheck tooltips"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{!! $target->name!!}</td>
            <td class="vcenter">{!! $target->code !!}</td>
            {{-- <td class="vcenter">{!! $assignedModule !!}</td> --}}
            @endforeach
            @else
        <tr>
            <td colspan="10" class="vcenter">@lang('label.NO_SUBJECT_FOUND')</td>
        </tr>
        @endif
    </tbody>
</table>

<!-- if submit wt chack Start -->
@if(empty($msg))
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('subjectToModule') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@endif
<!-- if submit wt chack End -->
<script type="text/javascript">
//    CHECK ALL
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
    }
    );
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
