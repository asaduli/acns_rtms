@if(!empty($msg)) 
<div class="alert alert-danger alert-dismissable">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
</div>
@endif
<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter" width="18%">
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
            <th class="vcenter">@lang('label.HAS_PARTICULAR')</th>

        </tr>
    </thead>
    <tbody>
        @if (!$targetArr->isEmpty())
        @foreach($targetArr as $target)
        <?php
        $checked = '';
        $title = __('label.CHECKED');
        $particularDis = 'disabled';
        $particularChecked = '';
        if (!empty($previousDataList['event_id'][$target->id])) {
            if (in_array($previousDataList['event_id'][$target->id], $previousDataList['event_id'])) {
                $checked = 'checked';
                $particularDis = '';
                $title = __('label.UNCHECK');
            }
            if (!empty($previousDataList['particular'][$target->id])) {
                $particularChecked = 'checked';
            
            }
        }
        ?>
        <tr>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="" >
                    {!! Form::checkbox('event_id['.$target->id.']',$target->id, false, ['id' => $target->id, 'data-id'=>$target->id,'class'=> 'md-check event-to-subject', $checked,$disabled]) !!}
                    <label for="{!! $target->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{!! $target->name!!}</td>
            <td class="vcenter">{!! $target->code !!}</td>
            <td class="vcenter tooltips" title="@lang('label.PUT_TICK_TO_MARK_AS_PARTICULAR')">
                <div class="form-group">
                    <div class="col-md-8 checkbox-center md-checkbox has-success">
                        {!! Form::checkbox('particular['.$target->id.']', 1,false, ['id' => 'particular-'.$target->id, 'class'=> 'md-check particular-check',$particularChecked,$particularDis]) !!}
                        <label for="particular-{{$target->id}}">
                            <span class="inc"></span>
                            <span class="check mark-caheck"></span>
                            <span class="box mark-caheck"></span>
                        </label>
                        <span class="text-danger">{{ $errors->first('particular') }}</span>
                       
                    </div>
                </div>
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
@if(empty($msg)) 
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('eventToSubject') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@endif
<!-- if submit wt chack End -->
<script type="text/javascript">
//    CHECK ALL

    $(document).ready(function () {
    @if (empty($msg))
    $('#checkAll').change(function () {  //'check all' change
         if (this.checked) {
                $('.event-to-subject').prop('checked', true); //change all 'checkbox' checked status
                $(".particular-check").prop('disabled', false);
            } else {
                  $('.event-to-subject').prop('checked', false); //change all 'checkbox' checked status
                $(".particular-check").prop('disabled', true);
            }        
    });
    @endif
    $('.event-to-subject').change(function () {
    if (this.checked == false) { //if this item is unchecked
        $('#checkAll')[0].checked = false; //change 'check all' checked status to false
        var eventId = $(this).attr('data-id');
        $("#particular-" + eventId).prop('disabled', true);
    }else{
        var eventId = $(this).attr('data-id');
        $("#particular-" + eventId).prop('disabled', false);
    }

        //check 'check all' if all checkbox items are checked
        if ($('.event-to-subject:checked').length == $('.event-to-subject').length) {
        $('#checkAll')[0].checked = true; //change 'check all' checked status to true
        }
    });
    });
//    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>