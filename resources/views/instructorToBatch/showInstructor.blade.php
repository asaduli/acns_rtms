@if(!empty($msg)) 
<div class="alert alert-danger alert-dismissable">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!} </p>
</div>
@endif
<div class="col-md-8  col-md-offset-2">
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
                <th class="vcenter text-right">@lang('label.RANK')</th>
                <th class="vcenter">@lang('label.INSTRUCTOR')</th>
    
            </tr>
        </thead>
        <tbody>
            @if (!$targetArr->isEmpty())
            @foreach($targetArr as $target)
            <?php
            $checked = '';
            $title = __('label.CHECKED');
            if (!empty($previousDataList['instructor_id'][$target->id])) {
                if (in_array($previousDataList['instructor_id'][$target->id], $previousDataList['instructor_id'])) {
                    $checked = 'checked';
                    $title = __('label.UNCHECK');
                }
            }
            ?>
            <tr>
                <td class="vcenter">
                    <div class="md-checkbox has-success tooltips" title="" >
                        {!! Form::checkbox('instructor_id['.$target->id.']',$target->id, false, ['id' => $target->id, 'data-id'=>$target->id,'class'=> 'md-check instructor-to-batch-check', $checked,$disabled]) !!}
                        <label for="{!! $target->id !!}">
                            <span class="inc"></span>
                            <span class="check mark-caheck"></span>
                            <span class="box mark-caheck"></span>
                        </label>
                    </div>
                </td>
                <td class="vcenter text-right">{!! $target->rank !!}</td>
                <td class="vcenter">{!! $target->full_name!!}</td>
    
              
    
                @endforeach
    
                @else
            <tr>
                <td colspan="10" class="vcenter">@lang('label.NO_MODULE_FOUND')</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

<!-- if submit wt chack Start -->
@if(empty($msg)) 
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('instructorToBatch') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@endif
<!-- if submit wt chack End -->
<script type="text/javascript">
//    CHECK ALL
    $(document).ready(function () {
        @if(empty($msg)) 
        $('#checkAll').change(function () {  //'check all' change
            $('.instructor-to-batch-check').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
        });
        @endif
        $('.instructor-to-batch-check').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            }

            //check 'check all' if all checkbox items are checked
            if ($('.instructor-to-batch-check:checked').length == $('.module-to-batch-check').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });

    });
//    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>