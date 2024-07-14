<div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')" >@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.FORWARDED_STATUS')
            </h3>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-3 ">
                    @lang('label.TRAINING_YEAR') : <strong>{!! $finalArr['activeTrainingYearInfo']['name'] !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.BATCH'): <strong>{!! $finalArr['batchInfo']['name'] !!}</strong>
                </div>
				<div class="col-md-3">
                    @lang('label.TERM'): <strong>{!! $finalArr['termInfo']['name'] !!}</strong>
                </div>
            </div>
            <br />
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.CELL')</th>
                                    <th class="text-center vcenter">@lang('label.TOTAL_EVENTS')</th>
                                    <th class="text-center vcenter">@lang('label.FORWARDED_EVENTS')</th>
                                    <th class="text-center vcenter">@lang('label.PENDING_EVENTS')</th>
                                    <!--<th class="text-center vcenter">@lang('label.UNLOCK_REQ')</th>-->
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($finalArr['targetArr']))
                                <?php $sl = 0;?>
                                @foreach($finalArr['targetArr'] as $target)
                                <tr>
                                    <td class="vcenter">{!! ++$sl !!}</td>
                                    <td class="vcenter text-center">{!! $target['cell'] !!}</td>
                                    <td class="vcenter text-center">{!! $target['total_event'] !!}</td>
                                    <td class="vcenter text-center">{!! $target['forwarded_event'] !!}</td>
                                    <td class="vcenter text-center">{!! $target['pending_event'] !!}</td>
                                    <!--<td class="vcenter text-center">&nbsp;</td>-->
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td class="vcenter" colspan="5">@lang('label.PLATOON_NOT_AVAILABLE')</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" data-dismiss="modal" class="btn dark btn-outline tooltips" title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
        </div>
    </div>
</div>
