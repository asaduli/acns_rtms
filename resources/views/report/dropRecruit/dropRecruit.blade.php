<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.DROP_THIS_RECRUIT')
            </h3>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    {!! Form::open(array('group' => 'form', 'url' => '','method' => 'get','class' => 'form-horizontal','id'=> 'submit_form')) !!}
                    {!! Form::hidden('recruit_id', $target->id) !!} {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                    <table class="table table-striped table-bordered table-advance">
                        <tr>
                            <td class="col-md-3">{{__('label.BATCH')}}</td>
                            <td class="col-md-3"> {{ $target->batch_name }}</td>
                            <td rowspan="2" class="text-center col-md-6">
                                @if(!empty($target->photo))
                                <img height="100" width="100" src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="{{$target->nick_name}}"
                                     /> @else
                                <img height="100" width="100" src="{{URL::to('/')}}/public/img/unknown.png" alt="{{$target->name}}" />                                @endif
                                <br />
                                <strong>{{ $target->full_name.' ('.$target->nick_name.')' }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td>{{__('label.ARMS_SERVICES')}}</td>
                            <td><div class="col-md-8">{{ $target->arms_service_code }}</div></td>
                        </tr>
                        <tr>
                            <td>{{__('label.RECRUIT_NO')}}</td>
                            <td colspan="3"> <div class="col-md-8">{{ $target->recruit_no }}</div></td>
                        </tr>
                        <tr>
                            <td>{{__('label.DROP_DATE')}}<span class="text-danger"> *</span></td>
                            <td colspan="3">
                                <div class="col-md-8">
                                    <div class="input-group date datepicker">
                                        {!! Form::text('drop_date', null, ['id'=> 'dropDate', 'class' => 'form-control start-date', 'placeholder' => 'yyyy-mm-dd', 'readonly']) !!}
                                        <span class="input-group-btn">
                                            <button class="btn default reset-date drop-date" type="button" remove="dropDate">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set drop-date" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>{{__('label.DROP_STATUS')}}<span class="text-danger"> *</span></td>
                            <td colspan="3">
                                <div class="col-md-8">
                                    {!! Form::select('drop_sts_id', $dropStatus, null, ['class' => 'form-control js-source-states', 'id' => 'dropStatus']) !!}
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>{{__('label.DROP_CATEGORY')}}<span class="text-danger"> *</span></td>
                            <td colspan="2">
                                <div class="col-md-8">
                                    {!! Form::select('drop_category_id', $categoryList, null, ['class' => 'form-control js-source-states', 'id' => 'dropCategory']) !!}
                                </div> 
                            </td>
                        </tr>
                        <tr>
                            <td>{{__('label.DROP_REMARKS')}}<span class="text-danger"> *</span></td>
                            <td colspan="2">
                                <div class="col-md-8">
                                    {!! Form::textarea('drop_remarks',null,['class'=>'form-control', 'rows' => 5, 'cols' => 40]) !!}
                                </div> 
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="text-center">
                                <button class="btn btn-primary center button-submit" title="drop" type="button">{{__('label.DROP')}}</button>
                            </td>
                        </tr>
                    </table>
                    {!! Form::close() !!}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-outline dark">@lang('label.CLOSE')</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal-dialog -->
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>