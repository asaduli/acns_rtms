@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.MY_PROFILE')
            </div>
        </div>
        <div class="portlet-body">

            <!-- BEGIN PROFILE CONTENT -->

            <!-- BEGIN PROFILE CONTENT -->
            <div class="profile-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-2">
                            <br>
                            <!-- PORTLET MAIN -->
                            <ul class="list-unstyled profile-nav">
                                <li>
                                    @if (!empty($target->photo))
                                    <img src="{{ URL::to('/') }}/public/uploads/instructor/{{ $target->photo }}"
                                        class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                        alt="{{ $target->first_name . ' ' . $target->last_name }}"
                                        style="width: 250px;height: auto;" />
                                    @else
                                    <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                        class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                        alt="{{ $target->first_name . ' ' . $target->last_name }}"
                                        style="width: 250px;height: auto;" />
                                    @endif
                                </li>
                            </ul>
                            <!-- SIDEBAR USER TITLE -->
                            <div class="profile-usertitle">
                                <div class="text-center profile-usertitle-name">
                                    {{ $target->rank .' ' . $target->first_name . ' ' . $target->last_name }}
                                </div>
                            </div>
                            <!-- END SIDEBAR USER TITLE -->
                            <!-- END PORTLET MAIN -->
                        </div>
                        <div class="col-md-10">
                            <div class="portlet portlet-sortable box green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i
                                            class="fa fa-info-circle green-color-style-color"></i>@lang('label.BASIC_INFORMATION')
                                    </div>
                                </div>
                                <div class="portlet-body" style="padding: 8px !important">
                                    <div class="table-responsive">
                            <table class="table table-striped table-bordered table-advance">

                                            <tr>
                                                <th>{!! __('label.RANK') !!}</th>
                                                <td> {!! $target->rank !!}</td>
                                            </tr>
                                            {{-- <tr>
                                                <th>{!! __('label.APPOINTMENT') !!}</th>
                                                <td>{!! $target->appointment->code !!} </td>
                                            </tr> --}}
                                            <tr>
                                                <th>{!! __('label.PERSONEL_NO') !!}</th>
                                                <td>{!! $target->personal_no !!} </td>
                                            </tr>
                                            <tr>
                                                <th>{!! __('label.FULL_NAME') !!}</th>
                                                <td>{{ $target->first_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{!! __('label.OFFICIAL_NAME') !!}</th>
                                                <td>{{ $target->last_name }}</td>
                                            </tr>

                                            <tr>
                                                <th>{!! __('label.EMAIL') !!}</th>
                                                <td>{{ $target->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>{!! __('label.PHONE') !!}</th>
                                                <td>{{ $target->phone }}</td>
                                            </tr>
                            </table>

                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>
</div>
</div>
<!-- END PROFILE CONTENT -->

</div>
</div>
</div>
@stop