<div class="modal-content">
    <div class="modal-header clone-modal-header">
        <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')" >@lang('label.CLOSE')</button>
        <div class="actions pull-right" style="margin-right:5px;">
            @if(!$borderDistanceInfo->isEmpty())
            <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
            <a class="btn btn-md btn-success vcenter" target="_blank"
               href="{!! URL('borderDistanceReport/getRectPrint?view=print&permanent_division_id='.$request->permanent_division_id.'&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id.'&permanent_district_id='.$request->permanent_district_id.'&permanent_thana_id='.$request->permanent_thana_id) !!}">
                <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
            </a>

            <a class="btn btn-warning vcenter" href="{!! URL('borderDistanceReport/getRectPrint?view=pdf&permanent_division_id='.$request->permanent_division_id.'&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id.'&permanent_district_id='.$request->permanent_district_id.'&permanent_thana_id='.$request->permanent_thana_id) !!}">
                <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                        class="fa fa-file-pdf-o"></i></span>
            </a>
            <a class="btn btn-danger vcenter" href="{!! URL('borderDistanceReport/getRectPrint?view=excel&permanent_division_id='.$request->permanent_division_id.'&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id.'&permanent_district_id='.$request->permanent_district_id.'&permanent_thana_id='.$request->permanent_thana_id) !!}">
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
                    <span>@lang('label.TRAINING_YEAR'): {{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.BATCH'): {{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span> |

                    <span>@lang('label.DIVISION'): {{!empty($request->permanent_division_id)?$divisionList[$request->permanent_division_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.DISTRICT'): {{!empty($request->permanent_district_id)?$districtList[$request->permanent_district_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.THANA'): {{!empty($request->permanent_thana_id)?$thanaList[$request->permanent_thana_id]:__('label.ALL')}}</span>
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="text-center">
                                <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                <th class="text-center vcenter">@lang('label.NAME')</th>
                                {{-- <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th> --}}
                                <th class="text-center vcenter">@lang('label.VILL_ROAD_HOUSE')</th>
                                <th class="text-center vcenter">@lang('label.POST_OFFICE')</th>
                                <th class="text-center vcenter">@lang('label.POST_CODE')</th>
                                <th class="text-center vcenter">@lang('label.BORDER_DISTANCE')<br/>(@lang('label.KM'))</th>

                            </tr>
                        </thead>
                        <tbody>
                            @if(!$borderDistanceInfo->isEmpty())
                            <?php
                            $sl = 0;
                            ?>
                            @foreach($borderDistanceInfo as $target)
                            <tr>
                                <td class="text-center vcenter">{{++$sl}}</td>
                                <td class="text-center vcenter">
                                    <?php if (!empty($target->photo)) { ?>

                                        <img width="50" height="auto" src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="{{ $target->full_name}}" />
                                         <?php } else { ?>
                                        <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png" alt="{{ $target->full_name}}" />
                                         <?php } ?>
                                </td>
                                <td class="text-center vcenter">{{$target->army_no}}</td>
                                <td class="text-center vcenter">{{$target->recruit_no}}</td>
                                <td class="text-left vcenter">{{$target->full_name}}</td>
                                {{-- <td class="text-center vcenter">{{$target->code}}</td> --}}
                                <td class="text-left vcenter">{{!empty($target->permanent_vil_road_house)?$target->permanent_vil_road_house:''}}</td>
                                <td class="text-left vcenter">{{!empty($target->permanent_post_office)?$target->permanent_post_office:''}}</td>
                                <td class="text-right vcenter">{{!empty($target->permanent_post_code)?$target->permanent_post_code:''}}</td>
                                <td class="text-right vcenter">{{!empty($target->distance)?$target->distance:''}}</td>

                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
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
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
