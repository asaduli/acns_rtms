{{-- @extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-exclamation-triangle"></i>@lang('label.RECRUIT_PUNISHMENT')
            </div>
        </div>
        <div class="portlet-body">

            {!! Form::open(array('group' => 'form', 'url' => 'recruitPunishment/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"><strong>{{ $activeBatch->name }}</strong></div>
                        </div>
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="filSearch">@lang('label.NAME'):</label>
                        <div class="col-md-8">
                            {!! Form::text('name', request('name'), [
                                'class' => 'form-control tooltips',
                                'id' => 'filSearch',
                                'title' => 'Name',
                                'placeholder' => 'Name',
                                'list' => 'recruitName',
                                'autocomplete' => 'off',
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="recruitNo">@lang('label.TEMP_NO'): <span
                                class="font-blue-steel tooltips" data-placement="bottom"
                                title="@lang('label.FORMAT_SUPPORT')"><i class="fa fa-info-circle"></i></span></label>
                        <div class="col-md-8">
                            {!! Form::text('recruit_no', request('recruit_no'), [
                                'class' => 'form-control',
                                'placeholder' => 'Enter Temporary No',
                                'autocomplete' => 'off',
                                'id' => 'recruitNo',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="form">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20 filter-btn">
                            <i class="fa fa-search"></i> @lang('label.FILTER')
                        </button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}


            @if($recruitPunishments->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="text-center vcenter">@lang('label.DATE')</th>
                                <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                                <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                                <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                <th class="text-center vcenter">@lang('label.ACTION')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recruitPunishments as $recruitPunishment)
                            <tr>


                                <td class="text-center vcenter">
                                    {{ $recruitPunishment->date }}
                                </td>
                                <td class="text-center vcenter">
                                    {{ $recruitPunishment->punishment }}
                                </td>
                                <td class="text-center vcenter">
                                    <img width="50" src='{{ asset($recruitPunishment->photo ? "public/uploads/recruit/$recruitPunishment->photo" : "public/img/unknown.png") }}' alt="{{ $recruitPunishment->full_name }}">
                                </td>
                                <td class="vcenter">{{ $recruitPunishment->full_name }}</td>
                                <td class="text-center vcenter">{{ $recruitPunishment->army_no }}</td>
                                <td class="text-center vcenter">{{ $recruitPunishment->recruit_no }}</td>
                                <td class="text-center vcenter">
                                    <button type="button" class="btn btn-sm btn-primary punishmentModal" data-recruit-id="{{ $recruitPunishment->id }}">
                                        <i class="fa fa-plus-square"></i> @lang('label.ADD_PUNISHMENT')
                                    </button>
                                </td>
                            </tr>
                            @empty
                                <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
<div class="modal fade" id="recruitPunishmentModal" tabindex="-1" role="basic" aria-hidden="true"></div>
<script type="text/javascript">

    $(function () {
        $(document).on('click', '.punishmentModal', function () {
            var recruitId = $(this).data('recruit-id');
            $.ajax({
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                url: "{{URL::to('recruitPunishment/getPunishmentModal')}}",
                data: {
                    recruit_id: recruitId
                },
                success: function (response) {
                    $('#recruitPunishmentModal').html(response.html);
                    $('#recruitPunishmentModal').modal('show');
                    App.unblockUI();

                    // $(document).on("click", ".button-submit", function () {

                    //     var options = {
                    //         closeButton: true,
                    //         debug: false,
                    //         positionClass: "toast-bottom-right",
                    //         onclick: null,
                    //     };

                    //     // Serialize the form data
                    //     var formData = new FormData($('#submit_form')[0]);
                    //     //if (confirm('Are you sure you want to Drop this student?')) {
                    //     swal({
                    //         title: 'Are you sure you want to Drop this student?',
                    //         type: 'warning',
                    //         showCancelButton: true,
                    //         confirmButtonColor: '#DD6B55',
                    //         confirmButtonText: 'Yes, Drop',
                    //         cancelButtonText: 'No, Cancel',
                    //         closeOnConfirm: true,
                    //         closeOnCancel: true
                    //     }, function (isConfirm) {
                    //         if (isConfirm) {
                    //             $.ajax({
                    //                 type: "POST",
                    //                 dataType: 'json',
                    //                 headers: {
                    //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    //                 },
                    //                 beforeSend: function (res) {
                    //                     App.blockUI({boxed: true});
                    //                 },
                    //                 url: "{{URL::to('dropRecruit/savevDropRecruit')}}",
                    //                 cache: false,
                    //                 contentType: false,
                    //                 processData: false,
                    //                 data: formData,
                    //                 success: function (res) {
                    //                     toastr.success(res, '@lang("label.THIS_RECRUIT_HAS_BEEN_SUCCESSFULLY_DROP")', options);
                    //                     setTimeout(function () {
                    //                         location.reload();
                    //                     }, 1000);
                    //                     App.unblockUI();
                    //                 },
                    //                 error: function (jqXhr, ajaxOptions, thrownError) {

                    //                     var errorsHtml = '';
                    //                     var errors = jqXhr.responseJSON.message;
                    //                     if (jqXhr.status == 400) {
                    //                         $.each(errors, function (key, value) {
                    //                             errorsHtml += '<li>' + value[0] + '</li>';
                    //                         });
                    //                         toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    //                     } else if (jqXhr.status == 401) {
                    //                         toastr.error(jqXhr.responseJSON.message, '', options);
                    //                     } else {
                    //                         toastr.error('Error', 'Something went wrong', options);
                    //                     }
                    //                     App.unblockUI();
                    //                 }
                    //             });
                    //         } else {
                    //             // $('#dropModal').modal('show');
                    //         }
                    //     });
                    // });

                },
            });
        });


        const table = document.querySelector('table');

        let headerCell = null;

        for (let row of table.rows) {
            const firstCell = row.cells[1];
            // console.log(firstCell)

            if (headerCell === null || firstCell.innerText !== headerCell.innerText) {
                headerCell = firstCell;
            } else {
                headerCell.rowSpan++;
                firstCell.remove();
            }
        }

        headerCell = null;
        for (let row of table.rows) {
            const firstCell = row.cells[0];

            if (headerCell === null || firstCell.innerText !== headerCell.innerText) {
                headerCell = firstCell;
            } else {
                headerCell.rowSpan++;
                firstCell.remove();
            }
        }
    });

</script>
@stop --}}

















@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-cubes"></i>@lang('label.PUNISHMENTS')
            </div>
            <div class="actions">
                <a class="btn btn-default btn-sm create-new" href="{{ URL::to('punishments/create'.Helper::queryPageStr($qpArr)) }}"> @lang('label.ADD_NEW_PUNISHMENT')
                    <i class="fa fa-plus create-new"></i>
                </a>
            </div>
        </div>
        <div class="portlet-body">
            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'punishments/filter','class' => 'form-horizontal')) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="filSearch">@lang('label.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search',  Request::get('fil_search'), ['class' => 'form-control tooltips', 'id' => 'filSearch', 'title' => 'Name', 'placeholder' => 'Name', 'list' => 'punishmentList', 'autocomplete' => 'off']) !!}
                                {{-- <datalist id="punishmentList">
                                    @foreach($nameArr as $name)
                                        <option value="{{$name}}">
                                    @endforeach
                                </datalist> --}}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form">
                            <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('label.FILTER')
                            </button>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>

            {{-- <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter vcenter">@lang('label.NAME')</th>
                            <th class="text-center vcenter">@lang('label.ORDER')</th>
                            <th class="text-center vcenter">@lang('label.STATUS')</th>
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
                                <td class="vcenter">{{ ++$sl }}</td>
                                <td class="vcenter">{{ $target->name }}</td>
                                <td class="text-center vcenter">{{ $target->order }}</td>
                                <td class="text-center vcenter">
                                    @if($target->status)
                                        <span class="label label-sm label-success">@lang('label.ACTIVE')</span>
                                    @else
                                        <span class="label label-sm label-warning">@lang('label.INACTIVE')</span>
                                    @endif
                                </td>
                                <td  class="text-center vcenter">
                                    <div>
                                        {{ Form::open(array('url' => "punishments/$target->id/" . Helper::queryPageStr($qpArr))) }}
                                        @method('DELETE')
                                        <a class="btn btn-icon-only btn-primary tooltips" title="Edit" href="{{ URL::to("punishments/$target->id/edit" . Helper::queryPageStr($qpArr)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        {{ Form::close() }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">@lang('label.NO_PUNISHMENT_FOUND')</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> --}}

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="text-center vcenter">@lang('label.DATE')</th>
                            <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                            <th class="text-center vcenter">@lang('label.REMARKS')</th>
                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                            <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter">@lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @php
                            $page = Input::get('page');
                            $page = empty($page) ? 1 : $page;
                            $sl = ($page - 1) * Session::get('paginatorCount');
                        @endphp --}}
                        @forelse($targetArr as $target)
                        <tr>
                            @if($target->dateRowSpan)
                                <td class="text-center vcenter" rowspan="{{ $target->dateRowSpan }}">
                                    {{ $target->date }}
                                </td>
                            @endif
                            @if($target->punishmentRowSpan)
                                <td class="text-center vcenter" rowspan="{{ $target->punishmentRowSpan }}">
                                    {{ $target->punishment }}
                                </td>
                            @endif
                            <td class="text-center vcenter">{{ $target->remarks }}</td>
                            <td class="text-center vcenter">
                                <img width="50" src='{{ asset($target->photo ? "public/uploads/recruit/$target->photo" : "public/img/unknown.png") }}' alt="{{ $target->full_name }}">
                            </td>
                            <td class="vcenter">{{ $target->full_name }}</td>
                            <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                            <td class="text-center vcenter">
                                {{-- <button type="button" class="btn btn-sm btn-primary punishmentModal" data-recruit-id="{{ $target->id }}">
                                    <i class="fa fa-plus-square"></i> @lang('label.ADD_PUNISHMENT')
                                </button> --}}
                                <div>
                                    {{ Form::open(array('url' => "punishments/$target->id/" . Helper::queryPageStr($qpArr))) }}
                                    @method('DELETE')

                                    <a class="btn btn-icon-only btn-primary tooltips" title="Edit" href="{{ URL::to("punishments/$target->id/edit" . Helper::queryPageStr($qpArr)) }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <button class="btn btn-icon-only btn-danger delete tooltips" title="Delete" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>

                                    {{ Form::close() }}
                                </div>
                            </td>
                        </tr>
                        @empty
                            <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_PUNISHMENT_FOUND')</td>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('layouts.paginator')
        </div>
    </div>
</div>
@stop
