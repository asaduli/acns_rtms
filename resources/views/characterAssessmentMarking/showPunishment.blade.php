<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.RECRUIT_PUNISHMENT')
            </h3>
        </div>
        <div class="modal-body">
            @if (!empty($recruitArr))
                <div class="row">
                    <div class="col-md-4 ">
                        @lang('label.TRAINING_YEAR') : <strong>{!! $recruitArr->batch->trainingYear->name !!}</strong>
                    </div>
                    <div class="col-md-4">
                        @lang('label.BATCH'): <strong>{!! $recruitArr->batch->name !!}</strong>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-md-4"> @lang('label.RECRUIT_NO'):
                        <strong>{!! $recruitArr->recruit_no !!}</strong>
                    </div>
                    <div class="col-md-4">
                        <span>@lang('label.NAME'): <strong>{!! $recruitArr->full_name !!}</strong> </span>
                    </div>
                    <div class="col-md-4">
                        <img width="50"
                            src='{{ asset($recruitArr->photo ? "public/uploads/recruit/$recruitArr->photo" : 'public/img/unknown.png') }}'
                            alt="{{ $recruitArr->full_name }}">
                    </div>
                </div>
            @endif
            <br>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.DATE')</th>
                                    <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                                    <th class="text-center vcenter">@lang('label.REMARKS')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($recruitArr->punishments->isNotEmpty())
                                    <?php $sl = 0; ?>
                                    @foreach ($recruitArr->punishments as $punishment)
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">
                                                {{ $punishment->pivot->date }}
                                            </td>
                                            <td class="vcenter text-center">
                                                {{ $punishment->name }}
                                            </td>
                                            <td> {{ $punishment->pivot->remarks }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="vcenter" colspan="5">@lang('label.NO_PUNISHMENT_FOUND')</td>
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
