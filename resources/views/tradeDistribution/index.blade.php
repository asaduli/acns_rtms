@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-sitemap"></i>@lang('label.TRADE_DISTRIBUTION')
            </div>
        </div>
        <div class="portlet-body">

            {!! Form::open(array('group' => 'form', 'class' => 'form-horizontal', 'id' => 'demandForm')) !!}

            {{-- <div class="col-md-2">
                <div class="form">
                    <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.FILTER')
                    </button>
                </div>
            </div> --}}
            @php( $demandData = json_decode($batch->tradeDistribution?->demand) )

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.DIVISION')</th>
                            @foreach ($trades as $trade)
                                <th class="text-center vcenter">{{ $trade->name }}</th>
                            @endforeach
                            <th class="text-center vcenter">@lang('label.TOTAL')</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-center vcenter">@lang('label.SCIENCE')</th>
                            @foreach ($trades as $trade)
                            <td>
                                <div @class([
                                    'flex content-center gap-5' => $isDmt = preg_match('/^D\s*M\s*T$/i', $trade->name),
                                ])>
                                    {!! Form::hidden("demands[$trade->id][trade_id]", $trade->id) !!}
                                    {!! Form::hidden("demands[$trade->id][trade]", $trade->name) !!}
                                    {!! Form::hidden("demands[$trade->id][allocation][1][division_category_id]", 1) !!}
                                    {!! Form::hidden("demands[$trade->id][allocation][1][division_category]", 'science') !!}
                                    {!! Form::text("demands[$trade->id][allocation][1][number]", $demandData?->{$trade->id}->allocation->{1}->number, ['class' => 'form-control integer-only text-center', 'autocomplete' => 'off', 'placeholder' => '-', 'data-trade' => $trade->id, 'data-division' => 'science']) !!}
                                    {{-- @if ( $isDmt )
                                        <i class="fa fa-exclamation-circle tooltips" title=""></i>
                                    @endif --}}
                                </div>
                            </td>
                            @endforeach
                            <td class="text-center vcenter" data-total-per-division="science"></td>
                        </tr>
                        <tr>
                            <th class="text-center vcenter">@lang('label.NON_SCIENCE')</th>
                            @foreach ($trades as $trade)
                            <td>
                                <div @class([
                                    'flex content-center gap-5' => $isDmt = preg_match('/^D\s*M\s*T$/i', $trade->name),
                                ])>
                                    {!! Form::hidden("demands[$trade->id][trade_id]", $trade->id) !!}
                                    {!! Form::hidden("demands[$trade->id][trade]", $trade->name) !!}
                                    {!! Form::hidden("demands[$trade->id][allocation][2][division_category_id]", 2) !!}
                                    {!! Form::hidden("demands[$trade->id][allocation][2][division_category]", 'non_science') !!}
                                    {!! Form::text("demands[$trade->id][allocation][2][number]", $demandData?->{$trade->id}->allocation->{2}->number, ['class' => 'form-control integer-only text-center', 'autocomplete' => 'off', 'placeholder' => '-', 'data-trade' => $trade->id, 'data-division' => 'non_science']) !!}
                                    {{-- @if ( $isDmt )
                                        <i class="fa fa-exclamation-circle tooltips" title=""></i>
                                    @endif --}}
                                </div>
                            </td>
                            @endforeach
                            <td class="text-center vcenter" data-total-per-division="non_science"></td>
                        </tr>

                        <tr>
                            <th class="text-center vcenter">@lang('label.TOTAL')</th>
                            @foreach ($trades as $trade)
                                <td class="text-center vcenter" data-total-per-trade={{ $trade->id }}></td>
                            @endforeach
                            <td class="text-center vcenter" id="grandTotal"></td>
                        </tr>

                        <tr>
                            <th class="text-center vcenter">@lang('label.PLAYER_ACQUISITION')</th>
                            @foreach ($trades as $trade)
                                <td class="text-center vcenter">
                                    <ul class="radio-switch" id="player_acquisition_radio">
                                        <li class="radio-switch__item">
                                            <input class="radio-switch__input ri5-sr-only" type="radio"
                                                name={{ "demands[$trade->id][player_acquisition]" }} id="{{ "radio_yes_trade_$trade->id" }}"
                                                value="true"
                                                @checked( is_null($demandData) || $demandData?->{$trade->id}->player_acquisition )>
                                            <label class="radio-switch__label" for="{{ "radio_yes_trade_$trade->id" }}">@lang('label.YES')</label>
                                        </li>
                                        <li class="radio-switch__item">
                                            <input class="radio-switch__input ri5-sr-only" type="radio"
                                                name={{ "demands[$trade->id][player_acquisition]" }} id="{{ "radio_no_trade_$trade->id" }}"
                                                value="false"
                                                @checked( $demandData && $demandData?->{$trade->id}->player_acquisition === false ? true : false )>
                                            <label class="radio-switch__label" for="{{ "radio_no_trade_$trade->id" }}">@lang('label.NO')</label>
                                            <div aria-hidden="true" class="radio-switch__marker"></div>
                                        </li>
                                    </ul>

                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-offset-4 col-md-6">
                    <button type="submit" class="btn btn-circle blue-dark" name="trigger" value="draft">
                        @lang('label.SAVE')
                    </button>
                    @if ($batch->tradeDistribution)
                        <button type="submit" class="btn btn-circle blue-sharp" name="trigger" value="save_and_start_distribution">
                            @lang('label.SAVE_AND_START_DISTRIBUTION')
                        </button>
                    @endif
                    {{-- <button type="submit" class="btn btn-circle green" name="trigger" value="start_distribution">
                        @lang('label.SAVE') and @lang('label.START_DISTRIBUTION')
                    </button> --}}
                    {{-- <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.SAVE')
                    </button> --}}
                </div>
            </div>
            {!! Form::close() !!}

        </div>
    </div>
