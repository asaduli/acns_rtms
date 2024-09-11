@if (!empty($moduleInfo->weight))
    <div class="row">
        <div class="col-md-12">
            <label class="control-label col-md-4" for="batchId">@lang('label.MODULE') :</label>
            <div class="col-md-4">

                <div class="control-label pull-left"> <strong> {!! $moduleInfo->name !!} <span
                            class="text-danger">(@lang('label.TOTAL_WT') : {!! $moduleInfo->weight !!})</span> </strong></div>
                {!! Form::hidden('module_id', $moduleInfo->id, ['id' => 'moduleId']) !!}
                {!! Form::hidden('module_weight', $moduleInfo->weight, ['id' => 'moduleWt']) !!}



            </div>
        </div>
        @if (empty($msg))
            <div class="col-md-10">
                <div class="pull-right">
                    <button class="btn green-jungle" id="removeBtn" type="button">
                        <i class="fa fa-trash"></i> @lang('label.REMOVE_MARK')
                    </button>
                </div>
            </div>
        @endif
    </div>
    @if (!empty($msg))
        <div class="alert alert-danger alert-dismissable margin-top-10">
            <p><i class="fa fa-bell-o fa-fw"></i>{!! $msg !!}</p>
        </div>
    @endif
    <div class="row">
        <div class="col-md-12">&nbsp;</div>
    </div>
    <div class="row">
        <div class="col-md-offset-2 col-md-8">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center vcenter bg-default" colspan="4">@lang('label.DONATION_MKS_LIMIT')</th>
                    </tr>
                    <tr>
                        <th class="vcenter">@lang('label.ROLE')</th>
                        <th class="text-center vcenter">@lang('label.MARKS')</th>
                        <th class="text-center vcenter">@lang('label.WT')</th>

                    </tr>
                </thead>
                <tbody>
                    @isset($observerList)
                        @php
                            $totalMark = 0;
                            $totalWeight = 0;
                        @endphp

                        @foreach ($observerList as $id => $observerName)
                            <tr>

                                <td class="vcenter">{{ $observerName }}<span class="text-danger"> *</span></td>

                                <td class="vcenter ">
                                    <div>
                                        {!! Form::text(
                                            'mark[' . $id . ']',
                                            !empty($previousData[$id]['marks']) ? Helper::numberFormat($previousData[$id]['marks']) : null,
                                            ['id' => 'wt-' . $id, 'class' => 'form-control integer-decimal-only mark text-center', $disabled],
                                        ) !!}
                                    </div>
                                </td>
                                <td class="vcenter ">
                                    <div>
                                        {!! Form::text(
                                            'weight[' . $id . ']',
                                            !empty($previousData[$id]['weight']) ? $previousData[$id]['weight'] : null,
                                            ['id' => 'wt-' . $id, 'class' => 'form-control integer-decimal-only weight text-center', $disabled],
                                        ) !!}
                                    </div>
                                    @php
                                        $totalMark += $previousData[$id]['marks'] ?? 0;
                                        $totalWeight += $previousData[$id]['weight'] ?? 0;
                                    @endphp


                            </tr>
                        @endforeach
                    @endisset

                    <tr>
                        <td class="vcenter text-right">
                            <div class="bold"> @lang('label.TOTAL') :</div>
                        </td>
                        <td class="vcenter text-center">
                            <strong><span id="totalMark"> {{ Helper::numberFormat($totalMark) }}</span></strong>
                        </td>
                        <td class="vcenter text-center">
                            <strong><span id="totalWt">
                                    {{ Helper::numberFormatSpecial($totalWeight, 6) }}</span></strong>
                        </td>

                    </tr>
                </tbody>
            </table>
            @if (empty($msg))
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-5">
                            <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                                <i class="fa fa-check"></i> @lang('label.SUBMIT')
                            </button>
                            <a href="{{ URL::to('observationWtDistr') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-danger alert-dismissable text-center">
        <p><strong> @lang('label.OBSERVATION_WT_NOT_SET')</strong></p>
    </div>
@endif
<script type="text/javascript">
    $('.mark').keyup(function(e) {
        var sum = 0;
        $.each($('.mark'), function() {
            sum += +$(this).val();
        });

        $('#totalMark').html(sum.toFixed(2));
    });


    $('.weight').keyup(function(e) {
        var moduleWt = $('#moduleWt').val();
        var sum = 0;
        $.each($('.weight'), function() {
            sum += +$(this).val();
        });

        $('#totalWt').html(sum.toFixed(6));


        if (moduleWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.OBSERVATION_TOTAL_WT_SHOULD_BE'); ?>' + moduleWt,
            });
            $(this).val('');
            $('#totalWt').html('');
            return false;
        }
    });
</script>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
