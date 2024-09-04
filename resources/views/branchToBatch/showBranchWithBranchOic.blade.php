<table class="table table-bordered table-hover table-responsive">
    <thead>
        <tr>
            <th>

                @php
                    // if(sizeof($prevDataList) == sizeof($disableBranch)){
                    if(!empty($disableBranch)){
                        $checkAllDisabled = 'disabled';
                    }else{
                        $checkAllDisabled = '';
                    }


                @endphp
                <div class="md-checkbox has-success">
                    {!! Form::checkbox('check_all', 1, false, ['id' => 'checkAll', 'class' => 'md-check checkbox-modifier',$checkAllDisabled]) !!}
                    <label for="checkAll">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </th>
            <th class="center text-center ">@lang('label.BRANCH')</th>
            <th class="center text-center ">@lang('label.BRANCH_OIC')</th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($branchList))
            @foreach ($branchList as $branchKey => $branch)
                <?php
                //check and show previous value
                $checkDisabled = array_key_exists($branchKey, $disableBranch) ? 'disabled' : '';
                $title = array_key_exists($branchKey, $disableBranch) ? $disableBranch[$branchKey] . ' ' . __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') : '';
                $checked = '';
                // $disabled = array_key_exists($branchKey, $disableBranch) ? 'disabled' : '';
                $disabled = 'disabled';

                if (!empty($prevDataList)) {
                    if (array_key_exists($branchKey, $prevDataList)) {
                        $checked = 'checked';
                         $disabled = array_key_exists($branchKey, $disableBranch) ? 'disabled' : '';                
                    }
                }

                
                ?>
                <tr>

                    <td class="vcenter">
                        <div class="md-checkbox has-success tooltips " title="{!! $title !!}">
                            {!! Form::checkbox('branch_id[' . $branchKey . ']', $branchKey, $checked, [
                                'id' => $branchKey,
                                'data-id' => $branchKey,
                                'class' => 'md-check branch-check',
                                $checkDisabled,
                            ]) !!}
                            <label for="{!! $branchKey !!}">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                    </td>
                    <td class="vcenter text-center">{!! $branch !!}</td>
                    <td class="vcenter text-center">
                        <div class="form-group">
                            <div class="col-md-9">
                                <select class="form-control js-source-states oic-list"
                                    name="branch_oic_id[{!! $branchKey !!}]"
                                    id="branch-{!! $branchKey !!}" {{ $disabled }}>
                                    
                                    <?php $i = 0; ?>
                                    @foreach ($branchOicList as $oicKey => $oicValue)
                                        <?php
                                        $selectData = !empty($prevDataList[$branchKey]) ? $prevDataList[$branchKey] : '0';
                                        $optionId = $i == 0 ? '0' : $oicKey;
                                        $i++;
                                        ?>
                                        <option value="{!! $oicKey !!}" id="{!! $branchKey . '-' . $optionId !!}"
                                            data-branch-id="{!! $branchKey !!}"
                                            data-option-id="{!! $optionId !!}" <?php
                                            if ($selectData == $oicKey) {
                                                echo 'selected="selected"';
                                            } else {
                                                echo '';
                                            }
                                            ?>>
                                            {!! $oicValue !!}
                                        </option>
                                        
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </td>
            @endforeach
        @endif
    </tbody>
</table>

<div class="form-actions">
    <div class="row">
        <div class="col-md-offset-5 col-md-5">
            <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                <i class="fa fa-check"></i> @lang('label.SUBMIT')
            </button>
            <a href="{{ URL::to('branchToSubject') }}"
                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
        </div>
    </div>
</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {

        $('#checkAll').change(function() { //'check all' change
            if (this.checked) {
                $('.branch-check').prop('checked', $(this).prop(
                    'checked')); //change all 'checkbox' checked status
                $(".oic-list").prop('disabled', false);
            } else {
                $(".branch-check").each(function() {
                    this.checked = false;
                });
                $(".oic-list").prop('disabled', true);
            }

        });

        $('.branch-check').change(function() {
            if (this.checked == false) { //if this item is unchecked
                $('#checkAll')[0].checked = false; //change 'check all' checked status to false
                var branchId = $(this).data('id');
                $("#branch-" + branchId).prop('disabled', true);
            } else {
                var branchId = $(this).data('id');
                $("#branch-" + branchId).prop('disabled', false);
            }

            //check 'check all' if all checkbox items are checked
            if ($('.branch-check:checked').length == $('.branch-check').length) {
                $('#checkAll')[0].checked = true; //change 'check all' checked status to true
            }
        });

        var selections = [];
            $('select.oic-list option:selected').each(function() {
                if ($(this).val() != '0') {
                    var optionId = $(this).attr('data-option-id');
                    selections.push(optionId);
                }
            });

            $('select.oic-list option').each(function() {
                $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this).is(":selected"));
            });

            $(document).on('change', 'select.oic-list', function() {
                var selections = [];
                $('select.oic-list option:selected').each(function() {
                    if ($(this).val() != '0') {
                        var optionId = $(this).attr('data-option-id');
                        selections.push(optionId);
                    }
                });

                $('select.oic-list option').each(function() {
                    $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this)
                        .is(":selected"));
                });
                $("select.js-source-states").select2({
                    width: '100%'
                });
            });
    });
</script>

