<div class="modal-dialog modal-lg">
    <div class="modal-content ">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn red pull-right tooltips" data-dismiss="modal"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h4 class="modal-title">@lang('label.INSTRUCTOR_ASSESSMENT')</h4>
        </div>

        <div class="modal-body">

            <div class="row">
                <div class="col-md-12">
                    <div class="portlet portlet-sortable box green-color-style">
                        <div class="portlet-title ui-sortable-handle">
                            <div class="caption">
                                <i
                                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.BASIC_INFORMATION')
                            </div>
                        </div>

                        {{-- <div class="col-md-2 "> --}}
                            <!-- PORTLET MAIN -->

                            <!-- SIDEBAR USER TITLE -->

                            <!-- END SIDEBAR USER TITLE -->
                            <!-- END PORTLET MAIN -->
                            {{--
                        </div> --}}

                        {{-- <div class="col-md-10"> --}}
                            <div class="portlet-body" style="padding: 8px !important">

                               <div class="col-md-2">
                                <ul class="list-unstyled profile-nav">
                                    <li>
                                        @if (!empty($target->photo))
                                        <img src="{{ URL::to('/') }}/public/uploads/instructor/{{ $target->photo }}"
                                            class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                            alt="{{ $target->first_name . ' ' . $target->last_name  }}"
                                            style="width: 90px;height: 90px;" />
                                        @else
                                        <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                            class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                            alt="{{ $target->first_name . ' ' . $target->last_name}}"
                                            style="width: 90px;height:90px;" />
                                        @endif
                                    </li>
                                </ul>
                               </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance">

                                        <tr>
                                            <th>{!! __('label.RANK') !!}</th>
                                            <td> {!! $target->rank !!}</td>
                                            <th>{!! __('label.FULL_NAME') !!}</th>
                                            <td>{{ $target->first_name.' '.$target->last_name }}</td>
                                        </tr>

                                        <tr>
                                            <th>{!! __('label.PERSONEL_NO') !!}</th>
                                            <td>{!! $target->personal_no !!} </td>
                                            <th>{!! __('label.PHONE') !!}</th>
                                            <td>{{ $target->phone }}</td>
                                        </tr>
                                    </table>

                                </div>

                                {{--
                            </div> --}}

                        </div>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-md-12">
                    <br>
                    <div class="column sortable ">
                        <div class="portlet portlet-sortable box green-color-style">
                            <div class="portlet-title ui-sortable-handle">
                                <div class="caption">
                                    @lang('label.GRADE_BASED_ASSESSMENT')

                                    @php
                                    $gradeBtnDisable ='';
                                   @endphp
                                    @if(!empty($previousGradeMksData))

                                    @if($previousGradeMksData->assessment_status== '1')
                                    <span class="tooltips" title="@lang('label.ASSESSMENT_IN_PROGRESS')"> <i
                                            class="fa fa-plus"></i></span>
                                    @elseif ($previousGradeMksData->assessment_status== '2')

                                    @php
                                        $gradeBtnDisable ='disabled';
                                    @endphp
                                    <span class="tooltips" title="@lang('label.ASSESSMENT_COMPLETED')"> <i
                                            class="fa fa-lock"></i></span>
                                    @endif

                                    @else
                                 
                                    <span class="tooltips" title="@lang('label.ASSESSMENT_PENDING')"> <i
                                            class="fa fa-spinner"></i></span>
                                    @endif

                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                                </div>

                            </div>
                            <div class="portlet-body ">
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="vcenter"> {{ __('label.INSTRUCTOR_NAME') }} </th>

                                                <th class="vcenter"> {{ __('label.GRADE_SCORE') }} </th>
                                                <th class="text-center vcenter" style="width: 20%;">
                                                    {{ trans('label.ACTION') }} </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                @if (!empty($target))



                                                <td>{{ $target->first_name." ". $target->last_name}}</td>

                                                <td>
                                                    {!! Form::select('grade_id', $gradeList,
                                                    isset($previousGradeMksData->grade_id)
                                                    ?$previousGradeMksData->grade_id:null , ['class' =>
                                                    'form-control
                                                    js-source-states', 'id' => 'gradeId']) !!}
                                                </td>

                                                <td class="text-center vcenter">
                                                    <div>

                                                        <button class="btn btn-xs btn-primary tooltips vcenter"
                                                            id="gradeDraftBtn" title="@lang('label.SAVE_AS_DRAFT')"
                                                            data-save_lock_id="1"  {{ $gradeBtnDisable }}>
                                                            <i class="fa fa-edit"></i>
                                                        </button>


                                                        <button class="btn btn-xs btn-success  tooltips"
                                                            id="gradeLockBtn" title="@lang('label.LOCK')"
                                                            data-save_lock_id="2" {{ $gradeBtnDisable }}>
                                                            <i class="fa fa-lock"></i>
                                                        </button>



                                                    </div>
                                                </td>

                                            </tr>



                                            @else
                                            <tr>
                                                <td colspan="6">{{ __('label.NO_DATA_FOUND') }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <br>
                    <div class="column sortable ">
                        <div class="portlet portlet-sortable box green-color-style">
                            <div class="portlet-title ui-sortable-handle">
                                <div class="caption">
                                    @lang('label.TRAIT_BASED_ASSESSMENT')
                                    @php
                                          $traitBtnDisable = '';       
                                    @endphp


                                    @if($previousTraitMksData->isNotEmpty())



                                            @if(isset($traitLockStatus))
                                            <span class="tooltips" title="@lang('label.ASSESSMENT_COMPLETED')">
                                                <i  class="fa fa-lock"></i></span>

                                                    @php
                                                        $traitBtnDisable ='disabled';
                                                    @endphp

                                            
                                            @else
                                            <span class="tooltips" title="@lang('label.ASSESSMENT_IN_PROGRESS')"> <i
                                                    class="fa fa-plus"></i></span>

                                            @endif

                                    @else

                                    <span class="tooltips" title="@lang('label.ASSESSMENT_PENDING')"> <i
                                            class="fa fa-spinner"></i></span>
                                    @endif
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                                </div>

                            </div>
                            <div class="portlet-body">
                                {!! Form::open(array('group' => 'form', 'url' => '#','class' =>
                                'form-horizontal','id' =>'instrAssmtForm1')) !!}

                                {!! Form::hidden('batch_id', $batchId, ['id' => 'instrBatchId']) !!}
                                {!! Form::hidden('instr_id', $target->id, ['id' => 'instrId']) !!}
                                <div class="table-responsive">

                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="vcenter "> {{ __('label.SL_NO') }} </th>
                                                <th class="vcenter text-center"> {{ __('label.TRAIT_CATEGORY') }}
                                                </th>
                                                <th class="vcenter text-center"> {{ __('label.WT') }} </th>
                                            </tr>
                                        </thead>


                                        @php
                                        $sl=1;
                                        @endphp
                                        @if (!empty($traitList))

                                        @foreach ($traitList as $traitId=>$trait)
                                        <tr>

                                            <td class="vcenter">{{ $sl++ }}</td>
                                            <td class="vcenter text-center">{{ $trait }}</td>
                                            <td>
                                                {!! Form::text(
                                                'trait_wt['. $traitId.']',
                                                isset($previousTraitMksData[$traitId]->mks)
                                                ?$previousTraitMksData[$traitId]->mks:null ,
                                                [
                                                'id' => 'traitWt-' . $traitId,
                                                'class' => 'form-control integer-only text-center trait-wt
                                                trait-wt-' .
                                                $traitId,
                                                'placeholder'=>__('label.PUT_A_VALUE_BETWEEN').' '. optional($traitWtSetupData)->from_wt . ' - '. optional($traitWtSetupData)->to_wt,
                                                // $disabled,
                                                ],
                                                ) !!}
                                            </td>

                                        </tr>
                                        @endforeach
                                        <tr>
                                            <th colspan="2" class="text-right ">@lang('label.TOTAL')</th>
                                            <td id="totalTraitWt" class="text-right">{{ isset($prevTraitTotal) ?
                                                $prevTraitTotal: null }}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="text-right ">@lang('label.AVERAGE')</th>
                                            <td id="avarageTraitWt" class="text-right">{{ isset($prevTraitAvg) ?
                                                Helper::numberFormat( $prevTraitAvg): null}}</td>
                                        </tr>
                                        @else
                                        <tr>
                                            <td colspan="6">{{ __('label.NO_DATA_FOUND') }}</td>
                                        </tr>
                                        @endif
                                    </table>

                                    <div class="col-md-offset-5">
                                        <button type="submit" class="btn green-haze " id="traitWtDraftBtn"
                                            data-save_lock_id="1" {{ $traitBtnDisable }}>@lang('label.SAVE_AS_DRAFT')</button>

                                        <button type="submit" id="traitWtLockBtn" class="btn blue-madison "
                                            data-save_lock_id="2" {{ $traitBtnDisable }}>@lang('label.SAVE_AND_LOCK')</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn dark btn-outline">Close</button>

            </div>

            {!! Form::close() !!}
        </div>
    </div>
</div>


<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>

<script type="text/javascript">
        $(document).on('keyup','.trait-wt',function(){
          
          var total=0;
          var avarage=0;
          var count=0;

          var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
          var fromWt =parseInt({{ Js::from(optional($traitWtSetupData)->from_wt) }});
          var toWt =parseInt({{ Js::from(optional($traitWtSetupData)->to_wt) }}) ;

         
        if(!fromWt){
            toastr.error( "Instructor Trait Assmt Wt Not Set");
            $(this).val('');
            return false;
        }
        
          
          var wtVal= parseInt($(this).val());

      

          if( wtVal<fromWt ||wtVal>toWt){
            toastr.error( "Put A Value Between "+fromWt+ " - " +toWt);
            $(this).val('');
            return false;
          }
      
          $.each($('.trait-wt'), function() {



              if($(this).val()){
              total += +parseInt($(this).val());
              count++;
              }      
          });

          //calculating avarage wt
          avarage= total/count;

      
          $("#totalTraitWt").text(total);

          if( !isNaN(avarage) ){
          $("#avarageTraitWt").text(avarage.toFixed(2));
          }
          else{
              $("#avarageTraitWt").text("");
          }
      

  });
</script>