<div class="row">
    <div class="col-md-10">

        <span><strong>@lang('label.BATTERY'): </strong> {!! $recruitArr['batteryInfo']->name ?? 'ALL' !!} | </span>
        <span><strong>@lang('label.SQUAD'): </strong> {!! $recruitArr['squadInfo']->name ?? 'ALL' !!} | </span>

        <span><strong>@lang('label.MODULE'): </strong>{!! $recruitArr['moduleInfo']->name ?? '' !!} | </span>
        <span><strong>@lang('label.SUBJECT'):</strong> {{ $recruitArr['subjectInfo']->name ?? '' }}</span>

    </div>
    <div class="col-md-2">
        @if (!empty($recruitArr['prevDataArr']['mark']) && empty($recruitArr['lockInfo']))
            <button type="button" class="btn red-soft pull-right" id="removeAllMark">@lang('label.REMOVE_ALL_MARKS')</button>
        @endif
    </div>
    <div class="col-md-12 margin-top-10">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" style="border-collapse: separate; border-spacing: 0px 1px;">
                <thead>
                    <tr style="outline: 0.5px solid #c3c3c3;">
                        <th class="vcenter">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                        <th class="vcenter">@lang('label.NAME')</th>
                        {{-- <th class="text-center vcenter">@lang('label.ARMS_SERVICE')</th> --}}
                        {{-- @if (!empty($bayonetFightingEvent))
                        <th class="text-center vcenter">@lang('label.COMPLETED_IN_MINUTE') <span class="text-danger"> * </span></th>
                        @endif --}}
                        <th class="text-center vcenter">@lang('label.MKS')<span class="text-danger"> * </span>
                            @if (!empty($recruitArr['eventPartWt']))
                                <p>({!! Helper::numberformat($recruitArr['eventPartWt']->mark) !!})</p>
                                {!! Form::hidden('event_part_mark', $recruitArr['eventPartWt']->mark, ['id' => 'eventPartMark']) !!}
                            @endif
                        </th>
                        <th class="text-center vcenter">@lang('label.WT') @if (!empty($recruitArr['eventPartWt']))
                                <p>({!! Helper::numberformat($recruitArr['eventPartWt']->weight) !!})</p>
                                {!! Form::hidden('event_part_wt', $recruitArr['eventPartWt']->weight, ['id' => 'eventPartWt']) !!}
                            @endif
                        </th>
                        <th class="text-center vcenter">@lang('label.REMARKS') <span class="text-danger"> * </span></th>

                        @if (!empty($boxingCourseEvent))
                            <th class="text-center vcenter">@lang('label.PHYSICAL_FITNESS') <span class="text-danger"> * </span></th>
                            <th class="text-center vcenter">@lang('label.MENTAL_COURAGE') <span class="text-danger"> * </span></th>
                            <th class="text-center vcenter">@lang('label.STATE') <span class="text-danger"> * </span></th>
                            <th class="text-center vcenter">@lang('label.OVERALL_STANDARD') <span class="text-danger"> * </span></th>
                        @endif
                        <th class="text-center vcenter">@lang('label.POSITION')</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!empty($recruitArr['recruit']))
                        <!-- check recruitArr-->
                        <?php
                        $sl = 0;
                        $disabled = !empty($recruitArr['lockInfo']) ? 'disabled' : '';
                        $eventPartId = !empty($recruitArr['lockInfo']) ? $recruitArr['lockInfo']->id : null;
                        ?>
                        @foreach ($recruitArr['recruit'] as $target)
                        @php
                        $rowOutline = in_array($target->id, $dropRct) ? 'outline: 1px solid red;' : '';
                        @endphp
                            <!-- foreach recruitArr -->
                            <tr style="{{ $rowOutline }}">
                                <td class="vcenter">{!! ++$sl !!}</td>
                                <td class="vcenter text-center">{!! $target->army_no !!}</td>
                                <td class="vcenter text-center">
                                    {!! $target->recruit_no !!}
                                    {!! Form::hidden('chest_number[' . $target->id . ']', $target->army_no, [
                                        'id' => 'recruitNo-' . $target->army_no,
                                    ]) !!}
                                </td>

                                <td class="vcenter text-center">
                                    @if (!empty($target->photo))
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}"
                                            alt="{!! $target->full_name !!}" />
                                    @else
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                            alt="{!! $target->full_name !!}" />
                                    @endif
                                </td>

                                <td class="vcenter">{!! $target->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '') !!}</td>
                                {{-- <td class="vcenter text-center">{!! $target->arms_service !!}</td> --}}
                                @if (!empty($bayonetFightingEvent))
                                    <td class="vcenter">
                                        {!! Form::text(
                                            'completed_in_minute[' . $target->id . ']',
                                            isset($recruitArr['prevDataArr']['completed_in_minute'][$target->id])
                                                ? $recruitArr['prevDataArr']['completed_in_minute'][$target->id]
                                                : null,
                                            [
                                                'id' => 'minute-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-right',
                                                'data-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $disabled,
                                            ],
                                        ) !!}
                                    </td>
                                @endif
                                <td class="vcenter">
                                    {!! Form::text(
                                        'mark[' . $target->id . ']',
                                        isset($recruitArr['prevDataArr']['mark'][$target->id])
                                            ? Helper::numberformat($recruitArr['prevDataArr']['mark'][$target->id])
                                            : null,
                                        [
                                            'id' => 'mark-' . $target->id,
                                            'class' => 'form-control integer-decimal-only text-right mark w-75',
                                            'data-id' => $target->id,
                                            'autocomplete' => 'off',
                                            $disabled,
                                        ],
                                    ) !!}
                                    {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}
                                </td>

                                <td class="vcenter">
                                    {!! Form::hidden(
                                        'weight[' . $target->id . ']',
                                        isset($recruitArr['prevDataArr']['weight'][$target->id]) ? $recruitArr['prevDataArr']['weight'][$target->id] : null,
                                        ['id' => 'weight_6-' . $target->id],
                                    ) !!}

                                    {{-- for View Purpose only --}}
                                    {!! Form::text(
                                        'weight_2[' . $target->id . ']',
                                        isset($recruitArr['prevDataArr']['weight'][$target->id])
                                            ? Helper::numberformatSpecial($recruitArr['prevDataArr']['weight'][$target->id], 2)
                                            : null,
                                        ['id' => 'weight_2-' . $target->id, 'class' => 'form-control integer-decimal-only text-right w-75', 'readonly'],
                                    ) !!}
                                </td>





                                <td class="vcenter text-center">
                                    @if (!empty($recruitArr['lockInfo']))
                                        <!-- check lock -->
                                        <span
                                            class="label label-sm tooltips label-{!! $recruitArr['remarksArr'][$recruitArr['prevDataArr']['remarks_id'][$target->id]]['label'] ?? '' !!} {!! $recruitArr['remarksArr'][$recruitArr['prevDataArr']['remarks_id'][$target->id]]['primary'] ?? '' !!}">
                                            @if (isset($recruitArr['remarksArr'][$recruitArr['prevDataArr']['remarks_id'][$target->id]]['remarks']))
                                                <!-- check prev data for specific remarks-->
                                                {!! $recruitArr['remarksArr'][$recruitArr['prevDataArr']['remarks_id'][$target->id]]['remarks'] !!}
                                                {!! Form::hidden('remarks_id[' . $target->id . ']', $recruitArr['prevDataArr']['remarks_id'][$target->id], [
                                                    'id' => 'remarksId-' . $target->id,
                                                ]) !!}
                                            @endif
                                            <!-- check prev data for specific remarks-->
                                        </span>
                                    @else
                                        {!! Form::select(
                                            'remarks_id[' . $target->id . ']',
                                            $recruitArr['remarks'],
                                            !empty($recruitArr['prevDataArr']['remarks_id'][$target->id])
                                                ? $recruitArr['prevDataArr']['remarks_id'][$target->id]
                                                : null,
                                            [
                                                'class' => 'form-control remarks',
                                                'data-recruit' => $target->id,
                                                'id' => 'remarksId-' . $target->id,
                                            ],
                                        ) !!}
                                    @endif
                                    <!-- check lock -->
                                </td>

                                <!--needed for course report-->
                                @if (!empty($boxingCourseEvent))
                                    <td class="vcenter text-center">
                                        @if (!empty($recruitArr['lockInfo']))
                                            <!-- check lock -->
                                            <span
                                                class="label label-sm tooltips label-{!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['physical_id'][$target->id]]['label'] or '' !!} {!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['physical_id'][$target->id]]['primary'] or '' !!}">
                                                @if (isset($recruitArr['valuesArr'][$recruitArr['prevDataArr']['physical_id'][$target->id]]['values']))
                                                    <!-- check prev data for specific remarks-->
                                                    {!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['physical_id'][$target->id]]['values'] !!}
                                                    {!! Form::hidden('physical_id[' . $target->id . ']', $recruitArr['prevDataArr']['physical_id'][$target->id], [
                                                        'id' => 'physicalId-' . $target->id,
                                                    ]) !!}
                                                @endif
                                                <!-- check prev data for specific remarks-->
                                            </span>
                                        @else
                                            {!! Form::select(
                                                'physical_id[' . $target->id . ']',
                                                $recruitArr['physicalArr'],
                                                !empty($recruitArr['prevDataArr']['physical_id'][$target->id])
                                                    ? $recruitArr['prevDataArr']['physical_id'][$target->id]
                                                    : null,
                                                [
                                                    'class' => 'form-control js-source-states remarks',
                                                    'data-recruit' => $target->id,
                                                    'id' => 'physicalId-' . $target->id,
                                                ],
                                            ) !!}
                                        @endif
                                    </td>
                                    <td class="vcenter text-center">
                                        @if (!empty($recruitArr['lockInfo']))
                                            <!-- check lock -->
                                            <span
                                                class="label label-sm tooltips label-{!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['mental_id'][$target->id]]['label'] or '' !!} {!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['mental_id'][$target->id]]['primary'] or '' !!}">
                                                @if (isset($recruitArr['valuesArr'][$recruitArr['prevDataArr']['mental_id'][$target->id]]['values']))
                                                    <!-- check prev data for specific remarks-->
                                                    {!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['mental_id'][$target->id]]['values'] !!}
                                                    {!! Form::hidden('mental_id[' . $target->id . ']', $recruitArr['prevDataArr']['mental_id'][$target->id], [
                                                        'id' => 'mentalId-' . $target->id,
                                                    ]) !!}
                                                @endif
                                                <!-- check prev data for specific remarks-->
                                            </span>
                                        @else
                                            {!! Form::select(
                                                'mental_id[' . $target->id . ']',
                                                $recruitArr['mentalArr'],
                                                !empty($recruitArr['prevDataArr']['mental_id'][$target->id])
                                                    ? $recruitArr['prevDataArr']['mental_id'][$target->id]
                                                    : null,
                                                [
                                                    'class' => 'form-control js-source-states remarks',
                                                    'data-recruit' => $target->id,
                                                    'id' => 'mentalId-' . $target->id,
                                                ],
                                            ) !!}
                                        @endif
                                    </td>
                                    <td class="vcenter text-center">
                                        @if (!empty($recruitArr['lockInfo']))
                                            <!-- check lock -->
                                            <span
                                                class="label label-sm tooltips label-{!! $recruitArr['resultArr'][$recruitArr['prevDataArr']['state_id'][$target->id]]['label'] or '' !!} {!! $recruitArr['resultArr'][$recruitArr['prevDataArr']['state_id'][$target->id]]['primary'] or '' !!}">
                                                @if (isset($recruitArr['resultArr'][$recruitArr['prevDataArr']['state_id'][$target->id]]['state']))
                                                    <!-- check prev data for specific remarks-->
                                                    {!! $recruitArr['resultArr'][$recruitArr['prevDataArr']['state_id'][$target->id]]['state'] !!}
                                                    {!! Form::hidden('state_id[' . $target->id . ']', $recruitArr['prevDataArr']['state_id'][$target->id], [
                                                        'id' => 'stateId-' . $target->id,
                                                    ]) !!}
                                                @endif
                                                <!-- check prev data for specific remarks-->
                                            </span>
                                        @else
                                            {!! Form::select(
                                                'state_id[' . $target->id . ']',
                                                $recruitArr['stateArr'],
                                                !empty($recruitArr['prevDataArr']['state_id'][$target->id])
                                                    ? $recruitArr['prevDataArr']['state_id'][$target->id]
                                                    : null,
                                                [
                                                    'class' => 'form-control js-source-states remarks',
                                                    'data-recruit' => $target->id,
                                                    'id' => 'stateId-' . $target->id,
                                                ],
                                            ) !!}
                                        @endif
                                    </td>
                                    <td class="vcenter text-center">
                                        @if (!empty($recruitArr['lockInfo']))
                                            <!-- check lock -->
                                            <span
                                                class="label label-sm tooltips label-{!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['overall_std_id'][$target->id]]['label'] or '' !!} {!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['overall_std_id'][$target->id]]['primary'] or '' !!}">
                                                @if (isset($recruitArr['valuesArr'][$recruitArr['prevDataArr']['overall_std_id'][$target->id]]['values']))
                                                    <!-- check prev data for specific remarks-->
                                                    {!! $recruitArr['valuesArr'][$recruitArr['prevDataArr']['overall_std_id'][$target->id]]['values'] !!}
                                                    {!! Form::hidden(
                                                        'overall_std_id[' . $target->id . ']',
                                                        $recruitArr['prevDataArr']['overall_std_id'][$target->id],
                                                        ['id' => 'overallStdId-' . $target->id],
                                                    ) !!}
                                                @endif
                                                <!-- check prev data for specific remarks-->
                                            </span>
                                        @else
                                            {!! Form::select(
                                                'overall_std_id[' . $target->id . ']',
                                                $recruitArr['ovearllStArr'],
                                                !empty($recruitArr['prevDataArr']['overall_std_id'][$target->id])
                                                    ? $recruitArr['prevDataArr']['overall_std_id'][$target->id]
                                                    : null,
                                                [
                                                    'class' => 'form-control js-source-states remarks',
                                                    'data-recruit' => $target->id,
                                                    'id' => 'overallStdId-' . $target->id,
                                                ],
                                            ) !!}
                                        @endif
                                    </td>
                                @endif

                                <td class="vcenter text-center">
                                    @if (!empty($recruitArr['prevDataArr']['mark'][$target->id]))
                                        {!! isset($recruitArr['positionArr'][$recruitArr['prevDataArr']['mark'][$target->id]])
                                            ? $recruitArr['positionArr'][$recruitArr['prevDataArr']['mark'][$target->id]]
                                            : '' !!}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <!-- foreach recruitArr -->
                    @else
                        <tr>
                            <td class="vcenter" colspan="8">@lang('label.RECRUIT_NOT_ASSIGNED_THIS_SQUAD')</td>
                        </tr>
                    @endif
                    <!-- check recruitArr-->
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <div class="row">

                @if (empty($recruitArr['lockInfo']))
                    <!-- check lockInfo -->
                    <div class="col-md-offset-5 col-md-5">
                        <button type="button" class="btn blue" id="saveAsDraft" value="1">
                            @lang('label.SAVE_AS_DRAFT')</button>
                        @canany(['br_oic', 'rect_oic'])
                            @if (empty($request->squad_id) && empty($request->battery_id))
                                <button type="button" class="btn green" id="submitBtn" value="2" data-remote="false">
                                    @lang('label.LOCK_AND_FORWARD')</button>
                            @endif
                        @endcanany

                    </div>
                @elseif(!empty($recruitArr['lockInfo']) && $recruitArr['lockInfo']->status == '1')
                    <div class="col-md-offset-5 col-md-5">
                        @canany(['br_oic', 'rect_oic'])
                            @if (empty($recruitArr['lockStatus1']))
                                @if (empty($request->squad_id) && empty($request->battery_id))
                                    <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                        href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                        data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                            class="fa fa-unlock text-white"></i>
                                        @lang('label.REQUEST_TO_UNLOCK')
                                    </a>
                                @endif
                            @else
                                <span class='label label-danger'>
                                    @lang('label.CHARACTER_ASSESSMENT_MARK_HAS_BEEN_LOCKED')
                                </span>
                            @endif
                        @endcanany
                    </div>

                    <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1" role="basic"
                        aria-hidden="true">
                        {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                        {{ Form::hidden('status', 2, ['id' => 'status']) }}
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal"
                                        aria-hidden="true"></button>
                                    <h4 class="modal-title">@lang('label.REQUEST_TO_UNLOCK')</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <div>

                                                <i class="fa fa-exclamation-triangle fa-fw"></i> @lang('label.UNLOCK_INSTRUCTION_FOR_MARK_INFO')
                                                <span class="text-danger"> *</span>
                                            </div>

                                            {{ Form::textarea('unlock_message', null, ['class' => 'form-control', 'required', 'id' => 'unlockMessage']) }}

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal"
                                        class="btn btn-outline dark">@lang('label.CANCEL')</button>
                                    <button type="button" class="btn green"
                                        id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif(!empty($recruitArr['lockInfo']) && $recruitArr['lockInfo']->status == '2')
                    <div class="col-md-12">
                        <span class="label label-danger">
                            @lang('label.REQUESTED_TO_OIC_BY') {!! $recruitArr['lockInfo']->rank .
                                ' ' .
                                $recruitArr['lockInfo']->full_name .
                                '(' .
                                $recruitArr['lockInfo']->official_name .
                                ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                        </span>
                    </div>
                @endif
                <!-- check lockInfo -->
            </div>
        </div>
    </div>
</div>


<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $(document).on("keyup", ".mark", function() {
            var recruitId = $(this).data('id');
            $('#mark-' + recruitId).css({
                'border-color': '#E1E1E1'
            });
        });

        $('.form-control.remarks').on('change', function() {
            var targetId = $(this).data('recruit');
            var selectedValue = $(this).val().toLowerCase();

            if (selectedValue !== '1' && selectedValue !== '2') {
                $('#mark-' + targetId).val('0.00');
                $('#weight_2-' + targetId).val('0.00');
                $('#weight_6-' + targetId).val('0.00');

            } else {
                $('#mark-' + targetId).val('');
                $('#weight_2-' + targetId).val('');
                $('#weight_6-' + targetId).val('');
            }
        });
    });
</script>
