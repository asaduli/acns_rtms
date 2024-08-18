@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RECT_OIC_TO_BATCH')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => 'rectOicToBatch/saveRectOicToBatch','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-offset-2 col-md-10">

                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{$activeTrainingYearInfo->name}} </strong></div>
                        </div>
                    </div>
                </div>
                <!--get batch and ci data-->
                @if(!$batchList->isEmpty())
                <div class="col-md-offset-2 col-md-8">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="bg-default">
                                <!--<th class="vcenter">&nbsp;</th>-->
                                <th class="vcenter">@lang('label.RECRUIT_BATCH')</th>
                                <th class="text-center vcenter">@lang('label.TENURE')</th>
                                <th class="text-center vcenter">@lang('label.SELECT_BN_COMD')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($batchList as $target)
                            <tr>
                                <td class="vcenter">
                                    {!! $target->name !!}
                                </td>
                                <td class="vcenter text-center">{!! Helper::printDate($target->initial_date) !!} @lang('label.TO') {!! Helper::printDate($target->termination_date) !!} </td>
                                <td class="vcenter">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            {!! Form::select('batch_rect_oic_id['.$target->id.']', $rectOicList, isset($prevDataList[$target->id]) ? $prevDataList[$target->id] : null, ['class' => 'form-control js-source-states', 'id' => 'ciId']) !!}
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>

                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-offset-5 col-md-5">
                                <button class="btn btn-circle green button-submit" type="submit" id="buttonSubmit" >
                                    <i class="fa fa-check"></i> @lang('label.SUBMIT')
                                </button>
                                <a href="{{ URL::to('rectOicToBatch') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                            </div>
                        </div>
                    </div>
                </div>
				@else
				<div class="col-md-12">
					<div class="alert alert-danger alert-dismissable">
						<p><strong><i class="fa fa-bell-o fa-fw"></i> {!! $msg !!}</strong></p>
					</div>
				</div>
                @endif
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@stop
