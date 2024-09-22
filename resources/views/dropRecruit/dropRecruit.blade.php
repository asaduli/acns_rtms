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
                    {!! Form::open(array('group' => 'form', 'method' => 'POST', 'class' => 'form-horizontal', 'id'=> 'submit_form')) !!}
                    {!! Form::hidden('recruit_id', $target->id) !!}
                    <table class="table table-striped table-bordered table-advance">
                        <tr>
                            <td class="text-center vcenter col-md-3">{{__('label.BATCH')}}</td>
                            <td class="text-center vcenter"> {{ $target->batch->name }}</td>
                            <td rowspan="2" class="text-center col-md-6">
                                <img width="100" src='{{ asset($target->photo ? "public/uploads/recruit/$target->photo" : "public/img/unknown.png") }}' alt="{{ $target->full_name }}">
                                <br />
                                <strong>{{ $target->full_name }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center vcenter">{{__('label.ARMY_NO')}}</td>
                            <td class="text-center vcenter">{{ $target->army_no }}</td>
                        </tr>
                        <tr>
                            <td class="text-center vcenter">{{__('label.RECRUIT_NO')}}</td>
                            <td colspan="3"> <div class="col-md-8">{{ $target->recruit_no }}</div></td>
                        </tr>
                        <tr>
                            <td class="text-center vcenter">{{__('label.DROP_DATE')}}<span class="text-danger"> *</span></td>
                            <td colspan="3">
                                <div class="col-md-8">
                                    <div class="input-group date datepicker">
                                        {!! Form::text('date', $target->dropLog?->date, ['id'=> 'dropDate', 'class' => 'form-control start-date', 'placeholder' => 'yyyy-mm-dd', 'readonly']) !!}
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
                            <td class="text-center vcenter">{{__('label.DROP_CATEGORY')}}<span class="text-danger"> *</span></td>
                            <td colspan="2">
                                <div class="col-md-8">
                                    {!! Form::select('drop_category_id', $dropCategoryArr, $target->dropLog?->drop_category_id, ['class' => 'form-control js-source-states', 'id' => 'dropCategory']) !!}
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center vcenter">{{__('label.DROP_REMARKS')}}</td>
                            <td colspan="2">
                                <div class="col-md-8">
                                    {!! Form::textarea('remarks', $target->dropLog?->remarks, ['class'=>'form-control', 'rows' => 5, 'cols' => 40]) !!}
                                </div>
                            </td>
                        </tr>
                    </table>
                    {!! Form::close() !!}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline dark" data-dismiss="modal">@lang('label.CLOSE')</button>
                <button type="button" class="btn btn-primary dark button-submit" data-action-type="draft">@lang('label.SAVE_AS_DRAFT')</button>
                {{-- <button type="button" class="btn btn-danger center button-submit" data-action-type="drop"><i class="fa fa-scissors"></i> @lang('label.DROP_NOW')</button> --}}
            </div>
        </div>
    </div>
</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>

