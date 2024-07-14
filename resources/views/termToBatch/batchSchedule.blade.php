<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="w-8">
                        <div class="md-checkbox has-success">
                            {!! Form::checkbox('check_all',1,false,['id' => 'checkAll','class'=> 'md-check']) !!} 
                            <label for="checkAll">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                    </th>
                    <th class="text-center">@lang('label.TERM')</th>
                    <th class="text-center">@lang('label.INITIAL_DATE')</th>
                    <th class="text-center">@lang('label.TERMINATION_DATE')</th>
                    <th class="text-center">@lang('label.NUMBER_OF_WEEK')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($termArr))
                @foreach($termArr as $termId => $termName)
                <?php
                $checked = in_array($termId, array_keys($prevData)) ? 'checked' : null;
                $disabled = in_array($termId, array_keys($prevData)) ? null : 'disabled';
                $title = $termDisabled =  '';
                if (!empty($prevData[$termId]['active']) && $prevData[$termId]['active'] == '1') {
                    $termDisabled = 'disabled';
                    $title = $termName . ' ' . __('label.IS_ALREADY_ACTIVE');
                }
                if (!empty($prevData[$termId]['status']) && $prevData[$termId]['status'] == '2') {
                    $termDisabled = 'disabled';
                    $title = $termName . ' ' . __('label.IS_ALREADY_CLOSED');
                }
                ?>
                <tr>
                    <td>
                        <div class="md-checkbox has-success tooltips" title="<?php echo $title ?>">
                            {!! Form::checkbox('term_id['.$termId.']', $termId,$checked,['id' => 'term-'.$termId, 'class'=> 'md-check term tooltips ', 'data-term-id' => $termId, $termDisabled]) !!}
                            <label for="term-{{ $termId }}">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                        @if(!empty($prevData[$termId]['active']) && $prevData[$termId]['active'] == '1')
                        {!! Form::hidden('term_id['.$termId.']', $termId, ['id' => 'hiddenTerm_'.$termId]) !!}
                        @endif
                    </td>
                    <td>{{ $termName }}</td>
                    <td>
                        <div class="input-group">
                            {!! Form::text('initial_date['.$termId.']', !empty($prevData[$termId])?$prevData[$termId]['initial_date']:null, ['id'=> 'initialDate-'.$termId, 'class' => 'form-control datepicker term-date initial-date', 'placeholder' => 'yyyy-mm-dd', 'readonly', $disabled, 'data-term-id' => $termId]) !!} 
                            <span class="input-group-btn">
                                <button class="btn default reset-date" type="button" remove="initialDate-{{$termId}}">
                                    <i class="fa fa-times"></i>
                                </button>
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="col-md-12">
                            <div class="input-group date ">
                                {!! Form::text('termination_date['.$termId.']', !empty($prevData[$termId])?$prevData[$termId]['termination_date']:null, ['id'=> 'terminationDate-'.$termId, 'class' => 'datepicker form-control term-date termination-date', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '',$disabled,'data-term-id' => $termId]) !!}
                                <span class="input-group-btn">
                                    <button class="btn default reset-date" type="button" remove="terminationDate-{{$termId}}">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </span>
                            </div>
                            <div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="col-md-12">
                            {!! Form::text('number_of_week['.$termId.']', !empty($prevData[$termId])?$prevData[$termId]['number_of_week']:null, ['id'=> 'noOfWeeks-'.$termId, 'class' => 'form-control number_of_week integer-only', 'readonly',$disabled]) !!}
                            <div>
                                <span class="text-danger">{{ $errors->first('number_of_week') }}</span>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="10">@lang('label.NO_TERM_FOUND')</td>
                </tr>
                @endif
            </tbody>
        </table>

        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-5 col-md-5">
                    <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit" >
                        <i class="fa fa-check"></i> @lang('label.SUBMIT')
                    </button>
                    <a href="{{ URL::to('termToBatch') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                </div>
            </div>
        </div>
    </div>
</div>
{!! Form::close() !!}

<script type="text/javascript">
    $(document).ready(function () {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });

        $('button.reset-date').click(function () {
            var remove = $(this).attr('remove');
            $('#' + remove).val('');
        });


        function allCheck() {
            if ($('.term:checked').length == $('.term').length) {
                $('#checkAll').attr('checked', true); //change 'check all' checked status to true
            }
        }
        allCheck();
        $(document).on('click', '.term', function () {
            allCheck();
        })


    })

</script>