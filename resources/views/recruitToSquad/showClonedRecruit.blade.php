<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.CLONE_RECRUIT_TO_TERM')
            </h3>
        </div>
        <div class="modal-body">

            {{-- @dd($result) --}}

            @if ($result == '1')
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.FROM_TERM') :<span
                                class="text-danger">
                                *</span></label>
                        <div class="col-md-6">
                            {!! Form::select('from_term_id', $fromTermList, Request::get('term_id'), [
                                'class' => 'form-control js-source-states',
                                'disabled' => true,
                                'id' => 'termIdFrom',
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.TO_TERM') :<span
                                class="text-danger">
                                *</span></label>
                        <div class="col-md-6">
                            {!! Form::select('to_term_id', $toTermList, Request::get('term_id'), [
                                'class' => 'form-control js-source-states',
                                'disabled' => true,
                                'id' => 'termIdTo',
                            ]) !!}
                        </div>
                    </div>
                </div>


                <h4 class="text-danger text-center" style="margin-top: 50px">@lang('label.YOU_CAN_NOT_CLONE_TERM_RIGHT_NOW')</h4>
            @endif


            @if ($result == '2')
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.FROM_TERM') :<span
                                class="text-danger">
                                *</span></label>
                        <div class="col-md-6">
                            {!! Form::select('from_term_id', $fromTermList, Request::get('term_id'), [
                                'class' => 'form-control js-source-states',

                                'id' => 'termIdFrom',
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.TO_TERM') :<span
                                class="text-danger">
                                *</span></label>
                        <div class="col-md-6">
                            {!! Form::select('to_term_id', $toTermList, Request::get('term_id'), [
                                'class' => 'form-control js-source-states',

                                'id' => 'termIdTo',
                            ]) !!}
                        </div>
                    </div>
                </div>
            @endif

            @if (empty($itemCheck))
                <h4 class="text-danger text-center" style="margin-top: 50px">@lang('label.UNABLE_TO_CLONE_ALL_TERM_RECRUIT_ARE_NOT_ASSIGNED')</h4>
            @endif

        </div>



        @if ($result == '1')
            <div class="form-actions" style="display: none">
                <div class="row">
                    <div class="col-md-offset-5 col-md-5">
                        @if (empty($msg))
                            <button class="btn btn-circle green clone-button-submit" type="button" id="buttonSubmit">
                                <i class="fa fa-check"></i> @lang('label.SUBMIT')
                            </button>
                        @endif
                        <a href="{{ URL::to('recruitToSquad') }}"
                            class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
        @else
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-5 col-md-5">
                        @if (empty($msg))
                            <button class="btn btn-circle green clone-button-submit" type="button" id="buttonSubmit">
                                <i class="fa fa-check"></i> @lang('label.SUBMIT')
                            </button>
                        @endif
                        <a href="{{ URL::to('recruitToSquad') }}"
                            class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
        @endif
        {!! Form::close() !!}

        <div class="modal-footer clone-modal-footer">
            <button type="button" data-dismiss="modal" class="btn dark btn-outline tooltips"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
        </div>
    </div>
</div>
