@if (!$targetArr->isEmpty())
<div class = "form-group">
    <label class = "control-label col-md-4" for = "moduleId">@lang('label.CHOOSE_PLATOON') :<span class = "text-danger"> *</span></label>
    <div class = "col-md-8">
        <div class="md-checkbox">
            <input type="checkbox" id="checkedAll" class="md-check">
            <label for="checkedAll">
                <span></span>
                <span class="check"></span>
                <span class="box"></span>@lang('label.CHECK_ALL')
            </label>
        </div>
        <div class="form-group form-md-line-input">
            <div class="col-md-10">
                <div class="md-checkbox-list">
                    @foreach($targetArr as $key=>$item)
                    <?php
                    //disable
                    $disabled = in_array($item->id, array_keys($disablePlatoon)) ? 'disabled' : '';

                    $plComdrAssignPlatoonName = in_array($item->id, array_keys($disablePlatoon)) ? $disablePlatoon[$item->id] . ' ' . __('label.ASSIGNED_TO_PL_COMDR_TO_PALTOON') : '';

                    $checked = '';
                    $title = __('label.CHECKED');
                    if (!empty($previousDataList[$item->id])) {
                        if (in_array($previousDataList[$item->id], $previousDataList)) {
                            $checked = 'checked';

                            if (!empty($plComdrAssignPlatoonName)) {
                                $title = $plComdrAssignPlatoonName;
                            } else {
                                $title = __('label.UNCHECK');
                            }
                        }
                    }
                    ?>
                    <div class="md-checkbox">
                        {!! Form::checkbox('platoon_id['.$item->id.']',$item->id, false, ['id' => $item->id, 'data-id'=>$item->id,'class'=> 'md-check platoon-to-batch-check', $checked,$disabled]) !!}
                        @if(!empty($disablePlatoon))
                        @foreach($disablePlatoon as $key=>$value )
                        {!! Form::hidden('platoon_id['.$key.']', $key) !!}
                        @endforeach
                        @endif
                        <span class = "text-danger">{{ $errors->first('platoon_id') }}</span>
                        <label for="{{$item->id}}">
                            <span></span>
                            <span class="check tooltips" title="{{$title}}"></span>
                            <span class="box tooltips" title="{{$title}}"></span>{{$item->name}}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('platoonToBatch') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@else
<div class="col-md-12">
    <div class="alert alert-danger alert-dismissable">
        <p><i class="fa fa-bell-o fa-fw"></i>@lang('label.NO_MODULE_FOUND')</p>
    </div>
</div>
@endif
<script type="text/javascript">
//    CHECK ALL
    $(document).ready(function () {
        // this code for  database 'check all' if all checkbox items are checked
        if ($('.platoon-to-batch-check:checked').length == $('.platoon-to-batch-check').length) {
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

        $('.platoon-to-batch-check').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            }

            //check 'check all' if all checkbox items are checked
            if ($('.platoon-to-batch-check:checked').length == $('.platoon-to-batch-check').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });

    });
//    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>