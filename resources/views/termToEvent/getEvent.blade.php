<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter" width="15%">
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
            <th class="vcenter">@lang('label.EVENT')</th>
            <th class="vcenter">@lang('label.CODE')</th>
            {{-- <th class="vcenter">@lang('label.TRADE')</th> --}}
            <th class="vcenter">@lang('label.PARTICULAR')</th>
            <th class="vcenter">@lang('label.ASSIGNED_TERM')</th>

        </tr>
    </thead>
    <tbody>
        <?php
        // echo "<pre>";
        //     print_r($prevDataList);
        //     exit;
        ?>

        @if (!$targetArr->isEmpty())
        @foreach($targetArr as $target)
        <?php
        $checked = '';
        $disabled = '';
        $title = '';
        $class = 'term-to-event';
        if ($target->particular == '0') {

            if (isset($prevDataList[$target->id][0]) && !empty($prevDataList[$target->id][0])) {
                if ($prevDataList[$target->id][0] != Request::get('term_id')) {
                    $class = 'term-to-event-not-par';
                    $checked = 'checked';
                    $disabled = 'disabled';
                    $termId = $prevDataList[$target->id][0];
                    $title = isset($termList[$termId]) ? 'Assigned ' . $termList[$termId] : ''; // . $termList[$prevDataList[$target->id][0]];
                }
            }
        }
        if (!empty($chackPrevDataList[$target->id])) {
            if (in_array($chackPrevDataList[$target->id], $chackPrevDataList)) {
                $checked = 'checked';
            }
        }

        //if assign marking by pl comdr
        $title2 = '';
        $disabled2 = '';
        if (array_key_exists($target->id, $markingCheck)) {
            $disabled2 = 'disabled';
            $title2 = __('label.WT_ALREADY_HAS_BEEN_SET');
        } else {
            if (array_key_exists($target->id, $termToParticular)) {
                $disabled2 = 'disabled';
                $title2 = __('label.DETAIL_EVENT_HAS_BEEN_ASSIGNED_TO_THIS_EVENT');
            }
        }
        ?>
        <tr>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="{!!$title!!}" >
                    {!! Form::checkbox('event_id['.$target->id.']',$target->id, false, ['id' => $target->id, 'data-id'=>$target->id,'class'=> 'md-check '.$class, $checked,$disabled,$disabled2]) !!}
                    @if(!empty($disabled2))
                    {!! Form::hidden('event_id['.$target->id.']',$target->id) !!}
                    @endif
                    <label for="{!! $target->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck tooltips" title="{!!$title2!!}"></span>
                        <span class="box mark-caheck tooltips" title="{!!$title2!!}"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{!! $target->name!!}</td>
            <td class="vcenter">{!! $target->code !!}</td>
            {{-- <td class="vcenter text-center">
                @if($target->trade == '1')
                <span class="label label-sm label-success">@lang('label.YES')</span>
                @else
                <span class="label label-sm label-warning">@lang('label.NO')</span>
                @endif
            </td> --}}
            <td class="vcenter text-center">
                @if($target->particular == '1')
                <span class="label label-sm label-success">@lang('label.YES')</span>
                @else
                <span class="label label-sm label-warning">@lang('label.NO')</span>
                @endif
            </td>
            <td>
                @if(!empty($prevDataList[$target->id]))
                @foreach($prevDataList[$target->id] as $termId)
                {!! isset($termList[$termId])?$termList[$termId]:''!!}
                @endforeach
                @endif
            </td>
            @endforeach
            @else
        <tr>
            <td colspan="10" class="vcenter">@lang('label.NO_EVENT_FOUND')</td>
        </tr>
        @endif
    </tbody>
</table>
<!-- if submit wt chack Start -->
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('termToEvent') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
<!-- if submit wt chack End -->
<script type="text/javascript">
//    CHECK ALL
    $(document).ready(function () {

        $('#checkAll').change(function () {  //'check all' change
            $('.term-to-event').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
        });
        $('.term-to-event').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            }
            //check 'check all' if all checkbox items are checked
            if ($('.term-to-event:checked').length == $('.term-to-event').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });
    }
    );
//    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
