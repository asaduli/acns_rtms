@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-sitemap"></i>@lang('label.UNIT_DISTRIBUTION_DEMAND')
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
      
            <div class="table-responsive"  style="max-height: 550px;">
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
                        @foreach ($units as $unitBranchId =>$unit)

                                @foreach ($unit as $item )

                                <tr>
                                    @if ($loop->first)

                                    <td rowspan="{{ count($unit) }}" class="vcenter">{{$item->unitBranch->name  }}</td>
                                        
                                    @endif
                                    <td>{{ $item->name }}</td>

                                    {!! Form::hidden("demands[$item->id][unit_id]", $item->id) !!}
                                    {!! Form::hidden("demands[$item->id][unit_name]", $item->name) !!}
                                    @foreach ($trades as $trade)
                                    <td class="text-center vcenter">
                                        
                                    {!! Form::hidden("demands[$item->id][allocation][$trade->id][trade_id]", $trade->id) !!}
                                    {!! Form::hidden("demands[$item->id][allocation][$trade->id][trade_name]", $trade->name) !!}
                                    {!! Form::text("demands[$item->id][allocation][$trade->id][number]",  $demandData?->{$item->id}->allocation->{$trade->id}->number, ['class' => 'form-control integer-only text-center', 'autocomplete' => 'off', 'placeholder' => '-', 'data-trade' => $trade->id, 'data-unit'=>$item->id]) !!}       
                                    </td>
                                   @endforeach 
                                   <td class="text-center vcenter" data-total-per-unit={{ $item->id }}></td>

                                </tr>
                                    
                                @endforeach
                            
                        @endforeach
                        <tr>

                            <td colspan="2">@lang('label.GRAND_TOTAL')</td>

                            @foreach ($trades as $trade)
                            <td class="text-center vcenter"  data-total-per-trade={{ $trade->id }}>     
                            </td>
                           @endforeach
                           <td id="grandTotal"></td>

                            
                        </tr>            
                    </tbody>
                </table>
            </div>
            

            <div class="row">
                <div class="col-md-offset-6 col-md-6">
                    <button type="submit" class="btn btn-circle blue-dark" name="trigger" value="draft">
                        @lang('label.SAVE')
                    </button>
                
                        <button type="submit" class="btn btn-circle blue-sharp" name="trigger" value="lock">
                            @lang('label.LOCK')
                        </button>
    
                    {{-- <button type="submit" class="btn btn-circle green" name="trigger" value="start_distribution">
                        @lang('label.SAVE') and @lang('label.START_DISTRIBUTION')
                    </button> --}}
                    {{-- <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.SAVE')
                    </button> --}}
                </div>
            </div>
            {!! Form::close() !!}

        <a href="#" class="btn btn-info" id="distributionBtn">Distribution</a>
        
        </div>
    </div>
</div>



<script>

    $(function(){

        $("#fixTable").tableHeadFixer({
            'z-index' : 50,
            
        });

        $(document).on('keyup', 'input[data-unit]', function(event){
              grandTotal = 0;
              perTradeTotal = perUnitTotal = 0;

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
                        url: "{{ URL::to('unitDistributionDemand/saveDistributionDemand') }}",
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

       $(document).on('click','#distributionBtn',function(event){
        event.preventDefault();
        

       })
    })

</script>
@stop
