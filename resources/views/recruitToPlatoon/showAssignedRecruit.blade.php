<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.ASSIGNED_RECRUIT_LIST')
            </h3>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-3 ">
                    @lang('label.TRAINING_YEAR') : <strong>{!! $activeTrainingYearInfo->name !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.BATCH'): <strong>{!! $batchInfo->name !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.TERM'): <strong>{!! $termInfo->name !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.PLATOON'):<strong>{!! $platoonInfo->name !!}</strong>
                </div>
            </div>
            <br />
            <br>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                    <th class="vcenter">@lang('label.NAME')</th>
                                    <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                    <th class="text-center vcenter">@lang('label.EMAIL')</th>
                                    <th class="text-center vcenter">@lang('label.PHONE')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!$targetArr->isEmpty())
                                <?php $sl = 0; ?> @foreach($targetArr as $target)
                                <tr>
                                    <td class="vcenter">{!! ++$sl !!}</td>
                                    <td class="vcenter text-center">
                                        @if(!empty($target->photo))
                                        <img width="50" height="60" src="{!! URL::to('/') !!}/public/uploads/recruit/{{ $target->photo }}" alt="{!! $target->full_name !!}"
                                        /> @else
                                        <img width="50" height="60" src="{!! URL::to('/') !!}/public/img/unknown.png" alt="{!! $target->full_name !!}" />                                        @endif
                                    </td>
                                    <td class="vcenter text-center">{!! $target->recruit_no !!} </td>
                                    <td class="vcenter">{!! $target->full_name .' ('. $target->nick_name .')' !!}</td>
                                    <td class="vcenter text-center">{!! $target->arms_service !!}</td>
                                    <td class="vcenter text-center">{!! $target->email !!}</td>
                                    <td class="vcenter text-center">{!! $target->mobile_no !!}</td>
                                </tr>
                                @endforeach @else
                                <tr>
                                    <td class="vcenter" colspan="7">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