</div>
<style>
    #demandForm ::placeholder {
        text-align: center;
    }

    .radio-switch {
        /* colors */
        --ri5-color-primary-hsl: 230, 73%, 62%;
        --ri5-color-bg-hsl: 0, 0%, 100%;
        --ri5-color-contrast-high-hsl: 230, 7%, 23%;
        --ri5-color-contrast-higher-hsl: 230, 13%, 9%;
        --ri5-color-bg-darker-hsl: 240, 4%, 90%;
        --ri5-color-white-hsl: 0, 0%, 100%;

        /* typography */
        --ri5-text-sm: 1rem;
        --radio-switch-width: 80px;
        --radio-switch-height: 30px;
        --radio-switch-padding: 1px;
        --radio-switch-radius: 100vw;
        --radio-switch-animation-duration: 0.3s;
        position: relative;
        display: inline-flex;
        padding: var(--radio-switch-padding);
        border-radius: calc(var(--radio-switch-radius) * 1.4) !important;
        background-color: hsl(var(--ri5-color-bg-darker-hsl));
        margin: 0
    }

    .radio-switch:focus-within,
    .radio-switch:active {
        box-shadow: 0 0 0 2px hsla(var(--ri5-color-contrast-higher-hsl), 0.15);
    }

    .radio-switch__item {
        position: relative;
        display: inline-block;
        height: calc(var(--radio-switch-height) - 2*var(--radio-switch-padding));
        width: calc(var(--radio-switch-width)*0.5 - var(--radio-switch-padding));
    }

    .radio-switch__label {
        position: relative;
        z-index: 2;
        display: flex;
        height: 100%;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border-radius: var(--radio-switch-radius);
        cursor: pointer;
        font-size: var(--ri5-text-sm);
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        transition: all var(--radio-switch-animation-duration);
    }

    .radio-switch__input:checked~.radio-switch__label {
        color: hsl(var(--ri5-color-white-hsl));
    }

    .radio-switch__input:focus~.radio-switch__label {
        background-color: hsla(var(--ri5-color-primary-hsl), 0.6);
    }

    .radio-switch__label :not(*):focus-within,
    .radio-switch__input:focus~.radio-switch__label {
        background-color: transparent;
    }

    .radio-switch__marker {
        position: absolute;
        z-index: 1;
        top: 0;
        left: -100%;
        border-radius: var(--radio-switch-radius) !important;
        background-color: hsl(var(--ri5-color-primary-hsl));
        height: calc(var(--radio-switch-height) - 2*var(--radio-switch-padding));
        width: calc(var(--radio-switch-width)*0.5 - var(--radio-switch-padding));
        box-shadow: 0 0.9px 1.5px rgba(0, 0, 0, 0.03), 0 3.1px 5.5px rgba(0, 0, 0, 0.08), 0 14px 25px rgba(0, 0, 0, 0.12);
        transition: -webkit-transform var(--radio-switch-animation-duration);
        transition: transform var(--radio-switch-animation-duration);
        transition: transform var(--radio-switch-animation-duration), -webkit-transform var(--radio-switch-animation-duration);
    }

    .radio-switch__input:checked~.radio-switch__marker {
        -webkit-transform: translateX(100%);
        transform: translateX(100%);
    }

    /* utility classes */
    .ri5-sr-only {
        position: absolute;
        clip: rect(1px, 1px, 1px, 1px);
        clip-path: inset(50%);
        width: 1px;
        height: 1px;
        overflow: hidden;
        padding: 0;
        border: 0;
        white-space: nowrap;
    }
