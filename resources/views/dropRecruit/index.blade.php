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
            {!! Form::open(['group' => 'form', 'url' => 'dropRecruit/filter', 'class' => 'form-horizontal']) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                        <div class="col-md-8">
                            {!! Form::text(null, $activeBatch->name, [
                                'class' => 'form-control',
                                'id' => 'batchId',
                                'readonly'
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="armyNo">@lang('label.ARMY_NO'): <span
                                class="font-blue-steel tooltips" data-placement="bottom" title="@lang('label.ARMY_NO_FORMAT_SUPPORT')">
                                <i class="fa fa-info-circle "></i></span></label>
                        <div class="col-md-8">
                            {!! Form::text('army_no', Request::get('army_no'), [
                                'class' => 'form-control',
                                'placeholder' => 'Enter Army No',
                                'autocomplete' => 'off',
                                'id' => 'armyNo',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('army_no') }}</span>
                            {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="recruitNo">@lang('label.RECRUIT_NO'): <span
                                class="font-blue-steel tooltips" data-placement="bottom"
                                title="@lang('label.FORMAT_SUPPORT')"><i class="fa fa-info-circle"></i></span></label>
                        <div class="col-md-8">
                            {!! Form::text('recruit_no', Request::get('recruit_no'), [
                                'class' => 'form-control',
                                'placeholder' => 'Enter Recruit No',
                                'autocomplete' => 'off',
                                'id' => 'recruitNo',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                            {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="name">@lang('label.NAME'):</label>
                        <div class="col-md-8">
                            {!! Form::text('name', Request::get('name'), [
                                'class' => 'form-control',
                                'id' => 'name',
                                'placeholder' => 'Recruit Name',
                                'list' => 'recruitName',
                                'autocomplete' => 'off',
                            ]) !!}
                            <datalist id="recruitName">
                                @foreach ($targetArr->getCollection()->pluck('full_name') as $full_name)
                                    <option value="{{ $full_name }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>
                </div>

                <div class="text-center col-md-4">
                    <button type="submit" class="btn btn-md green filter-submit margin-bottom-20 filter-btn">
                        <i class="fa fa-search"></i> @lang('label.FILTER')
                    </button>
                </div>
            </div>
            {!! Form::close() !!}

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter">@lang('label.ARMY_NO')</th>
                            <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                            {{-- <th class="text-center vcenter">@lang('label.BATTERY')</th> --}}
                            {{-- <th class="text-center vcenter">@lang('label.BATCH')</th> --}}
                            <th class="td-actions text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $page = Input::get('page');
                            $page = empty($page) ? 1 : $page;
                            $sl = ($page - 1) * Session::get('paginatorCount');
                        @endphp
                        @forelse($targetArr as $target)
                            <tr>
                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                <td class="text-center vcenter">
                                    <img width="50" src='{{ asset($target->photo ? "public/uploads/recruit/$target->photo" : "public/img/unknown.png") }}' alt="{{ $target->full_name }}">
                                </td>
                                <td class="text-center vcenter">{!! $target->army_no !!}</td>
                                <td class="text-center vcenter">{!! $target->recruit_no !!}</td>
                                <td class="vcenter">{!! $target->full_name !!}</td>
                                {{-- @if($target->drop_status == '0') --}}
                                <td class="text-center vcenter">

                                    @if ($target->dropLog?->status <> '2')
                                        <button type="button" class="btn btn-xs btn-info tooltips dropModal" title="@lang('label.ENTER_DROP_DETAILS')" data-id="{{$target->id}}">
                                            <i class="fa fa-forward"></i>
                                        </button>
                                    @endif

                                    @if ($target->dropLog && $target->dropLog->status <> '2')
                                        <button type="button" class="btn btn-xs btn-danger tooltips button-submit" title="@lang('label.DROP_NOW')" data-action-type="drop" data-id="{{$target->id}}">
                                            <i class="fa fa-scissors"></i>
                                        </button>
                                    @endif

                                    @if ($target->dropLog)
                                        <button type="button" class="btn btn-xs btn-info tooltips button-submit" title="{{ $target->dropLog?->status <> '2' ? __('label.CLEAR_DRAFT') : __('label.REVERT')}}" data-action-type="clear" data-id="{{$target->id}}">
                                            <i class="fa fa-undo"></i>
                                        </button>
                                    @endif


                                </td>
                                {{-- @else
                                    <td class="text-center  vcenter">
                                        <p class="label label-danger">@lang('label.DROPED')</p>
                                    </td>
                                @endif --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                            </tr>
                        @endforelse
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
        $(document).on('click', '.dropModal', function () {
            var recruitId = $(this).data('id');
            $.ajax({
                url: "{{URL::to('dropRecruit/getDropRecruit')}}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    recruit_id: recruitId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (response) {
                    $('#dynamicDropRecruit').html(response.html);
                    App.unblockUI();
                    $('#dropModal').modal('show')
                },
            });
        });

        $(document).on("click", ".button-submit", function () {
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null,
            };
            var formData = ['clear', 'drop'].includes(this.dataset.actionType) ? new FormData() : new FormData($('#submit_form')[0]);
            formData.append("trigger", this.dataset.actionType);
            this.dataset.id ? formData.set("recruit_id", this.dataset.id) : null;
            // console.log(this)
            // return
            trigger = this.dataset.actionType
            swal({
                title: `Are you sure you want to ${trigger} this student?`,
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
                        url: "{{URL::to('dropRecruit/saveDropRecruit')}}",
                        type: "POST",
                        dataType: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: formData,
                        beforeSend: function (res) {
                            App.blockUI({boxed: true});
                        },
                        success: function (res) {
                            toastr.success(res, `This Recruit has been Successfully ${trigger}ed`, options);
                            setTimeout(function () {
                                location.reload();
                            }, 500);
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
    });
</script>
@stop
