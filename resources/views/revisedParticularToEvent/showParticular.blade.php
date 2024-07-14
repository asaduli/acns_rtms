@if(($eventInfo->trade =='1') && (empty($tradeId)))
<div class="form-group">
    <label class="control-label col-md-4" for="tradeId">@lang('label.TRADE') :<span class="text-danger"> *</span></label>
    <div class="col-md-4">
        {!! Form::select('trade_id', $tradeList, null,  ['class' => 'form-control js-source-states', 'id' => 'tradeId']) !!}
        <span class="text-danger">{{ $errors->first('trade_id') }}</span>
    </div>
</div>
@else
@if (!$targetArr->isEmpty())
@if(!empty($moduleOrSubjectInfo))
<div class="row margin-bottom-10">
    <div class="col-md-12">
        <span><strong>@lang('label.MODULE'): </strong>{{ $moduleOrSubjectInfo->module_name ?? '' }} | </span>
        <span><strong>@lang('label.SUBJECT'):</strong> {{ $moduleOrSubjectInfo->subject_name ?? '' }}</span>
        {!! Form::hidden('module_id', $moduleOrSubjectInfo->module_id,  ['id' => 'moduleId']) !!}
        {!! Form::hidden('subject_id', $moduleOrSubjectInfo->subject_id,  ['id' => 'subjectId']) !!}
    </div>
</div>
@endif
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th class="vcenter">@lang('label.SL_NO')</th>
            <th class="vcenter" width="15%">
                <div class="md-checkbox">
                    {!! Form::checkbox('check_all',1,false, ['id' => 'checkedAll', 'class'=> 'md-check']) !!}
                    <label for="checkedAll">
                        <span></span>
                        <span class="check"></span>
                        <span class="box"></span>@lang('label.CHECK_ALL')
                    </label>
                </div>
            </th>
            <th class="vcenter">@lang('label.PARTICULAR')</th>
            <th class="vcenter">@lang('label.ASSIGEND_TO_EVENT')</th>
        </tr>
    </thead>
    <tbody>
        @if (!$targetArr->isEmpty())
        <?php
        $sl = 0;
        $checkedCount = 0;
        ?>
        @foreach($targetArr as $key=>$item)
        <?php
        //disable
        $disabled = in_array($item->id, array_keys($disableParticularArr)) ? 'disabled' : '';
        $title = in_array($item->id, array_keys($disableParticularArr)) ? 'Assign To ' . $eventArr[$disableParticularArr[$item->id]] : '';
        $eventName = in_array($item->id, array_keys($disableParticularArr)) ? $eventArr[$disableParticularArr[$item->id]] : '';
        //end disabled

        $checked = '';
        if (!empty($previousDataList[$item->id])) {
            if (in_array($previousDataList[$item->id], $previousDataList)) {
                $checked = 'checked';
                $disabled = 'disabled';
                $checkedCount++;
            }
        }
        ?>
        <tr>
            <td class="vcenter">{!! ++$sl!!}</td>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="{!!$title!!}" >
                    {!! Form::checkbox('particular_id['.$item->id.']',$item->id, false, ['id' => $item->id, 'data-id'=>$item->id,'class'=> 'md-check particular-to-event-check', $checked,$disabled]) !!}

                    <label for="{!! $item->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{!! $item->name!!}</td>
            <td class="vcenter">{!! $eventName!!}</td>
            @endforeach
          
            @else
        <tr>
            <td colspan="5" class="vcenter">@lang('label.NO_PARTICULAR_FOUND')</td>
        </tr>
        @endif
    </tbody>
</table>
@if($disableSubmit) 
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
          {!! Form::hidden('checked_total',  $checkedCount,['id'=>'checkedTotal']) !!}
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('particularToEvent') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@endif
@else
<div class="col-md-12">
    <div class="alert alert-danger alert-dismissable">
        <p><i class="fa fa-bell-o fa-fw"></i>@lang('label.NO_PARTICULAR_FOUND')</p>
    </div>
</div>
@endif

@if (!$targetArr->isEmpty())
<script type="text/javascript">
    //    CHECK ALL
    $(document).ready(function () {
        // this code for  database 'check all' if all checkbox items are checked
        if ($('.particular-to-event-check:checked').length == $('.particular-to-event-check').length) {
            $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
        }

        $("#checkedAll").change(function () {
            if (this.checked) {
                $(".md-check").each(function () {
                    if (!this.hasAttribute("disabled")) {
                        this.checked = true;
                    }
                });
            } else {
                $(".md-check").each(function () {
                    this.checked = false;
                });
            }
        });

        $('.particular-to-event-check').change(function () {
            if (this.checked == false) { //if this item is unchecked
                var checkedTotal = $("#checkedTotal").val();
                --checkedTotal;
                $("#checkedTotal").val(checkedTotal);
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            } else {
                var checkedTotal = $("#checkedTotal").val();
                ++checkedTotal;
                $("#checkedTotal").val(checkedTotal);
            }

            //check 'check all' if all checkbox items are checked
            if ($('.particular-to-event-check:checked').length == $('.particular-to-event-check').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });

    });
    //    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
@endif
@endif