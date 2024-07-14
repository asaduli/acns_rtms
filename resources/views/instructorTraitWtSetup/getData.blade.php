
    @if (!empty($msg))
        <div class="alert alert-danger alert-dismissable margin-top-10">
            <p><i class="fa fa-bell-o fa-fw"></i>{!! $msg !!}</p>
        </div>
    @endif
    <div class="row">
        <div class="col-md-12">&nbsp;</div>
    </div>
    <div class="row">
        <div class="col-md-offset-2 col-md-8">
            <table class="table table-bordered table-hover" id="instructorWt">
                <thead>
                    <tr>
                        <th class="text-center vcenter bg-default" colspan="4">@lang('label.INSTR_TRAIT_WT_RANGE')</th>
                    </tr>
                    <tr>
                        <th class="text-center vcenter">@lang('label.FROM')</th>
                        <th class="text-center vcenter">@lang('label.TO')</th>
                       
                    </tr>
                </thead>
                <tbody>

                        <tr>
                            <td class="vcenter">
                                {!! Form::text( 'from_wt',isset($previousData->from_wt)? $previousData->from_wt:  null,
                                    [ 'id' => 'fromWt','class' => 'form-control integer-only text-center',$disabled ],
                                ) !!}
                            </td>
                            <td class="vcenter">
                                {!! Form::text('to_wt',isset($previousData->to_wt)? $previousData->to_wt:null,
                                    ['id' => 'toWt','class' => 'form-control integer-only text-center  ',$disabled],
                                ) !!}
                            </td>
                    
                        </tr>
                </tbody>
            </table>
            @if (empty($msg))
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-5">
                            <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                                <i class="fa fa-check"></i> @lang('label.SUBMIT')
                            </button>
                            <a href="{{ URL::to('instructorTraitWtSetup') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
