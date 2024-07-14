@if (!$targetArr->isEmpty())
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
            <th class="vcenter">@lang('label.PLATOON')</th>
            <th class="vcenter">@lang('label.ASSIGEND_TO_COMPANY')</th>
        </tr>
    </thead>


    {{-- @dd($targetArr->toArray(), $disablePlatoonArr, $companyArr); --}}


    <tbody>
        <?php
        $sl = 0;
        ?>
        @foreach($targetArr as $key=>$item)
        <?php
        $disabled = in_array($item->id, array_keys($disablePlatoonArr)) ? 'disabled' : '';

        $title = in_array($item->id, array_keys($disablePlatoonArr)) ? 'Assign To ' . $companyArr[$disablePlatoonArr[$item->id]] : '';
        $companyName = in_array($item->id, array_keys($disablePlatoonArr)) ? $companyArr[$disablePlatoonArr[$item->id]] : '';

        $checked = '';
        if (!empty($previousDataList[$item->id])) {
            if (in_array($previousDataList[$item->id], $previousDataList)) {
                $checked = 'checked';
            }
        }
        ?>
        <tr>
            <td class="vcenter">{!! ++$sl!!}</td>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="{!!$title!!}">
                    {!! Form::checkbox('platoon_id['.$item->id.']',$item->id, false, ['id' => $item->id, 'data-id'=>$item->id,'class'=> 'md-check company-to-paltoon-check',$checked,$disabled]) !!}
                    <label for="{!! $item->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{{$item->name}}</td>
            <td class="vcenter">{{$companyName}}</td>
            @endforeach
    </tbody>
</table>
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('companyToPlatoon') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@else
@if(empty($request->batch_id))
<div class="col-md-12">
    <div class="alert alert-danger alert-dismissable">
        <p><i class="fa fa-bell-o fa-fw"></i>@lang('label.BATCH_MUST_BE_SELECTED')</p>
    </div>
</div>
@else
<div class="col-md-12">
    <div class="alert alert-danger alert-dismissable">
        <p><i class="fa fa-bell-o fa-fw"></i>@lang('label.PLATOON_TO_BATCH_NOT_ASSIGNED')</p>
    </div>
</div>
@endif
@endif

@if (!$targetArr->isEmpty())
<script type="text/javascript">
    //    CHECK ALL
    $(document).ready(function () {
        // this code for  database 'check all' if all checkbox items are checked
        if ($('.company-to-paltoon-check:checked').length == $('.company-to-paltoon-check').length) {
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

        $('.company-to-paltoon-check').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            }

            //check 'check all' if all checkbox items are checked
            if ($('.company-to-paltoon-check:checked').length == $('.company-to-paltoon-check').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });

    });
    //    CHECK ALL
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
@endif
