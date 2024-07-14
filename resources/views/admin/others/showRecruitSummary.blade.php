<div class="modal-content">
    <div class="modal-header clone-modal-header">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips" title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
        <div class="actions pull-right" style="margin-right:5px;">
            @if ($recruitArr->isNotEmpty())
                <?php $oparator = count($_GET) ? '&' : '?'; ?>
                <a class="btn btn-md btn-success vcenter" target="_blank"
                    href="{!! URL('dashboard/recruitSummaryPrint?view=print&category_id=' . $categoryId) !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i>
                    </span>
                </a>

                <a class="btn btn-warning vcenter" href="{!! URL('dashboard/recruitSummaryPrint?view=pdf&category_id=' . $categoryId) !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                            class="fa fa-file-pdf-o"></i></span>
                </a>
                <a class="btn btn-danger vcenter" href="{!! URL('dashboard/recruitSummaryPrint?view=excel&category_id=' . $categoryId) !!}">
                    <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')">
                        <i class="fa fa-file-excel-o"></i> </span>
                </a>
            @endif
        </div>
        <h3 class="modal-title text-center">
            @if ($categoryId == '1')
                @lang('label.ON_PARADE')
            @elseif($categoryId == '3')
                @lang('label.PPGF')
            @else
                @lang('label.ABSENT')
            @endif
            @lang('label.RECT_LIST')
        </h3>
    </div>
    <div class="modal-body">
        <div class="form-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive max-height-500 webkit-scrollbar">
                        <table class="table table-bordered table-hover table-head-fixer-color">
                            <thead>
                                <tr class="center">
                                    <th class="vcenter text-center">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                    <th class="vcenter text-center">@lang('label.NAME')</th>
                                    <th class="vcenter text-center">@lang('label.ARMS_SVC')</th>
                                    <th class="vcenter text-center">@lang('label.TRADE')</th>
                                    <th class="text-center vcenter">@lang('label.MOBILE')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($recruitArr->isNotEmpty())
                                    <?php $sl = 0; ?>
                                    @foreach ($recruitArr as $item)
                                        <tr>
                                            <td class="vcenter text-center">{!! ++$sl !!}
                                            </td>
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
                                            <td class="vcenter text-center">{!! $item->army_no !!}
                                            </td>
                                            <td class="vcenter text-center">{!! $item->recruit_no !!}
                                            </td>
                                            <td class="vcenter text-left">{!! $item->full_name !!}
                                            </td>
                                            <td class="vcenter text-center">{!! $item->arms_name !!}
                                            </td>
                                            <td class="vcenter text-center">{!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.NOT_ASSIGNED_TRADE') !!}
                                            </td>
                                            <td class="vcenter text-left">{!! $item->mobile_no !!}
                                            </td>
                                    @endforeach
                                @else
                                    <tr>
                                        <th colspan="10" class="text-center text-danger">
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
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn btn-outline grey-mint pull-right tooltips"
            title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
    </div>
</div>
