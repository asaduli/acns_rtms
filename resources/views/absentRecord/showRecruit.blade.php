<div class="row">
    <div id="reportBody">
        {{-- @if ($request->generate == 'true') --}}
        <div class="col-md-12">
            <div class="sample webkit-scrollbar" style="max-height: 550px;">

                <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                    <thead>
                        <tr>
                            <th rowspan="2" class="vcenter">@lang('label.SL_NO')</th>
                            <th rowspan="2" class="vcenter text-center">@lang('label.PHOTO')</th>
                            <th rowspan="2" class="vcenter text-center">@lang('label.CHEST_NO')</th>
                            <th rowspan="2" class="vcenter text-center">@lang('label.RECRUIT_NO')</th>
                            <th rowspan="2" class="vcenter">@lang('label.NAME')</th>
                            <th rowspan="2" class="vcenter text-center">@lang('label.TOTAL_ACTIVE_DAYS')</th>
                            <th class="vcenter text-center">@lang('label.TOTAL_ABSENT_DAYS')</th>
                            <th class="vcenter text-center">@lang('label.PENALTY_PER_DAY')</th>
                            <th class="vcenter text-center">@lang('label.TOTAL_WEIGHT')</th>

                            {{-- <tr>
                                            @if (!empty($rctStateArr))
                                                @foreach ($rctStateArr as $id => $state)
                                                    @if ($id > 1)
                                                        <th class="vcenter text-center">{!! $state !!}</th>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </tr> --}}
                        </tr>
                    </thead>
                    <div class="portlet-body form">
                        <tbody>

                            {!! Form::open([
                                'group' => 'form',
                                'url' => 'absentRecord',
                                'files' => true,
                                'class' => 'form-horizontal',
                                'id' => 'submitForm',
                            ]) !!}


                            {!! Form::hidden('page', Helper::queryPageStr($qpArr)) !!}
                            {{ csrf_field() }}
                            @if (!empty($recruitArr))
                                @if (!$recruitArr->isEmpty())
                                    <?php $sl = 0; ?>
                                    @foreach ($recruitArr as $target)
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">
                                                @if (!empty($target['photo']))
                                                    <img width="50" height="auto"
                                                        src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                                        alt="{!! $target['name'] !!}" />
                                                @else
                                                    <img width="50" height="auto"
                                                        src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                        alt="{!! $target['name'] !!}" />
                                                @endif
                                            </td>
                                            <td class="vcenter text-center">{!! $target['army_no'] !!}</td>
                                            <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                            <td class="vcenter">{!! $target['full_name'] !!}</td>
                                            <td class="vcenter text-center">{{ $rctStateInfo->count() }}
                                            </td>
                                            <td class="vcenter text-center  ">

                                                {!! Form::text(
                                                    'total_absent_days[' . $target->id . ']',
                                                   isset($prevData[$target->id]->total_absent_days)? $prevData[$target->id]->total_absent_days: 0,
                                                    ['id' => 'totalAbsentDays-'. $target->id, 'class' => 'form-control text-right donation-mark-wt  integer-decimal-only absent-days','data-rect-id' => $target->id,],
                                                ) !!}
                                            </td>
                                            <td class="vcenter text-center">
                                                {!! !empty($allotedTermWeight) ? Helper::numberformat($allotedTermWeight) : '' !!}
                                                {!! Form::hidden('per_penalty_wt', !empty($allotedTermWeight) ? $allotedTermWeight : null, [
                                                    'id' => 'perPenaltyWt',
                                                ]) !!}
                                            </td>

                                            <td class="vcenter text-center">
                                                {!! Form::text(
                                                    'total_weight[' . $target->id . ']',
                                                    isset($prevData[$target->id]->total_weight) ? Helper::numberFormat( $prevData[$target->id]->total_weight ): 0.0,
                                                    ['id' => 'totalWeight-' . $target->id, 'class' => 'form-control text-right donation-mark-wt','readonly'],
                                                ) !!}


                                                {!! Form::hidden('total_weight[' . $target->id . ']', isset($prevData[$target->id]->total_weight) ? $prevData[$target->id]->total_weight: 0.0, [
                                                    'id' => 'totalWeightHidden-' . $target->id,
                                                ]) !!}

                                                {!! Form::hidden('recruit_id[' . $target->id . ']', !empty($target->id) ? $target->id : null, [
                                                    'id' => 'recruitId-' . $target->id,
                                                ]) !!}

                                            </td>

                                        </tr>
                                    @endforeach
                                    <!--end foreach recruitArr-->
                                @endif
                            @else
                                <tr>
                                    <td colspan="10" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                </tr>
                            @endif
                            <!--end check recruitArr-->

                        </tbody>
                    </div>
                </table>

            </div>
        </div>


        {{-- @endif --}}
    </div>
</div>

<div>
    <div class="row">
        <div class="col-md-offset-5 col-md-12">
            <button class="btn btn-circle green" id="submitBtn" type="submit">
                <i class="fa fa-check"></i> @lang('label.SUBMIT')
            </button>
            <a href="{{ URL::to('/absentRecord' . Helper::queryPageStr($qpArr)) }}"
                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
        </div>
    </div>
</div>

{!! Form::close() !!}
</div>
<script type="text/javascript">
    $(function() {

        $("#fixTable").tableHeadFixer({
            "left": 7
        });



    });
</script>
