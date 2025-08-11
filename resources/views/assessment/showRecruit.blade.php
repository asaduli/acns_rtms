<div class="row">
    <div class="col-md-10">

        <span><strong>@lang('label.BATTERY'): </strong> {!! $recruitArr['batteryInfo']->name ?? 'ALL' !!} | </span>
        <span><strong>@lang('label.SQUAD'): </strong> {!! $recruitArr['squadInfo']->name ?? 'ALL' !!} | </span>
        <span><strong>@lang('label.SUBJECT'):</strong> {{ $recruitArr['subjectInfo']->name ?? '' }}</span>

    </div>

    <div class="row pull-right">
        @if(empty($recruitArr['lockInfo']))
        <div class="col-md-3 ">
        <a href="#setMksModal" class="btn btn-circle bg-green-steel  tooltips" data-toggle="modal" title="@lang('label.SET_MKS')">@lang('label.SET_MKS') <i class="fa fa-pencil-square-o"></i> </a>
       </div>
       @endif

      <div class="col-md-2 col-md-offset-1">
        @if (!empty($recruitArr['prevDataArr']['mark']) && empty($recruitArr['lockInfo']))
            <button type="button" class="btn btn-circle red-soft " id="removeAllMark">@lang('label.REMOVE_ALL_MARKS') <i class="fa fa-times"></i></button>
        @endif
    </div>

    </div>
   
    

    <div class="col-md-12 margin-top-10">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" style="border-collapse: separate; border-spacing: 0px 1px;">
                <thead>
                    <tr style="outline: 0.5px solid #c3c3c3;">
                        <th class="vcenter">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                        <th class="vcenter">@lang('label.NAME')</th>
                        <th class="text-center vcenter">@lang('label.MKS')<span class="text-danger"> * </span>
                            @if (!empty($recruitArr['eventPartWtInfo']))
                                <p>({!! Helper::numberformat($recruitArr['eventPartWtInfo']['mark']) !!})</p>
                                {!! Form::hidden('event_part_mark', $recruitArr['eventPartWtInfo']['mark'], ['id' => 'eventPartMark']) !!}
                            @endif
                        </th>
                        <th class="text-center vcenter">@lang('label.WT')
                             @if (!empty($recruitArr['eventPartWtInfo']))
                                <p>({!! Helper::numberformat($recruitArr['eventPartWtInfo']['weight']) !!})</p>
                                {!! Form::hidden('event_part_wt', $recruitArr['eventPartWtInfo']['weight'], ['id' => 'eventPartWt']) !!}
                            @endif
                        </th>
                        <th class="text-center vcenter">@lang('label.REMARKS') <span class="text-danger"> * </span></th>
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
                        $rowOutline = in_array($target->id, $dropDraftedRecruits) ? 'outline: 0.5px solid #e84b17' : '';
                        @endphp
                            <!-- foreach recruitArr -->
                            <tr style="{{ $rowOutline }}">
                                <td class="vcenter">{!! ++$sl !!}</td>
                                {{-- <td class="vcenter text-center">{!! $target->army_no !!}</td> --}}
                                <td class="vcenter text-center">
                                    {!! $target->recruit_no !!}
                                    {!! Form::hidden('recruit_number[' . $target->id . ']', $target->recruit_no, [
                                        'id' => 'recruitNo-' . $target->recruit_no,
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
                 
                                <td class="vcenter">
                                    {!! Form::text(
                                        'mark[' . $target->id . ']',
                                        isset($recruitArr['prevDataArr']['mark'][$target->id])
                                            ? Helper::numberformat($recruitArr['prevDataArr']['mark'][$target->id])
                                            : null,
                                        [
                                            'id' => 'mark-' . $target->id,
                                            'class' => 'form-control  text-right mark w-75',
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
                                        ['id' => 'weight_6-' . $target->id,'tabindex'=>-1],
                                    ) !!}

                                    {{-- for View Purpose only --}}
                                    {!! Form::text(
                                        'weight_2[' . $target->id . ']',
                                        isset($recruitArr['prevDataArr']['weight'][$target->id])
                                            ? Helper::numberformatSpecial($recruitArr['prevDataArr']['weight'][$target->id], 2)
                                            : null,
                                        ['id' => 'weight_2-' . $target->id, 'class' => 'form-control integer-decimal-only text-right w-75', 'readonly','tabindex'=>-1],
                                    ) !!}
                                </td>

                                <td class="vcenter text-center">
                                    @if (!empty($recruitArr['lockInfo']))

                                    @php
                                        switch ($recruitArr['prevDataArr']['remarks_id'][$target->id]??0) {
                                            case 1:
                                                $label = 'primary';
                                                break;
                                            case 2:
                                             $label = 'danger';
                                            break;  
                                             case 3:
                                             $label = 'warning';
                                            break;  
                                             case 4:
                                             $label = 'info';
                                            break;  
                                             case 5:
                                             $label = 'warning';
                                            break;  
                                             case 6:
                                             $label = 'primary';
                                            break;  
                                             case 7:
                                             $label = 'info';
                                            break;  

                                            default:
                                                $label ="default";
                                                break;
                                        }
                                    @endphp
                                     
                                        <!-- check lock -->
                                        <span
                                            class="label label-sm tooltips label-{{ $label }}">
                                            @if (isset($recruitArr['prevDataArr']['remarks_id'][$target->id]))
                                                <!-- check prev data for specific remarks-->
                                                {!! $recruitArr['remarksArr'][$recruitArr['prevDataArr']['remarks_id'][$target->id]] ?? '' !!}

                                            @endif
                                            <!-- check prev data for specific remarks-->
                                        </span>
                                    @else
                                        {!! Form::select(
                                            'remarks_id[' . $target->id . ']',
                                            $recruitArr['remarksArr'],
                                            !empty($recruitArr['prevDataArr']['remarks_id'][$target->id])
                                                ? $recruitArr['prevDataArr']['remarks_id'][$target->id]
                                                : null,
                                            [
                                                'class' => 'form-control remarks',
                                                'data-recruit' => $target->id,
                                                'id' => 'remarksId-' . $target->id,
                                                'tabindex'=>-1,
                                            ],
                                        ) !!}
                                    @endif
                                    <!-- check lock -->
                                </td>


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
    // $(document).ready(function() {
    //     $(document).on("keyup", ".mark", function() {
    //         var recruitId = $(this).data('id');
    //         $('#mark-' + recruitId).css({
    //             'border-color': '#E1E1E1'
    //         });
    //     });

    //     $('.form-control.remarks').on('change', function() {
    //         var targetId = $(this).data('recruit');
    //         var selectedValue = $(this).val().toLowerCase();

    //         if (selectedValue !== '1' && selectedValue !== '2') {
    //             $('#mark-' + targetId).val('0.00');
    //             $('#weight_2-' + targetId).val('0.00');
    //             $('#weight_6-' + targetId).val('0.00');

    //         } else {
    //             $('#mark-' + targetId).val('');
    //             $('#weight_2-' + targetId).val('');
    //             $('#weight_6-' + targetId).val('');
    //         }
    //     });
    // });
</script>
