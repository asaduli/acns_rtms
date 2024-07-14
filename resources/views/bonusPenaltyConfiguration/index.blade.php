@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.BONUS_PENALTY_CONFIGURATION')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {{ csrf_field() }}



                <div class="row margin-top-20">
                    <div class="col-md-3 col-md-offset-4">
                        {{ Form::radio('type', 1, $activeBonusPenaltyOption == 1, ['class' => 'form-check-input', 'id' => 'inlineRadio1']) }}
                        <label for="inlineRadio1">@lang('label.GROSS_MARKING')</label>



                    </div>

                    <div class="col-md-3">
                        {{ Form::radio('type', 2, $activeBonusPenaltyOption == 2, ['class' => 'form-check-input', 'id' => 'inlineRadio2']) }}
                        <label for="inlineRadio1">@lang('label.INDEPENDENT_MARKING')</label>
                    </div>


                </div>


                {!! Form::close() !!}
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {




            $('input:radio[name="type"]').change(
                function() {
                    if (this.checked) {
                        var Id = this.value;

                 $.ajax({
                url: "{{URL::to('bonusPenaltyConfiguration/radioActive')}}",
                type: "POST",
                datatype: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                  id: Id,
                },

               success: function (res) {
                toastr.success(res.message, 'Success');

               setTimeout(() => {
                    location.reload();
               }, 1500);

                },
                error: function (jqXhr, ajaxOptions, thrownError) {

                        toastr.error(jqXhr.responseJSON.message, '', options);
                    // else {
                    //     toastr.error('Error', 'Something went wrong', options);
                    // }
                }
            });

                    }

                });


        });
    </script>
@stop
