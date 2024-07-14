<div class="modal-content">
    <div class="modal-header clone-modal-header">
        <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')" >@lang('label.CLOSE')</button>
        <div class="actions pull-right" style="margin-right:5px;">
            @if(!$academicLevelInfo->isEmpty())
            <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
            <a class="btn btn-md btn-success vcenter" target="_blank"
               href="{!! URL('academicReport/getRectPrint?view=print&division='.$request->division.'&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id.'&academic_level_id='.$request->academic_level_id.'&board_id='.$request->board_id.'&grade_id='.$request->grade_id) !!}">
                <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
            </a>

            <a class="btn btn-warning vcenter" href="{!! URL('academicReport/getRectPrint?view=pdf&division='.$request->division.'&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id.'&academic_level_id='.$request->academic_level_id.'&board_id='.$request->board_id.'&grade_id='.$request->grade_id) !!}">
                <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                        class="fa fa-file-pdf-o"></i></span>
            </a>
            <a class="btn btn-danger vcenter" href="{!! URL('academicReport/getRectPrint?view=excel&division='.$request->division.'&training_year_id='.$request->training_year_id.'&batch_id='.$request->batch_id.'&center_id='.$request->center_id.'&academic_level_id='.$request->academic_level_id.'&board_id='.$request->board_id.'&grade_id='.$request->grade_id) !!}">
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
                    
                    <span>@lang('label.ACADEMIC_LEVEL'): {{!empty($request->academic_level_id)?$academicLevelList[$request->academic_level_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.BOARD'): {{!empty($request->board_id)?$boardList[$request->board_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.DIVISION'): {{!empty($request->division)?$divisionList[$request->division]:__('label.ALL')}}</span> |
                    <span>@lang('label.GRADE'): {{!empty($request->grade_id)?$gradeList[$request->grade_id]:__('label.ALL')}}</span>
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
                                <th class="text-center vcenter">@lang('label.RESULT')</th>

                            </tr>
                        </thead>
                        <tbody>
                            @if(!$academicLevelInfo->isEmpty())
                            <?php
                            $sl = 0;
                            ?>
                            @foreach($academicLevelInfo as $target)
                            <tr>
                                <td class="text-center vcenter">{{++$sl}}</td>
                                <td class="text-center vcenter">
                                    <?php if (!empty($target->photo)) { ?>
                                        <img width="50" height="auto"
                                             src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}"
                                             alt="{{ $target->full_name}}" />
                                         <?php } else { ?>
                                        <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                             alt="{{ $target->full_name}}" />
                                         <?php } ?>
                                </td>
                                <td class="text-center vcenter">{{$target->army_no}}</td>
                                <td class="text-center vcenter">{{$target->recruit_no}}</td>
                                <td class="text-left vcenter">{{$target->full_name}}</td>
                                {{-- <td class="text-center vcenter">{{$target->code}}</td> --}}
                                <td class="text-center vcenter">{{$target->result}}</td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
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
