<div class="modal-content">
    <div class="modal-header clone-modal-header">
        <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')" >@lang('label.CLOSE')</button>
        <div class="actions pull-right" style="margin-right:5px;">
            @if(!$jobExpRectInfo->isEmpty())
            <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
            <a class="btn btn-md btn-success vcenter" target="_blank"
               href="{!! URL('jobExperiencedList/getRectPrint?view=print&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id) !!}">
                <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
            </a>

            <a class="btn btn-warning vcenter" href="{!! URL('jobExperiencedList/getRectPrint?view=pdf&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id) !!}">
                <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                        class="fa fa-file-pdf-o"></i></span>
            </a>
            <a class="btn btn-danger vcenter" href="{!! URL('jobExperiencedList/getRectPrint?view=excel&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id) !!}">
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
                    <span>@lang('label.BATCH'): {{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span>
                    @if(in_array(Auth::user()->group_id, [1, 2, 3]))
                    |
                    <span>@lang('label.CENTER'): {{!empty($centerId)?$centerList[$centerId]:__('label.ALL')}}</span>
                    @endif
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="text-center vcenter" rowspan="3">@lang('label.SERIAL')</th>
                                <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                                <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                <th class="text-center vcenter" rowspan="3">@lang('label.NAME')</th>
                                <th class="text-center vcenter" rowspan="3">@lang('label.ARMS_SERVICES')</th>
                                <th class="text-center vcenter" colspan="5">@lang('label.GOVT_EXPERIENCE')</th>
                            </tr>
                            <tr class="text-center">
                                <th class="vcenter" rowspan="2"> {{__('label.INSTITUTE_NAME')}} </th>
                                <th class="vcenter" rowspan="2"> {{__('label.APPOINTMENT')}} </th>
                                <th class="vcenter text-center"colspan="2"> {{__('label.DURATION')}} </th>
                                <th class="tooltips vcenter text-center" rowspan="2"> {{__('label.REMARKS')}} </th>
                            </tr>
                            <tr>
                                <th>@lang('label.FROM_DATE')</th>
                                <th>@lang('label.TO_DATE')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!$jobExpRectInfo->isEmpty())
                            <?php
                            $sl = 0;
                            ?>
                            @foreach($jobExpRectInfo as $target)
                            <tr>
                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience) ?>">{{++$sl}}</td>
                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience) ?>">
                                    <?php if (!empty($target->photo)) { ?>
                                        <img width="50" height="auto" src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="{{ $target->full_name}}" />
                                         <?php } else { ?>
                                        <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png" alt="{{ $target->full_name}}" />
                                         <?php } ?>
                                </td>
                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience) ?>">{{$target->recruit_no}}</td>
                                <td class="text-left vcenter" rowspan="<?php echo count($target->govtJobExperience) ?>">{{$target->full_name}}</td>
                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience) ?>">{{$target->code}}</td>
                                <?php
                                $i = 0;
                                ?>
                                @foreach($target->govtJobExperience as $jobExperience)
                                <?php
                                if ($i > 0) {
                                    echo '<tr>';
                                }
                                ?>
                                <td class="text-center vcenter">{{$jobExperience->institute_name}}</td>
                                <td class="text-center vcenter">{{$jobExperience->appointment}}</td>
                                <td class="text-center vcenter">{{$jobExperience->from_date}}</td>
                                <td class="text-center vcenter">{{$jobExperience->to_date}}</td>
                                <td class="text-center vcenter">{{$jobExperience->remarks}}</td>
                                <?php $i++; ?>
                                @endforeach
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="10">@lang('label.NO_DATA_FOUND')</td>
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
