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
            <th class="vcenter">@lang('label.CENTER')</th>
            <th class="vcenter">@lang('label.LOCATION')</th>
            <th class="vcenter">@lang('label.PLANNED_RECT')</th>
        </tr>
    </thead>
    <tbody>
        @if (!$targetArr->isEmpty())
        @foreach($targetArr as $target)
        <?php
        $checked = '';
        $disabled = 'disabled';
        if(!empty($previousDataArr['center_id'][$target->id])){
        if (in_array($previousDataArr['center_id'][$target->id], $previousDataArr['center_id'])) {
            $checked = 'checked';
            $disabled = '';
        }
        }
        ?>
        <tr>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="" >
                    {!! Form::checkbox('center_id['.$target->id.']',$target->id, false, ['id' => $target->id,'data-id'=>$target->id, 'class'=> 'md-check batch-to-center-check',$checked]) !!}
                    <label for="{!! $target->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{!! $target->name!!}</td>

            <td class="vcenter">{!! $target->location !!}</td>
            <td class="vcenter">
                <div class="col-md-6">
                    {!! Form::text('planned_rect['.$target->id.']',$previousDataArr['planned_rect'][$target->id] ?? null, ['id' => 'centerId-'.$target->id, 'class' => 'form-control interger-decimal-only text-right', 'autocomplete' => 'off', $disabled]) !!}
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
            <a href="{!! URL::to('centerToBatch') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i> @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
//        $('#checkAll').change(function () {  //'check all' change
//            $('.batch-to-center-check').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
//        });
//
//        $('.batch-to-center-check').change(function () {
//            if (this.checked == false) { //if this item is unchecked
//                $('#checkAll')[0].checked = false; //change 'check all' checked status to false
//            }
//
//            //check 'check all' if all checkbox items are checked
//            if ($('.batch-to-center-check:checked').length == $('.batch-to-center-check').length) {
//                $('#checkAll')[0].checked = true; //change 'check all' checked status to true
//            }
//        });
    
    $('.batch-to-center-check').change(function () {
        if (this.checked == false) { //if this item is unchecked
            $('#checkAll')[0].checked = false; //change 'check all' checked status to false
            var centerId = $(this).data('id');
            $("#centerId-" + centerId).prop('disabled', true);
        } else {
            var centerId = $(this).data('id');
            $("#centerId-" + centerId).prop('disabled', false);
        }

        if ($('.batch-to-center-check:checked').length == $('.batch-to-center-check').length) {
            $('#checkAll')[0].checked = true;
        }
        $("select.js-source-states").select2();
    });
    
    });
</script>