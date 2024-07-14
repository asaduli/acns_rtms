@extends('layouts.default.master')

@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.INSTRUCTOR_LIST')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm  create-new"
                    href="{{ URL::to('instructor/create'.Helper::queryPageStr($qpArr)) }}">
                    @lang('label.CREATE_NEW_INSTRUCTOR')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">

            <div id="instrAssmtModal" class="modal fade" tabindex="-1">
                <div id="instrAssmtModalContent">
                </div>
            </div>
            <div id="filterOpt">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'instructor/filter','class' => 'form-horizontal')) !!}

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.NAME')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), ['class' => 'form-control
                                tooltips', 'id' => 'filSearch', 'title' => 'Name', 'placeholder' => 'Name', 'list' =>
                                'recruitName', 'autocomplete' => 'off']) !!}

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="rankId">@lang('label.RANK')</label>
                            <div class="col-md-8">
                                {!! Form::select('fil_rank_id',$rankList, Request::get('fil_rank_id'), [
                                'class' => 'form-control js-source-states',
                                'id' => 'rankId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH')</label>
                            <div class="col-md-8">
                                {!! Form::select('fil_batch_id', $batchList, Request::get('fil_batch_id'), ['class' =>
                                'form-control js-source-states', 'id' => 'batchId']) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="text-center col-md-4 col-md-offset-4">
                        <div class="form">
                            <button type="submit" class="btn btn-md green filter-submit margin-bottom-20 filter-btn">
                                <i class="fa fa-search"></i> @lang('label.FILTER')
                            </button>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>

            <div class=" text-center">
                <b class="totalNoofRec">@lang('label.TOTAL_NO_OF_INSTRUCTOR'): {{count($targetArr)}}</b>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter">@lang('label.RANK')</th>
                            <th class="text-center vcenter">@lang('label.NAME')</th>
                            <th class="text-center vcenter">@lang('label.PERSONAL_NO')</th>
                            <th class="text-center vcenter">@lang('label.BATCH')</th>
                            <th class="text-center vcenter">@lang('label.DISTRICT')</th>
                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                            <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!$targetArr->isEmpty())
                        <?php
                        $page = Input::get('page');
                        $page = empty($page) ? 1 : $page;
                          $sl = ($page - 1) * Session::get('paginatorCount');
                        $sl = 0;
                        ?>
                        @foreach($targetArr as $target)
                        <tr>
                            <td class="vcenter">{{ ++$sl }}</td>

                            <td class="vcenter">{!! $target->rank !!}</td>
                            <td class="vcenter">{!! $target->first_name . ' ' .$target->last_name !!}
                        
                     

                          @if(isset($prevGradeMksData[$target->id]) || isset($prevTraitMksData[$target->id]) )

                            @if ( isset($prevGradeMksData[$target->id]) && $prevGradeMksData[$target->id] =='2' && isset($traitLockData[$target->id]))
                            <span class="tooltips"  title="@lang('label.ASSESSMENT_COMPLETED')">  <i  class="fa fa-lock "></i></span>  
                            
                            @else
                            <span class="tooltips" title="@lang('label.ASSESSMENT_IN_PROGRESS')"> <i
                                class="fa fa-plus"></i></span>
                           @endif

                           @else
                           <span class="tooltips" title="@lang('label.ASSESSMENT_PENDING')"> <i
                            class="fa fa-spinner"></i></span>

                           @endif
                            </td>
                            <td class="text-center vcenter">{!! $target->personal_no !!}</td>
                            <td class="text-center vcenter">{!! isset($target->batch_name) ? $target->batch_name :
                                __('label.NOT_ASSIGNED_YET') !!}</td>
                            <td class="text-center vcenter">{!! $target->district !!}</td>


                            <td class="text-center vcenter">
                                <?php if (!empty($target->photo)) { ?>
                                <img width="50" height="auto"
                                    src="{{URL::to('/')}}/public/uploads/instructor/{{$target->photo}}"
                                    alt="{{ $target->first_name}}" />
                                <?php } else { ?>
                                <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                    alt="{{ $target->frist_name}}" />
                                <?php } ?>
                            </td>
                            <td class="text-center vcenter">
                                <div>
                                    {!! Form::open(array('url' => 'instructor/' .
                                    $target->id.'/'.Helper::queryPageStr($qpArr))) !!}
                                    {!!Form::hidden('_method', 'DELETE') !!}

                                    <a class="btn btn-xs btn-primary tooltips vcenter" title="Edit"
                                        href="{!! URL::to('instructor/' . $target->id . '/edit'.Helper::queryPageStr($qpArr)) !!}">
                                        <i class="fa fa-pencil"></i>
                                    </a>

                                    <button class="btn btn-xs btn-danger delete tooltips vcenter" title="Delete"
                                        type="submit" data-placement="top" data-rel="tooltip"
                                        data-original-title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <a class="btn btn-xs btn-warning tooltips vcenter " title="Details"
                                        href="{!! URL::to('instructorProfile/' . $target->id.Helper::queryPageStr($qpArr)) !!}">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                  @if (isset($target->batch_name))
                                  <a href="#instrAssmtModal" class="btn btn-xs btn-success instr_assmt_btn tooltips"
                                  data-toggle="modal" data-id="{{ $target->id}}"
                                  data-batch-id="{{isset($target->batch_id)  ? $target->batch_id : null }}"
                                  title="@lang('label.ASSESSMENT')">
                                  <i class="fa fa-edit"></i>
                              </a>

                                  @endif
                                    
                                    {!! Form::close() !!}

                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <?php // @include('layouts.paginator') ?>

        </div>
    </div>
</div>


<script type="text/javascript">
    $(function () {
        $('#dataTable').dataTable({
            "paging": true,
            "info": false,
        });

        $(document).on('click','.instr_assmt_btn',function(){
        var instrId = $(this).data('id');
        var batchId = $(this).data('batch-id');
        $.ajax({
            url: "{{url('instructor/assessmentModal')}}",
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                instr_id: instrId,
                batch_id: batchId,
                
            },

            success: function (res) {
                $('#instrAssmtModal').modal('show');
                $('#instrAssmtModalContent').html(res.html);
            }
        });

    });

    $(document).on("click","#gradeDraftBtn, #gradeLockBtn",function(){

        var saveOrLock= $(this).data("save_lock_id");
        var gradeId = $("#gradeId").val();
        var instructorId=$("#instrId").val(); 
        var batchId = $("#instrBatchId").val();
        var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };

        $.ajax({
            url: "{{url('instructorAssmt/saveGradeMks')}}",
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                instr_id: instructorId,
                grade_id: gradeId,
                batch_id: batchId,
                save_or_lock:saveOrLock,


            },

            success: function (res) {
            toastr.success(res, res.message, options);          
            },

            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 401) {
                 toastr.error(jqXhr.responseJSON.message,options);
                  }


            }
        });
    })

    // $(document).on('keyup','.trait-wt',function(){
          
    //         var total=0;
    //         var avarage=0;
    //         var count=0;

    //         var fromWt = ""
            
    //         var wtVal= parseInt($(this).val());
        
    //         $.each($('.trait-wt'), function() {



    //             if($(this).val()){
    //             total += +parseInt($(this).val());
    //             count++;
    //             }      
    //         });

    //         //calculating avarage wt
    //         avarage= total/count;

        
    //         $("#totalTraitWt").text(total);

    //         if( !isNaN(avarage) ){
    //         $("#avarageTraitWt").text(avarage.toFixed(2));
    //         }
    //         else{
    //             $("#avarageTraitWt").text("");
    //         }
        

    // });


    $(document).on("click","#traitWtDraftBtn ,#traitWtLockBtn",function(e){

        e.preventDefault();
            var saveOrLock =  $(this).data('save_lock_id');
            var form_data = new FormData($('#instrAssmtForm1')[0]);
              
        form_data.append('save_or_lock', saveOrLock);
        var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
                
        $.ajax({
        
            url: "{{ URL::to('instructorAssmt/saveTraitMks') }}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                data:form_data,

            success: function (res) {
                toastr.success(res, res.message, options);
            },

            error: function(jqXhr, ajaxOptions, thrownError) {
                                        if (jqXhr.status == 400) {
                                            var errorsHtml = '';
                                            var errors = jqXhr.responseJSON.message;
                                            var i = 0;
                                            var firstId = 0
                                            $.each(errors, function(key, value) {
                                                errorsHtml += '<li>' + value + '</li>';

                                                var keyArr = key.split('.');
                                                var columnType = keyArr[0];
                                                var traitId = keyArr[1];
                                                console.log(keyArr);

                                                firstId = (i == 0) ? traitId : firstId;

                                                    $('#traitWt-' + traitId).css({
                                                        "border-color": "#DA3F3F"
                                                    });
                                            
                                            

                                                i++;
                                            });
                                            $('#traitWt-' + firstId).focus();

                                            toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                                options);
                                        } else {
                                            if (jqXhr.status == 401) {
                                                toastr.error(jqXhr.responseJSON.message,
                                                    options);
                                            }
                                        }
                                        App.unblockUI();
                                    }
        });


});


   

    });


</script>

@stop