</style>
<script>

    $(function(){

        $(document).on('keyup', 'input[data-trade]', function(event){
            totalPerTrade = totalPerScienceDivision = totalPerNonScienceDivision = grandTotal = 0;

            $(`input[data-trade=${this.dataset.trade}]`).each(function(index, element){
                totalPerTrade += parseInt(element.value ? element.value : 0);
                // console.log(totalPerTrade)
            })

            $(`input[data-division='science']`).each(function(index, element){
                totalPerScienceDivision += parseInt(element.value ? element.value : 0);
            })

            $(`input[data-division='non_science']`).each(function(index, element){
                totalPerNonScienceDivision += parseInt(element.value ? element.value : 0);
            })

            $(`input[data-division]`).each(function(index, element){
                grandTotal += parseInt(element.value ? element.value : 0);
            })

            // console.log(totalPerScienceDivision, totalPerNonScienceDivision)
            if(Number.isInteger(totalPerTrade)) $(`td[data-total-per-trade=${this.dataset.trade}]`).text((index) => totalPerTrade ? totalPerTrade : '-');
            if(Number.isInteger(totalPerScienceDivision)) $(`td[data-total-per-division='science'`).text((index) => totalPerScienceDivision ? totalPerScienceDivision : '-');
            if(Number.isInteger(totalPerNonScienceDivision)) $(`td[data-total-per-division='non_science'`).text((index) => totalPerNonScienceDivision ? totalPerNonScienceDivision : '-');
            if(Number.isInteger(grandTotal)) $(`td#grandTotal`).text((index) => grandTotal ? grandTotal : '-');
            // console.log(sum)
        })

        $('input[data-trade]').trigger('keyup');

        $(document).on('click', '#demandForm button[type="submit"]', function(event) {
            event.preventDefault();
            var formData = new FormData($('#demandForm')[0]);
            formData.set('trigger', this.value)

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ URL::to('tradeDistribution/saveDistribution') }}",
                        type: "POST",
                        datatype: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: formData,
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            toastr.success(res, res.message, options);
                            // if (particularId != '0') {
                            //     $.ajax({
                            //         url: "{{ URL::to('assessment/getRecruit') }}",
                            //         type: "POST",
                            //         dataType: "json",
                            //         headers: {
                            //             'X-CSRF-TOKEN': $(
                            //                     'meta[name="csrf-token"]')
                            //                 .attr('content')
                            //         },
                            //         data: {
                            //             batch_id: batchId,
                            //             term_id: termId,
                            //             module_id: moduleId,
                            //             subject_id: subjectId,
                            //             event_id: eventId,
                            //             particular_id: particularId,
                            //             squad_id: squadId,
                            //             battery_id:batteryId,
                            //             trade_id: tradeId,
                            //         },
                            //         beforeSend: function() {
                            //             App.blockUI({
                            //                 boxed: true
                            //             });
                            //         },
                            //         success: function(res) {
                            //             if (res.viewRecruit != '') {
                            //                 $('#showRecruit').html(res
                            //                     .viewRecruit);
                            //             } else {
                            //                 $('#showRecruit').html('');
                            //             }
                            //             App.unblockUI();
                            //         },
                            //         error: function(jqXhr, ajaxOptions,
                            //             thrownError) {
                            //             toastr.error(
                            //                 '@lang('label.SOMETHING_WENT_WRONG')',
                            //                 'Error', options);
                            //             App.unblockUI();
                            //         }
                            //     }); //ajax
                            // }
                            App.unblockUI();
                            setTimeout(() => {
                                location.reload()
                                // window.location.href = "http://www.w3schools.com";
                            }, 500);
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 422){
                                $.each(jqXhr.responseJSON.errors, function (indexInArray, valueOfElement) {
                                    toastr.error(valueOfElement, jqXhr.responseJSON
                                    .heading, {
                                        "closeButton": true,
                                        "positionClass": "toast-bottom-right"
                                    });
                                });
                            } else {
                                if (jqXhr.status == 500) {
                                    toastr.error(jqXhr.responseJSON.message, options);
                                }
                            }
                            App.unblockUI();
                        }
                    });
                };
            });
        });
    })

</script>
@stop
