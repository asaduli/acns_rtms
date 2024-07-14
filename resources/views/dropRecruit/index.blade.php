@extends('layouts.default.master') 
@section('data_count')

<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.DROP_RECRUIT')
            </div>
        </div>
        <div class="portlet-body">
            <div id="filterOpt">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'dropRecruit/filter','class' => 'form-horizontal')) !!}

            
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                            <div class="col-md-8">
                                {!! Form::select('fil_batch_id', $batchList, Request::get('fil_batch_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
         
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('company_id', $companyList, Request::get('company_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'companyId',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.NAME'):</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control
                                                                                                    tooltips',
                                    'id' => 'filSearch',
                                    'title' => 'Name',
                                    'placeholder' => 'Name',
                                    'list' => 'recruitName',
                                    'autocomplete' => 'off',
                                ]) !!}
                                <datalist id="recruitName">
                                    @if (!$nameArr->isEmpty())
                                        @foreach ($nameArr as $item)
                                            <option value="{{ $item->full_name }}" />
                                        @endforeach
                                    @endif
                                </datalist>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="chestNo">@lang('label.CHEST_NO'): <span
                                    class="font-blue-steel tooltips" data-placement="bottom" title="@lang('label.CHEST_NO_FORMAT_SUPPORT')">
                                    <i class="fa fa-info-circle "></i></span></label>
                            <div class="col-md-8">
                                {!! Form::text('chest_no[]', Request::get('chest_no'), [
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter Chest No',
                                    'autocomplete' => 'off',
                                    'id' => 'chestNo',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('chest_no') }}</span>

                                {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}

                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="recruitNo">@lang('label.TEMP_NO'): <span
                                    class="font-blue-steel tooltips" data-placement="bottom"
                                    title="@lang('label.FORMAT_SUPPORT')"><i class="fa fa-info-circle"></i></span></label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_no[]', Request::get('recruit_no'), [
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter Temporary No',
                                    'autocomplete' => 'off',
                                    'id' => 'recruitNo',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                                {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}


                            </div>
                        </div>
                    </div>


                    <div class="text-center col-md-4 ">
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
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                            <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                            <th class="text-center vcenter">@lang('label.COMPANY')</th>
                            <th class="text-center vcenter">@lang('label.BATCH')</th>
                            {{-- <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th> --}}
                            <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!$targetArr->isEmpty())
                        <?php
                        $page = Input::get('page');
                        $page = empty($page) ? 1 : $page;
                        $sl = ($page - 1) * Session::get('paginatorCount');
                        ?>
                        @foreach($targetArr as $target)
                        <tr>
                            <td class="vcenter">{{ ++$sl }}</td>
                            <td class="text-center vcenter">
                                <?php if (!empty($target->photo)) { ?>
                                    <img width="50" height="60" src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="{{ $target->full_name}}"
                                         />
                                     <?php } else { ?>
                                    <img width="50" height="60" src="{{URL::to('/')}}/public/img/unknown.png" alt="{{ $target->full_name}}" />
                                <?php } ?>
                            </td>
                            <td class=" text-center  vcenter">{!! $target->army_no !!}</td>
                            <td class=" text-center  vcenter">{!! $target->recruit_no !!}</td>
                            <td class="vcenter">{!! $target->full_name !!}</td>
                            <td class="text-center vcenter">{{ !empty($target->company) ? $target->company : __('label.NOT_ASSIGNED_YET') }}</td>
                            <td class="text-center vcenter">{!! $target->batch_name !!}</td>
                            {{-- <td class="text-center vcenter">{!! $target->center_name !!}</td> --}}
                            {{-- <td class="text-center vcenter">{!! $target->arms_service_code !!}</td> --}}
                            @if($target->drop_status == '0')
                            <td class="text-center vcenter">
                                <button type="button" class="btn btn-sm btn-warning dropModal" data-toggle="modal" data-id="{{$target->id}}" data-title=""
                                        data-target="#dropModal">
                                    <i class="fa fa-minus-square"></i> @lang('label.DROP')
                                </button>
                            </td>
                            @else
                            <td class="text-center  vcenter">
                                <p class="label label-danger">@lang('label.DROPED')</p>
                            </td>
                            @endif
                        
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
            @include('layouts.paginator')
        </div>
    </div>

</div>

<div class="modal fade" id="dropModal" tabindex="-1" role="basic" aria-hidden="true">
    <div id="dynamicDropRecruit"></div>
</div>
<script type="text/javascript">
    $(function () {
        //start event for teacher details in modal
        $(document).on('click', '.dropModal', function () {
            var recruitId = $(this).data('id');
//            alert ('hello');
//            alert(filterInfo);return false;

            $.ajax({
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                url: "{{URL::to('dropRecruit/getDropRecruit')}}",
                data: {
                    recruit_id: recruitId
                },
                success: function (response) {
                    App.unblockUI();
                    $('#dynamicDropRecruit').html(response.html);

                    $(document).on("click", ".button-submit", function () {

                        var options = {
                            closeButton: true,
                            debug: false,
                            positionClass: "toast-bottom-right",
                            onclick: null,
                        };

                        // Serialize the form data
                        var formData = new FormData($('#submit_form')[0]);
                        //if (confirm('Are you sure you want to Drop this student?')) {
                        swal({
                            title: 'Are you sure you want to Drop this student?',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#DD6B55',
                            confirmButtonText: 'Yes, Drop',
                            cancelButtonText: 'No, Cancel',
                            closeOnConfirm: true,
                            closeOnCancel: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $.ajax({
                                    type: "POST",
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    beforeSend: function (res) {
                                        App.blockUI({boxed: true});
                                    },
                                    url: "{{URL::to('dropRecruit/savevDropRecruit')}}",
                                    cache: false,
                                    contentType: false,
                                    processData: false,
                                    data: formData,
                                    success: function (res) {
                                        toastr.success(res, '@lang("label.THIS_RECRUIT_HAS_BEEN_SUCCESSFULLY_DROP")', options);
                                        setTimeout(function () {
                                            location.reload();
                                        }, 1000);
                                        App.unblockUI();
                                    },
                                    error: function (jqXhr, ajaxOptions, thrownError) {

                                        var errorsHtml = '';
                                        var errors = jqXhr.responseJSON.message;
                                        if (jqXhr.status == 400) {
                                            $.each(errors, function (key, value) {
                                                errorsHtml += '<li>' + value[0] + '</li>';
                                            });
                                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                                        } else if (jqXhr.status == 401) {
                                            toastr.error(jqXhr.responseJSON.message, '', options);
                                        } else {
                                            toastr.error('Error', 'Something went wrong', options);
                                        }
                                        App.unblockUI();
                                    }
                                });
                            } else {
                                // $('#dropModal').modal('show');
                            }
                        });
                    });

                },
            });
        });
    });

</script>













@stop