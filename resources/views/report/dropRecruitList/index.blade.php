@extends('layouts.default.master')
@section('data_count')

<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.DROP_RECRUIT_LIST')
            </div>
            @if (!$targetArr->isEmpty())
            <div class="actions">
                <?php
                $oparator = (count($_GET)) ? '&' : '?';
                ?>
                <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full().$oparator.'view=print' !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                </a>
                <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                </a>
                <a class="btn btn-primary vcenter" href="{!! URL::full().$oparator.'view=excel' !!}">
                    <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                </a>
            </div>
            @endif
        </div>
        <div class="portlet-body">
            <div id="filterOpt">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'dropRecruitList/filter','class' => 'form-horizontal')) !!}

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                            <div class="col-md-8">
                                {!! Form::select('fil_batch_id', $batchList, Request::get('fil_batch_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
         
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('company_id', $companyList, Request::get('company_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'companyId',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.NAME'):</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control
                                                                                                    tooltips',
                                    'id' => 'filSearch',
                                    'title' => 'Name',
                                    'placeholder' => 'Name',
                                    'list' => 'recruitName',
                                    'autocomplete' => 'off',
                                ]) !!}
                                <datalist id="recruitName">
                                    @if (!$nameArr->isEmpty())
                                        @foreach ($nameArr as $item)
                                            <option value="{{ $item->full_name }}" />
                                        @endforeach
                                    @endif
                                </datalist>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="chestNo">@lang('label.CHEST_NO'): </label>
                                
                            <div class="col-md-8">
                                {!! Form::text('chest_no[]', Request::get('chest_no'), [
                                    ' data-placement'=>'bottom',
                                    'class' => 'form-control tooltips',
                                    'placeholder' => 'Enter Chest No',
                                    'autocomplete' => 'off',
                                    'id' => 'chestNo',
                                    'title' =>__('label.CHEST_NO_FORMAT_SUPPORT'),
                                   
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('chest_no') }}</span>

                                {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}

                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="dropStsId">@lang('label.DROP_STATUS')</label>
                            <div class="col-md-8">
                                {!! Form::select('fil_drop_sts_id', $dropStatusList, Request::get('fil_drop_sts_id'), ['class' => 'form-control js-source-states',
                                'id' => 'dropStsId']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form text-center">
                            <button type="submit" class="btn btn-md green filter-submit margin-bottom-20 filter-btn">
                                <i class="fa fa-search"></i> @lang('label.FILTER')
                            </button>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>
            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                <span>@lang('label.BATCH'): {{!empty($request->fil_batch_id)?$batchList[$request->fil_batch_id]:__('label.ALL')}}</span> |

                <span>@lang('label.COMPANY'): {{!empty($request->company_id)?$companyList[$request->company_id]:__('label.ALL')}}</span> |

                <span>@lang('label.SEARCH'): {{!empty($request->fil_search)?$request->fil_search:__('label.ALL')}}</span> |
    
                <span>@lang('label.DROP_STATUS'): {{!empty($request->fil_drop_sts_id)?$dropStatusList[$request->fil_drop_sts_id]:__('label.ALL')}}</span>
             </h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-head-fixer-color">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                            <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                            <th class="text-center vcenter">@lang('label.BATCH')</th>
                            <th class="text-center vcenter">@lang('label.COMPANY')</th>
                            <th class="text-center vcenter">@lang('label.DROP_STATUS')</th>
                            <th class="text-center vcenter">@lang('label.DROP_DATE')</th>
                            <th class="text-center vcenter">@lang('label.DROP_REMARKS')</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if (!$targetArr->isEmpty())
                        <?php
                        $page = Input::get('page');
                        $page = empty($page) ? 1 : $page;
                        $sl = ($page - 1) * Session::get('paginatorCount');
                        ?>
                        @foreach($targetArr as $target)
                        <tr>
                            <td class="vcenter">{{ ++$sl }}</td>
                            <td class="text-center vcenter">
                                <?php if (!empty($target->photo)) { ?>
                                    <img width="50" height="60" src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="{{ $target->full_name}}"
                                         />
                                     <?php } else { ?>
                                    <img width="50" height="60" src="{{URL::to('/')}}/public/img/unknown.png" alt="{{ $target->full_name}}" />
                                <?php }
                                ?>
                            </td>
                            <td class="vcenter text-center">{!! $target->army_no !!}</td>
                            <td class="vcenter text-center">{!! $target->recruit_no !!}</td>
                            <td class="vcenter">{!! $target->full_name !!}</td>
                            <td class="text-center vcenter">{!! $target->batch_name !!}</td>
                            <td class="text-center vcenter">{!! $target->company !!}</td>
                            <td class="text-center vcenter">{!! $target->drop_status_name !!}</td>
                            <td class="text-center vcenter">{!! !empty($target->drop_date) ? Helper::formatDate2($target->drop_date) : '' !!}</td>
                            <td class="text-center vcenter">{!! $target->drop_remarks !!}</td>
                        </tr>
                        @endforeach 
                        
                        @else
                        <tr>
                            <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            @include('layouts.paginator')
        </div>
    </div>

</div>

<script type="text/javascript">
    $(function () {
        //start event for teacher details in modal
        //$(document).on('click', '.dropModal', function () {

    });

</script>

@stop
