<div class="modal-lg modal-dialog">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.PROGRESS_DETAILS')
            </h3>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-4 ">
                    @lang('label.TRAINING_YEAR') : <strong>{!! $activeTrainingYear->name ?? '' !!}</strong>
                </div>
                <div class="col-md-4">
                    @lang('label.BATCH'): <strong>{!! $activeBatch->name ?? '' !!}</strong>
                </div>
                @if ($termIdReq != null)
                    <div class="col-md-4">
                        @lang('label.TERM'): <strong>{!! $term ?? '' !!}</strong>
                    </div>
                @endif
            </div>
            <br />
            @if (empty($termIdReq))
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">


                            @if (!empty($termArr))
                                @foreach ($termArr as $termId => $termName)
                                    <table class="table table-bordered table-hover">
                                        <div>
                                            <h4 class="text-center bold">{{ $termName }}</h4> <br>
                                        </div>
                                        <thead>
                                            <tr>
                                                <th class="vcenter">@lang('label.SL_NO')</th>
                                                <th class="text-center vcenter">@lang('label.EVENT')</th>
                                                <th class="text-center vcenter">@lang('label.TOTAL_EVENTS')</th>
                                                <th class="text-center vcenter">@lang('label.FORWARDED_EVENTS')</th>
                                                <th class="text-center vcenter">@lang('label.PENDING_EVENTS')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($eventWithParticularWtDistrArr[$termId]))
                                                <?php $sl = 0; ?>
                                                @foreach ($eventWithParticularWtDistrArr[$termId] as $eventId => $info)
                                                    {{-- {{ dd($eventId) }} --}}
                                                    <tr>
                                                        <td class="vcenter">{!! ++$sl !!}</td>
                                                        <td class="vcenter text-center">{!! isset($eventArr[$eventId]) ? $eventArr[$eventId] : '' !!}</td>
                                                        <?php
                                                        $totalEvent = $lockedEvent = $remainingEvent = 0;
                                                        if (is_array($info)) {
                                                            $totalEvent = count($info);
                                                        } else {
                                                            $totalEvent = 1;
                                                        }

                                                        if (isset($eventWithParticularLockArr[$termId][$eventId])) {
                                                            if (is_array($eventWithParticularLockArr[$termId][$eventId])) {
                                                                $lockedEvent = count($eventWithParticularLockArr[$termId][$eventId]);
                                                            } else {
                                                                $lockedEvent = 1;
                                                            }
                                                        } else {
                                                            $lockedEvent = 0;
                                                        }

                                                        $remainingEvent = $totalEvent - $lockedEvent;
                                                        ?>

                                                        <td class="vcenter text-center">
                                                            {{ $totalEvent }}
                                                        </td>
                                                        <td class="vcenter text-center">
                                                            {{ $lockedEvent }}
                                                        </td>
                                                        <td class="vcenter text-center">{{ $remainingEvent }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td class="vcenter" colspan="5">@lang('label.DATA_NOT_FOUND')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                @endforeach
                            @endif

                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            @if (!empty($characterAssessmentCount) || !empty($obsnCount))
                                <table class="table table-bordered table-hover">
                                    <div>
                                        <h4 class="text-center bold">@lang('label.CHARACTER_ASSESSMENT') & @lang('label.OBSERVATION_MARKS')</h4><br>
                                    </div>
                                    <thead>
                                        <tr>
                                            <th class="vcenter">@lang('label.SL_NO')</th>
                                            <th class="text-center vcenter">@lang('label.ASSESSMENT')</th>
                                            <th class="text-center vcenter">@lang('label.TOTAL') @lang('label.ASSESSMENT')</th>
                                            <th class="text-center vcenter">@lang('label.FORWARDED') @lang('label.ASSESSMENT')</th>
                                            <th class="text-center vcenter">@lang('label.PENDING') @lang('label.ASSESSMENT')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="vcenter">{!! 1 !!}</td>
                                            <td class="vcenter text-center">@lang('label.CHARACTER_ASSESSMENT')</td>
                                            <td class="vcenter text-center">
                                                {{ $characterAssessmentCount }}
                                            </td>
                                            <td class="vcenter text-center">
                                                {{ $characterAssessmentLockCount }}
                                            </td>
                                            <td class="vcenter text-center">
                                                {{ $characterAssessmentCount - $characterAssessmentLockCount }}</td>
                                        </tr>

                                        <tr>
                                            <td class="vcenter">{!! 2 !!}</td>
                                            <td class="vcenter text-center">@lang('label.OBSERVATION_MARKS')</td>
                                            <td class="vcenter text-center">
                                                {{ $obsnCount }}
                                            </td>
                                            <td class="vcenter text-center">
                                                {{ $obsnLockCount }}
                                            </td>
                                            <td class="vcenter text-center">{{ $obsnCount - $obsnLockCount }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            @endif

                        </div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="vcenter">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter">@lang('label.EVENT')</th>
                                        <th class="text-center vcenter">@lang('label.TOTAL_EVENTS')</th>
                                        <th class="text-center vcenter">@lang('label.FORWARDED_EVENTS')</th>
                                        <th class="text-center vcenter">@lang('label.PENDING_EVENTS')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($eventWithParticularWtDistrArr[$termIdReq]))
                                        <?php $sl = 0; ?>
                                        @foreach ($eventWithParticularWtDistrArr[$termIdReq] as $eventId => $info)
                                            <tr>
                                                <td class="vcenter">{!! ++$sl !!}</td>
                                                <td class="vcenter text-center">{!! isset($eventArr[$eventId]) ? $eventArr[$eventId] : '' !!}</td>
                                                <?php
                                                $totalEvent = $lockedEvent = $remainingEvent = 0;
                                                if (is_array($info)) {
                                                    $totalEvent = count($info);
                                                } else {
                                                    $totalEvent = 1;
                                                }

                                                if (isset($eventWithParticularLockArr[$termIdReq][$eventId])) {
                                                    if (is_array($eventWithParticularLockArr[$termIdReq][$eventId])) {
                                                        $lockedEvent = count($eventWithParticularLockArr[$termIdReq][$eventId]);
                                                    } else {
                                                        $lockedEvent = 1;
                                                    }
                                                } else {
                                                    $lockedEvent = 0;
                                                }

                                                $remainingEvent = $totalEvent - $lockedEvent;
                                                ?>

                                                <td class="vcenter text-center">
                                                    {{ $totalEvent }}
                                                </td>
                                                <td class="vcenter text-center">
                                                    {{ $lockedEvent }}
                                                </td>
                                                <td class="vcenter text-center">{{ $remainingEvent }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td class="vcenter" colspan="5">@lang('label.DATA_NOT_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

        </div>
        <div class="modal-footer">
            <button type="button" data-dismiss="modal" class="btn dark btn-outline tooltips"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
        </div>
    </div>
</div>
