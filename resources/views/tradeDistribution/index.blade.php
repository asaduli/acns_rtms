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

            {!! Form::open(['group' => 'form',
                            'class' => ($batch->tradeDistribution?->status == '2') ? 'form-horizontal opacity-50' : 'form-horizontal',
                            'id' => 'demandForm',
                            ($batch->tradeDistribution?->status == '2') ? 'inert' : null,
            ]) !!}

                @php( $demandData = json_decode($batch->tradeDistribution?->demand) )

                <div class="table-responsive">
                    <table class="table table-hover">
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
                                        {!! Form::hidden("demands[$trade->id][allocations][0][division_category]", 'science') !!}
                                        {!! Form::text("demands[$trade->id][allocations][0][number]", $demandData?->{$trade->id}->allocations[0]->number, ['class' => 'form-control integer-only text-center', 'autocomplete' => 'off', 'placeholder' => '-', 'data-trade' => $trade->id, 'data-division' => 'science']) !!}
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
                                        {!! Form::hidden("demands[$trade->id][allocations][1][division_category]", 'non-science') !!}
                                        {!! Form::text("demands[$trade->id][allocations][1][number]", $demandData?->{$trade->id}->allocations[1]->number, ['class' => 'form-control integer-only text-center', 'autocomplete' => 'off', 'placeholder' => '-', 'data-trade' => $trade->id, 'data-division' => 'non-science']) !!}
                                        {{-- @if ( $isDmt )
                                            <i class="fa fa-exclamation-circle tooltips" title=""></i>
                                        @endif --}}
                                    </div>
                                </td>
                                @endforeach
                                <td class="text-center vcenter" data-total-per-division="non-science"></td>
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
                                <!--for completing table structure an empty td addded-->
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if (is_null($batch->tradeDistribution) || $batch->tradeDistribution->status == '1')
                    <div class="text-center">
                        <button type="submit" class="btn btn-circle blue-dark" value="save-demand">
                            @lang('label.SAVE')
                        </button>
                    </div>
                @endif


            {!! Form::close() !!}

            @if ($batch->tradeDistribution)
                <hr>
                <div class="flex gap-1rem">
                        @if ($batch->tradeDistribution->status == '1')
                            <button class="btn btn-circle purple-plum self-center" value="start-distribution">
                                @if ($batch->tradeDistribution->distribution)
                                    @lang('label.SYNC')
                                @else
                                    @lang('label.START_DISTRIBUTION')
                                @endif
                            </button>
                            <div
                            {{-- class="gap-1rem bg-grey-silver pr-15px p-5px display-none rounded-20px" --}}
                            @class([
                                'gap-1rem bg-grey-silver pr-15px p-5px rounded-20px',
                                'display-none' => blank($batch->tradeDistribution->distribution),
                                'flex' => filled($batch->tradeDistribution->distribution),
                            ])
                             id="conditionalButton">
                                <button @class([
                                    'btn',
                                    'btn-circle',
                                    'blue-sharp',
                                    'display-none' => filled($batch->tradeDistribution->distribution),
                                ]) value="draft-distribution">
                                    @lang('label.SAVE_THIS_DISTRIBUTION')
                                </button>
                                <button @class([
                                    'btn',
                                    'btn-circle',
                                    'red-intense',
                                ]) value="lock-distribution">
                                    @lang('label.LOCK_THIS_DISTRIBUTION')
                                </button>
                                <i class="fa fa-exclamation-circle self-center" aria-hidden="true" data-toggle="popover" data-placement="top" data-content="@lang('label.CLICKING_THESE_BUTTONS_WILL_ALSO_ASSIGN_TRADE_ACCORDING_TO_THIS_DISTRIBUTION')" data-html="true" data-trigger="hover"></i>
                            </div>
                        @endif

                        @if ($batch->tradeDistribution->status == '2')
                            <button @class([
                                'btn',
                                'btn-circle',
                                'yellow-casablanca',
                                'display-none' => blank($batch->tradeDistribution->distribution)
                            ]) value="unlock-distribution">
                                @lang('label.UNLOCK')
                            </button>
                        @endif
                </div>
            @endif

            <div id="distributionResult">
                @includeWhen($batch->tradeDistribution?->distribution, 'tradeDistribution.distribution', ['batch' => $batch, 'distributionResults' => $batch->tradeDistribution?->distribution])
            </div>

        </div>
    </div>
