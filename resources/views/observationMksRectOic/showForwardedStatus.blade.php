<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.CHARACTER_ASSESSMENT_STATUS')
            </h3>
        </div>
        <div class="modal-body">
            <div class="row">
                {{-- <div class="col-md-3 ">
                @lang('label.TRAINING_YEAR') : <strong>{!! $finalArr['activeTrainingYearInfo']['name'] !!}</strong>
            </div> --}}
                <div class="col-md-3">
                    @lang('label.BATCH'): <strong>{!! !empty($batchName) ? $batchName : '' !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.BATTERY'): <strong>{!! !empty($batteryName) ? $batteryName : __('label.ALL_BATTERY') !!} </strong>
                </div>

                <div class="col-md-3">
                    @lang('label.SQUAD'): <strong>{!! !empty($squadName) ? $squadName : __('label.ALL_SQUAD') !!} </strong>
                </div>
            </div>
            <br />
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center vcenter">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.ROLE')</th>
                                    <th class="text-center vcenter">@lang('label.STATUS')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($targetArr))
                                    <?php $sl = 0; ?>
                                    @foreach ($targetArr as $target)
                                        <tr>
                                            <td class="vcenter text-center">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">{!! $target['name'] !!}</td>
                                            <td class="vcenter text-center">

                                                @if (in_array($target['id'], $forwardedCharAssessment->toArray()))
                                                    @lang('label.FORWARDED')
                                                @else
                                                    @lang('label.PENDING')
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="vcenter" colspan="5">@lang('label.NO_DATA_AVAILABLE')</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" data-dismiss="modal" class="btn dark btn-outline tooltips"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
        </div>
    </div>
</div>
