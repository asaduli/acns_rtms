<div class="modal-content">
    <div class="modal-header clone-modal-header">
        <button type="button" class="btn white pull-right tooltips" data-dismiss="modal"
            title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
        <div class="actions pull-right" style="margin-right:5px;">
            @if (!empty($recruitArr))
                <?php $oparator = count($_GET) ? '&' : '?'; ?>
                <a class="btn btn-md btn-success vcenter" target="_blank" href="{!! URL(
                    'zonalState/getRectPrint?view=print&permanent_division_id=' .
                        $request->permanent_division_id .
                        '&training_year_id=' .
                        $request->training_year_id .
                        '&batch_id=' .
                        $request->batch_id .
                        '&center_id=' .
                        $request->center_id .
                        '&permanent_district_id=' .
                        $request->permanent_district_id .
                        '&permanent_thana_id=' .
                        $request->permanent_thana_id,
                ) !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                </a>

                <a class="btn btn-warning vcenter" href="{!! URL(
                    'zonalState/getRectPrint?view=pdf&permanent_division_id=' .
                        $request->permanent_division_id .
                        '&training_year_id=' .
                        $request->training_year_id .
                        '&batch_id=' .
                        $request->batch_id .
                        '&center_id=' .
                        $request->center_id .
                        '&permanent_district_id=' .
                        $request->permanent_district_id .
                        '&permanent_thana_id=' .
                        $request->permanent_thana_id,
                ) !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                </a>
                <a class="btn btn-danger vcenter" href="{!! URL(
                    'zonalState/getRectPrint?view=excel&permanent_division_id=' .
                        $request->permanent_division_id .
                        '&training_year_id=' .
                        $request->training_year_id .
                        '&batch_id=' .
                        $request->batch_id .
                        '&center_id=' .
                        $request->center_id .
                        '&permanent_district_id=' .
                        $request->permanent_district_id .
                        '&permanent_thana_id=' .
                        $request->permanent_thana_id,
                ) !!}">
                    <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                </a>
            @endif
        </div>
        <h3 class="modal-title text-center">
            @lang('label.RECT_LIST')
        </h3>

    </div>
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                    <span>@lang('label.TRAINING_YEAR'):
                        {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                    |
                    <span>@lang('label.BATCH'):
                        {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span> |
                    <span>@lang('label.DIVISION'):
                        {{ !empty($request->permanent_division_id) ? $divisionList[$request->permanent_division_id] : __('label.ALL') }}</span>
                    |
                    <span>@lang('label.DISTRICT'):
                        {{ !empty($request->permanent_district_id) ? $districtList[$request->permanent_district_id] : __('label.ALL') }}</span>
                    |
                    <span>@lang('label.THANA'):
                        {{ !empty($request->permanent_thana_id) ? $thanaList[$request->permanent_thana_id] : __('label.ALL') }}</span>
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="center">
                                <th class="vcenter text-center">@lang('label.SL_NO')</th>
                                <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                <th class="vcenter text-center">@lang('label.NAME')</th>
                                {{-- <th class="vcenter text-center">@lang('label.ARMS_SVC')</th> --}}
                                <th class="vcenter text-center">@lang('label.RECRUIT_TRADE')</th>
                                <th class="vcenter text-center">@lang('label.TRADE')</th>
                                <th class="text-center vcenter">@lang('label.MOBILE')</th>
                            </tr>
                        </thead>
                        <tbody id="exerciseData">
                            @if (!empty($recruitArr))
                                <?php $sl = 0; ?>
                                @foreach ($recruitArr as $item)
                                    <tr>
                                        <td class="vcenter text-center">{!! ++$sl !!}</td>
                                        <td class="vcenter text-center">
                                            @if (!empty($item->photo))
                                                <img width="50" height="60"
                                                    src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $item->photo !!}"
                                                    alt="{!! $item->full_name !!}" />
                                            @else
                                                <img width="50" height="60"
                                                    src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                    alt="{!! $item->full_name !!}" />
                                            @endif
                                        </td>
                                        <td class="vcenter text-center">{!! $item->army_no !!}</td>
                                        <td class="vcenter text-center">{!! $item->recruit_no !!}</td>
                                        <td class="vcenter text-left">{!! $item->full_name !!}</td>
                                        {{-- <td class="vcenter text-left">{!! $item->arms_name !!}</td> --}}
                                        <td class="vcenter text-left">{!! !empty($recruitTradeArr[$item->recruit_trade]) ? $recruitTradeArr[$item->recruit_trade] : null !!}</td>
                                        <td class="vcenter text-left">{!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.NOT_ASSIGNED_TRADE') !!}</td>
                                        <td class="vcenter text-left">{!! $item->mobile_no !!}</td>
                                @endforeach
                            @else
                                <tr>
                                    <th colspan="2" class="text-center text-danger">
                                        @lang('label.NO_DATA_FOUND')
                                    </th>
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
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
