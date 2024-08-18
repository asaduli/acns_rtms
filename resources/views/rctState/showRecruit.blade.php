
<div class="col-md-12">
    <table class="table table-bordered table-hover" id="dataTable">
        <thead>
            <tr>
                <th rowspan="2" class="vcenter">@lang('label.SL_NO')</th>
                <th rowspan="2" class="vcenter">@lang('label.CHEST_NO')</th>
                <th rowspan="2" class="vcenter text-center">@lang('label.RECRUIT_NO')</th>
                <th rowspan="2" class="vcenter">@lang('label.NAME')</th>
                <th rowspan="2" class="vcenter text-center">@lang('label.PHOTO')</th>
                <th class="vcenter text-center" colspan="{{ $batch->paradeStateParameters->where('type', '1')->count() }}">@lang('label.PRESENT')</th>
                <th class="vcenter text-center" colspan="{{ $batch->paradeStateParameters->where('type', '2')->count() }}">@lang('label.ABSENT')</th>
                <th rowspan="2" class="vcenter text-center">@lang('label.ABSENT_PERIOD_COUNT')</th>
                <th rowspan="2" class="vcenter text-center">@lang('label.REMARKS')</th>
            </tr>
            <tr>
                @foreach ($batch->paradeStateParameters as $paradeStateParameter)
                    <th class="vcenter text-center">{{ $paradeStateParameter->name }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($prevDataInfo->info as $student)
                <tr>
                    <td class="vcenter">{{ $loop->iteration }}</td>
                    <td class=" text-center vcenter">{{ $student->army_no }}</td>
                    <td class="text-center vcenter">{{ $student->recruit_no }}</td>
                    <td class="vcenter">{{ $student->full_name }}</td>
                    <td class="text-center vcenter">
                        <img src='{{ asset( $student->photo ? "public/uploads/recruit/$student->photo" : "public/img/unknown.png") }}'
                        alt="{{ $student->full_name }}" width="60">
                    </td>
                    @foreach ($batch->paradeStateParameters as $paradeStateParameter)
                        <td class="text-center vcenter">
                            <div class="col-md-offset-4 col-md-5">
                                <label class="radio-container">
                                    {!! Form::radio("rct_state[$student->id][parade_state]", $paradeStateParameter->id, $paradeStateParameter->id == $student->rct_state->state ? true : false, [
                                        'class' => 'check-state form-control',
                                        in_array($prevDataInfo->status,['1','2']) ? 'disabled' : null,
                                    ]) !!}
                                </label>
                            </div>
                        </td>
                    @endforeach
                    <td class="vcenter">
                        {!! Form::text("rct_state[$student->id][absent_period_count]", $student->rct_state->remarks, [
                            'class' =>  'form-control absent-period-count',
                            'readonly',
                        ]) !!}
                    </td>
                    <td class="vcenter">
                        {!! Form::text("rct_state[$student->id][remarks]", $student->rct_state->remarks, [
                            'class' =>  'form-control',
                            in_array($prevDataInfo->status,['1','2']) ? 'disabled' : null,
                        ]) !!}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($prevDataInfo->info->isNotEmpty())
        @if ($prevDataInfo->status == '0' || is_null($prevDataInfo->status))
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12 text-center">

                        <button @class(['btn',
                                        'btn btn-circle',
                                        'green' => blank($prevDataInfo->id),
                                        'forestgreen' => $prevDataInfo->id,
                                        ]) id="saveAsDraft" value="1" type="button">
                            <i class="fa fa-check"></i>
                            @if($prevDataInfo->id)
                                @lang('label.SAVE_AS_DRAFT') (@lang('label.DRAFTED'))
                            @else
                                @lang('label.SAVE_AS_DRAFT')
                            @endif
                        </button>

                        <button class="btn btn-circle red-soft" type="button" id="submitBtn" value="2">
                            <i class="fa fa-check"></i> @lang('label.LOCK')
                        </button>
                    </div>
                </div>
            </div>
        @elseif($prevDataInfo->status == '1')
            <div class="col-md-12 text-center">
                <a class="btn btn-md btn-danger tooltips" data-toggle="modal" href="#unlockReqModal"
                    data-placement="top" data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                        class="fa fa-unlock text-white">
                    </i> @lang('label.REQUEST_TO_UNLOCK')
                </a>
            </div>
            <div id="unlockReqModal" class="modal fade" tabindex="-1" role="basic" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                            <h4 class="modal-title">@lang('label.REQUEST_TO_UNLOCK')</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <p>@lang('label.UNLOCK_INSTRUCTION_FOR_RECT_STATE') <span class="text-danger"> *</span></p>
                                    {{ Form::textarea('unlock_message', null, ['class' => 'form-control', 'required', 'id' => 'unlockMessage']) }}
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal"
                                class="btn btn-outline dark">@lang('label.CANCEL')</button>
                            <button type="button" class="btn green" id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($prevDataInfo->status == '2')
            <div class="col-md-12 text-center">
                <span class="label label-danger">
                    @lang('label.REQUESTED_TO_UNLOCK_BY') {!! $prevDataInfo->rank . ' ' . $prevDataInfo->full_name . ' ( ' . $prevDataInfo->official_name . ' ) ' !!} @lang('label.ON') {!! Helper::formatDate($prevDataInfo->unlock_request_at) !!}
                    @lang('label.AT') {!! Helper::formatTime($prevDataInfo->unlock_request_at) !!}
                </span>
            </div>
        @endif
    @endif

</div>
<script type="text/javascript">

    var mappedAbsentPeriodCount = {{ Js::from($batch->paradeStateParameters->pluck('pivot')->keyBy('parade_state_parameter_id')) }}

    $(function() {

        $('#dataTable').dataTable({
            "paging": false,
            "info": false,
            "scrollY": 300,
            "scrollX": true,
            "autoWidth": false,
            // "language": {
            //     "search": " Search Keyword : "
            // },
            "initComplete": function (settings, json) {
                setTimeout(function(){
                   $.fn.dataTable.tables( {visible: true, api: true} ).columns.adjust();
                }, 1500);
            },
            // drawCallback: function (settings) {
            //     // console.log('DataTables has redrawn the table');
            //     setTimeout(function(){
            //        $.fn.dataTable.tables( {visible: true, api: true} ).columns.adjust();
            //     }, 500);
            // }
        });


        $('.check-state').change(function(){
            $(this).parents('tr').find('td input.absent-period-count').val(mappedAbsentPeriodCount[this.value].absent_period_count)
        });


    });
</script>
