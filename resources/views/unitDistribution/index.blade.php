@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-sitemap"></i>@lang('label.UNIT_DISTRIBUTION')
            </div>
        </div>
        <div class="portlet-body">

            {!! Form::open(['group' => 'form',
                            'class' => ($batch->unitDistribution?->status == '2') ? 'form-horizontal opacity-50' : 'form-horizontal',
                            'id' => 'unitDemandForm',
                            ($batch->unitDistribution?->status == '2') ? 'inert' : null,
            ]) !!}

                @php( $demandData = json_decode($batch->unitDistribution?->demand) )
                <div class="table-responsive mb-15" style="max-height: 350px;">
                    <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                        <thead>
                            <tr>
                                <th class="text-center vcenter">@lang('label.BRANCH')</th>
                                <th class="text-center vcenter">@lang('label.UNIT')</th>
                                @foreach ($trades as $trade)
                                    <th class="text-center vcenter">{{ $trade->name }}</th>
                                @endforeach
                                <th class="text-center vcenter">@lang('label.TOTAL')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($unitBranches as $unitBranch)
                                @foreach ($unitBranch->units as $unit)
                                    <tr>
                                        @if ($loop->first)
                                            <td rowspan="{{ $unitBranch->units->count() }}" class="text-center vcenter">{{ $unitBranch->name }}</td>
                                        @endif
                                        <td>{{ $unit->name }}</td>
                                        {!! Form::hidden("demands[$unit->id][unit_id]", $unit->id) !!}
                                        @foreach ($trades as $trade)
                                            <td class="text-center vcenter">
                                                {!! Form::hidden("demands[$unit->id][allocations][$trade->id][trade_id]", $trade->id) !!}
                                                {!! Form::hidden("demands[$unit->id][allocations][$trade->id][trade_name]", $trade->name) !!}
                                                {!! Form::text("demands[$unit->id][allocations][$trade->id][number]",  $demandData?->{$unit->id}->allocations->{$trade->id}->number, ['class' => 'form-control integer-only text-center', 'autocomplete' => 'off', 'placeholder' => '-', 'data-trade' => $trade->id, 'data-unit'=> $unit->id]) !!}
                                            </td>
                                        @endforeach
                                        <td class="text-center vcenter" data-total-per-unit={{ $unit->id }}></td>
                                    </tr>
                                @endforeach
                            @endforeach
                            <tr>
                                <td class="text-center vcenter" colspan="2">@lang('label.TOTAL')</td>
                                @foreach ($trades as $trade)
                                    <td class="text-center vcenter" data-total-per-trade={{ $trade->id }}></td>
                                @endforeach
                                <td class="text-center vcenter" id="grandTotal"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if (is_null($batch->unitDistribution) || $batch->unitDistribution->status == '1')
                    <div class="text-center">
                        <button type="submit" class="btn btn-circle blue-dark" value="save-demand">
                            @lang('label.SAVE')
                        </button>
                    </div>
                @endif

            {!! Form::close() !!}


            @if ($batch->unitDistribution)
                <hr>
                <div class="flex gap-1rem">
                        @if ($batch->unitDistribution->status == '1')
                            <button class="btn btn-circle purple-plum self-center" value="start-distribution">
                                @if ($batch->unitDistribution->distribution)
                                    @lang('label.SYNC')
                                @else
                                    @lang('label.START_DISTRIBUTION')
                                @endif
                            </button>
                            <div
                            @class([
                                'gap-1rem bg-grey-silver pr-15px p-5px rounded-20px',
                                'display-none' => blank($batch->unitDistribution->distribution),
                                'flex' => filled($batch->unitDistribution->distribution),
                            ])
                             id="conditionalButton">
                                <button @class([
                                    'btn',
                                    'btn-circle',
                                    'blue-sharp',
                                    'display-none' => filled($batch->unitDistribution->distribution),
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

                        @if ($batch->unitDistribution->status == '2')
                            <button @class([
                                'btn',
                                'btn-circle',
                                'yellow-casablanca',
                                'display-none' => blank($batch->unitDistribution->distribution)
                            ]) value="unlock-distribution">
                                @lang('label.UNLOCK')
                            </button>
                        @endif
                </div>
            @endif

            <div id="distributionResult">
                @includeWhen($batch->unitDistribution?->distribution, 'unitDistribution.distribution', ['batch' => $batch, 'distributionResults' => $batch->unitDistribution?->distribution])
            </div>

        </div>
    </div>
</div>



<script>
    $(function(){

        $("#fixTable").tableHeadFixer({
            'z-index' : 50,
        });

        $(document).on('keyup', 'input[data-unit]', function(event){
              grandTotal = perTradeTotal = perUnitTotal = 0;

            $(`input[data-unit=${this.dataset.unit}]`).each(function(index, element){
                perUnitTotal += parseInt(element.value ? element.value : 0);
            })

            $(`input[data-trade=${this.dataset.trade}]`).each(function(index, element){
                perTradeTotal += parseInt(element.value ? element.value : 0);
            })

            $(`input[data-unit]`).each(function(index, element){
                grandTotal += parseInt(element.value ? element.value : 0);
            })

            // console.log(totalPerScienceDivision, totalPerNonScienceDivision)
            if(Number.isInteger(perUnitTotal)) $(`td[data-total-per-unit=${this.dataset.unit}]`).text((index) => perUnitTotal ? perUnitTotal : '-');
            if(Number.isInteger(perTradeTotal)) $(`td[data-total-per-trade=${this.dataset.trade}]`).text((index) => perTradeTotal ? perTradeTotal : '-');
            if(Number.isInteger(grandTotal)) $(`td#grandTotal`).text((index) => grandTotal ? grandTotal : '-');
            // console.log(sum)
        })

        $('input[data-unit]').trigger('keyup');







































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

        if({{ Js::from($batch->unitDistribution?->distribution) }}){
            anchoringResult();
        }

        $(document).on('click', '#unitDemandForm button[value="save-demand"], button[value$="-distribution"]', function(event) {
            event.preventDefault();
            isSavingDemand = this.value == 'save-demand'
            isStartingDistribution = this.value == 'start-distribution'
            isSavingDistribution = ['draft-distribution', 'lock-distribution'].includes(this.value)

            url = isSavingDemand ? "{{ URL::to('unitDistribution/saveDemand') }}"
            : isStartingDistribution ? "{{ URL::to('unitDistribution/distribute') }}"
            : isSavingDistribution ? "{{ URL::to('unitDistribution/saveDistribution') }}"
            : null;

            method = isSavingDemand ? "POST"
            : isStartingDistribution ? "GET"
            : isSavingDistribution ? "POST"
            : null;


            // formData = new FormData($('#tradeDemandForm')[0]);
            formData = isSavingDemand ? new FormData($('#unitDemandForm')[0])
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