</div>
<style>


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
        $('[data-toggle="popover"]').popover({
            // html: true,
        })

        $('html').css({'scroll-behavior': 'smooth'});

        function anchoringResult(){
            if(!(window.location.href).includes('#distributionResult')){
                window.location.href = window.location.href + '#distributionResult';
                $('#distributionResult').css({'scroll-margin-top' : '70px'});
            }
        }

        if({{ Js::from($batch->tradeDistribution?->distribution) }}){
            anchoringResult();
        }

        $(document).on('keyup', 'input[data-trade]', function(event){
            totalPerTrade = totalPerScienceDivision = totalPerNonScienceDivision = grandTotal = 0;

            $(`input[data-trade=${this.dataset.trade}]`).each(function(index, element){
                totalPerTrade += parseInt(element.value ? element.value : 0);
                // console.log(totalPerTrade)
            })

            $(`input[data-division='science']`).each(function(index, element){
                totalPerScienceDivision += parseInt(element.value ? element.value : 0);
            })

            $(`input[data-division='non-science']`).each(function(index, element){
                totalPerNonScienceDivision += parseInt(element.value ? element.value : 0);
            })

            $(`input[data-division]`).each(function(index, element){
                grandTotal += parseInt(element.value ? element.value : 0);
            })

            // console.log(totalPerScienceDivision, totalPerNonScienceDivision)
            if(Number.isInteger(totalPerTrade)) $(`td[data-total-per-trade=${this.dataset.trade}]`).text((index) => totalPerTrade ? totalPerTrade : '-');
            if(Number.isInteger(totalPerScienceDivision)) $(`td[data-total-per-division='science'`).text((index) => totalPerScienceDivision ? totalPerScienceDivision : '-');
            if(Number.isInteger(totalPerNonScienceDivision)) $(`td[data-total-per-division='non-science'`).text((index) => totalPerNonScienceDivision ? totalPerNonScienceDivision : '-');
            if(Number.isInteger(grandTotal)) $(`td#grandTotal`).text((index) => grandTotal ? grandTotal : '-');
            // console.log(sum)
        })

        // $('#distributionResult').floatingScrollbar();

        $('input[data-trade]').trigger('keyup');

        $(document).on('click', '#demandForm button[value="save-demand"], button[value$="-distribution"]', function(event) {
            event.preventDefault();
            isSavingDemand = this.value == 'save-demand'
            isStartingDistribution = this.value == 'start-distribution'
            isSavingDistribution = ['draft-distribution', 'lock-distribution'].includes(this.value)

            url = isSavingDemand ? "{{ URL::to('tradeDistribution/saveDemand') }}"
            : isStartingDistribution ? "{{ URL::to('tradeDistribution/distribute') }}"
            : isSavingDistribution ? "{{ URL::to('tradeDistribution/saveDistribution') }}"
            : null;

            method = isSavingDemand ? "POST"
            : isStartingDistribution ? "GET"
            : isSavingDistribution ? "POST"
            : null;


            // formData = new FormData($('#demandForm')[0]);
            formData = isSavingDemand ? new FormData($('#demandForm')[0])
            : isStartingDistribution ? null
            : isSavingDistribution ? (formData = new FormData(), formData.set('trigger', this.value), formData)
            : null;
                // formData.set('trigger', this.value)
            // }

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
                confirmButtonText: 'Yes',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: url,
                        type: method,
                        datatype: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: formData,
                        // ...(isSavingDemand && {data: formData}),
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if(isSavingDemand || isSavingDistribution){
                                toastr.success(res, res.message, options);
                                setTimeout(() => {
                                    location.reload()
                                }, 500);
                            }

                            if(isStartingDistribution){
                                $('#distributionResult').html(res.html)
                                anchoringResult();

                                if($('button[value="start-distribution"]').text().trim() == "@lang('label.SYNC')"){
                                    $('button[value="start-distribution"]').text("@lang('label.SYNC')")
                                }else{
                                    $('button[value="start-distribution"]').text("@lang('label.RE_DISTRIBUTE')")
                                }
                                // $('button[value="draft-distribution"]').removeClass('display-none')
                                // $('button[value="lock-distribution"]').removeClass('display-none')
                                // $('button[value="lock-distribution"]').parent().removeClass('display-none').addClass('flex')
                                $('#conditionalButton').removeClass('display-none').addClass('flex')
                                // $('#distributionResult').floatingScrollbar();
                            }
                            App.unblockUI();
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
