<?php
$currentControllerFunction = Route::currentRouteAction();
$currentCont = preg_match('/([a-z]*)@/i', request()->route()->getActionName(), $currentControllerFunction);
$controllerName = str_replace('controller', '', strtolower($currentControllerFunction[1]));
$routeName = strtolower(Route::getFacadeRoot()->current()->uri());
//echo '<pre>';print_r($permittedReportArr);echo '</pre>';
?>
<div class="page-sidebar-wrapper">
    <div class="page-sidebar navbar-collapse collapse">
        <ul id="addsidebarFullMenu" class="page-sidebar-menu  page-header-fixed" data-keep-expanded="false"
            data-auto-scroll="true" data-slide-speed="200" style="padding-top: 10px">
            <!--li class="sidebar-toggler-wrapper hide">
                <div class="sidebar-toggler">
                    <span></span>
                </div>
            </li-->

            <li <?php $current = in_array($controllerName, ['dashboard']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                <a href="{{ url('/dashboard') }}" class="nav-link">
                    <i class="icon-home"></i>
                    <span class="title"> @lang('label.DASHBOARD')</span>
                </a>
            </li>


            @if (in_array(Auth::user()->group_id, ['2']))
                <!-- start administrative menu -->
                <li <?php
                $current = in_array($controllerName, ['user', 'rank', 'appointment', 'armsservice']) ? 'start active open' : '';
                ?>class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-user"></i>
                        <span class="title">@lang('label.USER_MANAGEMENT')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['user']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/user') }}" class="nav-link ">
                                <span class="title">@lang('label.USER')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['rank']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/rank') }}" class="nav-link ">
                                <span class="title">@lang('label.RANK')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['appointment']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/appointment') }}" class="nav-link ">
                                <span class="title">@lang('label.APPOINTMENT')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['armsservice']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/armsService') }}" class="nav-link ">
                                <span class="title">@lang('label.ARMS_SERVICES')</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li <?php
                $current = in_array($controllerName, ['trainingyear', 'batch', 'term', 'termtobatch', 'module', 'subject', 'branch', 'event', 'particular', 'characterassessment','remark']) ? 'start active open' : '';
                ?>class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-cogs"></i>
                        <span class="title">@lang('label.ASSESSMENT_SETUP')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">

                        @php
                            $current = in_array($controllerName, [
                                'trainingyear',
                                'batch',
                                'term',
                                'termtobatch',
                                'module',
                                'subject',
                                'branch',
                                'event',
                                'particular',
                                'remark',
                            ])
                                ? 'start active open'
                                : '';
                        @endphp
                        <li class="nav-item {{ $current }}">
                            <a href="javascript:;" class="nav-link nav-toggle">
                                {{-- <i class="fa fa-th"></i> --}}
                                <span class="title">@lang('label.ASSESSMENT_PARAMETERS')</span>
                                <span class="arrow"></span>
                            </a>

                            <ul class="sub-menu">
                                <li <?php $current = in_array($controllerName, ['trainingyear']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/trainingYear') }}" class="nav-link">
                                        <span class="title">@lang('label.TRAINING_YEAR')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['batch']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                                    <a href="{{ url('/batch') }}" class="nav-link ">
                                        <span class="title">@lang('label.BATCH')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['term']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/term') }}" class="nav-link">
                                        <span class="title">@lang('label.TERM')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['termtobatch']) && $routeName == 'termtobatch' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/termToBatch') }}" class="nav-link ">
                                        <span class="title">@lang('label.TERM_SCHEDULING')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['termtobatch']) && $routeName == 'termtobatch/activationorclosing' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('termToBatch/activationOrClosing') }}" class="nav-link ">
                                        <span class="title">@lang('label.TERM_ACTIVATION_CLOSING')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['module']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/module') }}" class="nav-link ">
                                        <span class="title">@lang('label.MODULE')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['subject']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/subject') }}" class="nav-link ">
                                        <span class="title">@lang('label.SUBJECT')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['branch']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/branch') }}" class="nav-link ">
                                        <span class="title">@lang('label.BRANCH')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['event']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/event') }}" class="nav-link ">
                                        <span class="title">@lang('label.EVENT')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['particular']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/particular') }}" class="nav-link ">
                                        <span class="title">@lang('label.DETAIL_EVENT')</span>
                                    </a>
                                </li>
                                 <li <?php $current = in_array($controllerName, ['remark']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/remark') }}" class="nav-link ">
                                        <span class="title">@lang('label.REMARK')</span>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li <?php $current = in_array($controllerName, ['characterassessment']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/characterAssessment') }}" class="nav-link ">
                                <span class="title">@lang('label.CHARACTER_ASSESSMENT_CONFIGURATION')</span>
                            </a>
                        </li>

                        {{-- <li <?php $current = in_array($controllerName, ['postcode']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/postCode') }}" class="nav-link ">
                                <span class="title">@lang('label.POST_CODE')</span>
                            </a>
                        </li> --}}

                        {{-- <li <?php $current = in_array($controllerName, ['configuration']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/configuration') }}" class="nav-link ">
                                <span class="title">@lang('label.CONFIGURATION')</span>
                            </a>
                        </li> --}}
                    </ul>
                </li>





































                <?php
                $current = in_array($controllerName, ['centertobatch', 'moduletobatch', 'subjecttomodule', 'eventtosubject', 'particulartoevent', 'squadtobatch', 'batterytosquad', 'rectoictobatch', 'termtoevent', 'termtoparticular', 'branchtosubject', 'branchtobatch', 'characterassessmenttobroic', 'noofparticular']) ? 'start active open' : '';
                ?>
                <li class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-cog"></i>
                        <span class="title">@lang('label.RELATIONSHIP_SETUP')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['moduletobatch']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/moduleToBatch') }}" class="nav-link ">
                                <span class="title">@lang('label.MODULE_TO_BATCH')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['rectoictobatch']) && $routeName == 'rectoictobatch' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('rectOicToBatch') }}" class="nav-link ">
                                <span class="title">@lang('label.RECT_OIC_TO_BATCH')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['squadtobatch']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/squadToBatch') }}" class="nav-link ">
                                <span class="title">@lang('label.SQUAD_TO_BATCH')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['branchtobatch']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('branchToBatch') }}" class="nav-link ">
                                <span class="title">@lang('label.BRANCH_TO_BATCH')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['batterytosquad']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/batteryToSquad') }}" class="nav-link ">
                                <span class="title">@lang('label.BATTERY_TO_SQUAD')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['subjecttomodule']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/subjectToModule') }}" class="nav-link ">
                                <span class="title">@lang('label.SUBJECT_TO_MODULE')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['eventtosubject']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/eventToSubject') }}" class="nav-link ">
                                <span class="title">@lang('label.EVENT_TO_SUBJECT')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['noofparticular']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/noOfDetailEvent') }}" class="nav-link ">
                                <span class="title">@lang('label.NO_OF_PARTICULAR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['particulartoevent']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/particularToEvent') }}" class="nav-link ">
                                <span class="title">@lang('label.PARTICULAR_TO_EVENT')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['termtoevent']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('termToEvent') }}" class="nav-link ">
                                <span class="title">@lang('label.TERM_TO_EVENT')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['termtoparticular']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('termToParticular') }}" class="nav-link ">
                                <span class="title">@lang('label.TERM_TO_PARTICULAR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['branchtosubject']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('branchToSubject') }}" class="nav-link ">
                                <span class="title">@lang('label.BRANCH_TO_SUBJECT')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['characterassessmenttobroic']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('characterAssessmentToBrOic') }}" class="nav-link ">
                                <span class="title">@lang('label.CHARACTER_ASSMT_TO_BR_OIC')</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li <?php
                $current = in_array($controllerName, ['modulewtdistr', 'subjectwtdistr', 'eventwtdistr', 'observationwtdistr', 'characterassmtwtdistr', 'instructorwtdistr', 'mutualassmtwtdistr', 'tradeeventmksdistr', 'particularwtdistr', 'instructortraitwtsetup', 'bonuswtdistr', 'penaltywtdistr', 'bonuspenaltywtdistr']) ? 'start active open' : '';
                ?> class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-check"></i>
                        <span class="title">@lang('label.MKS_WT_DISTR')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['modulewtdistr']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/moduleWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.MODULE_WT_DISTR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['subjectwtdistr']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/subjectWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.SUBJECT_WT_DISTR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['eventwtdistr']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/eventWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.EVENT_WT_DISTR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['particularwtdistr']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/particularWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.PARTICULAR_WT_DISTR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['characterassmtwtdistr']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/characterAssmtWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.CHARACTER_ASSESSMENT_WT_DISTR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['observationwtdistr']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item ">
                            <a href="{{ url('/observationWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.OBSERVATION_WT_DISTR')</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <?php
                $current = in_array($controllerName, ['revisednoofparticular', 'revisedevent', 'revisedparticulartoevent', 'revisedparticularwtdistr']) ? 'start active open' : '';
                ?>
                <li class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-cog"></i>
                        <span class="title">@lang('label.REVISED_SETUP')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">

                        <li <?php $current = in_array($controllerName, ['revisedevent']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/revisedEvent') }}" class="nav-link ">
                                <span class="title">@lang('label.REVISED_EVENT')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['revisednoofparticular']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/revisedNoOfParticular') }}" class="nav-link ">
                                <span class="title">@lang('label.REVISED_NO_OF_PARTICULAR')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['revisedparticulartoevent']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/revisedParticularToEvent') }}" class="nav-link ">
                                <span class="title">@lang('label.REVISED_PARTICULAR_TO_EVENT')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['revisedparticularwtdistr']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/revisedParticularWtDistr') }}" class="nav-link ">
                                <span class="title">@lang('label.REVISED_PARTICULAR_WT_DISTR')</span>
                            </a>

                    </ul>
                </li>
            @endif

            @if (in_array(Auth::user()->group_id, ['2']))
                <li <?php
                $current = in_array($controllerName, ['recruit', 'recruitdetails', 'squad', 'battery', 'recruittosquad', 'dropcategory', 'droprecruit', 'modifyrctposition', 'recruittotrade','recruittounit']) ? 'start active open' : '';
                ?> class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-users"></i>
                        <span class="title">@lang('label.RECRUIT_MANAGEMENT')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['recruit', 'recruitdetails']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/recruit') }}" class="nav-link ">
                                <span class="title">@lang('label.RECRUIT')</span>
                            </a>
                        </li>

                        @php
                            $current = in_array($controllerName, [  'squad', 'battery', 'recruittosquad','recruittotrade', 'recruittounit' ])? 'start active open' : '';
                        @endphp
                        <li class="nav-item {{ $current }}">
                            <a href="javascript:;" class="nav-link nav-toggle">
                                {{-- <i class="fa fa-th"></i> --}}
                                <span class="title">@lang('label.RECRUIT_GROUPING')</span>
                                <span class="arrow"></span>
                            </a>
                            <ul class="sub-menu">
                                <li <?php $current = in_array($controllerName, ['squad']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/squad') }}" class="nav-link ">
                                        <span class="title">@lang('label.SQUAD')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['battery']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/battery') }}" class="nav-link ">
                                        <span class="title">@lang('label.BATTERY')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['recruittosquad']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/recruitToSquad') }}" class="nav-link ">
                                        <span class="title">@lang('label.RECRUIT_TO_SQUAD')</span>
                                    </a>
                                </li>
                                <li <?php $current = in_array($controllerName, ['recruittotrade']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/recruitToTrade') }}" class="nav-link ">
                                        <span class="title">@lang('label.RECRUIT_TO_TRADE')</span>
                                    </a>
                                </li>
                                <li <?php $current = in_array($controllerName, ['recruittounit']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('/recruitToUnit') }}" class="nav-link ">
                                        <span class="title">@lang('label.RECRUIT_TO_POSTED_UNIT')</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li <?php $current = in_array($controllerName, ['dropcategory']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/dropCategory') }}" class="nav-link ">
                                <span class="title">@lang('label.DROP_CATEGORY')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['droprecruit']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/dropRecruit') }}" class="nav-link ">
                                <span class="title">@lang('label.DROP_RECRUIT')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['modifyrctposition']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/modify-rct-position') }}" class="nav-link ">
                                <span class="title">@lang('label.SET_UNIQUE_POSITION')</span>
                            </a>
                        </li>


                    </ul>
                </li>

                <li <?php
                $current = in_array($controllerName, ['trade', 'unit', 'punishment', 'paradestateparameter', 'paradeparameterconfiguration', 'skill']) ? 'start active open' : '';
                ?>class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-bars"></i>
                        <span class="title">@lang('label.RECRUIT_PARAMETERS')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['trade']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/trades') }}" class="nav-link ">
                                <span class="title">@lang('label.TRADE')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['unit']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/unit') }}" class="nav-link ">
                                <span class="title">@lang('label.UNIT')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['punishment']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/punishments') }}" class="nav-link ">
                                <span class="title">@lang('label.PUNISHMENTS')</span>
                            </a>
                        </li>

                        @php
                            $current = in_array($controllerName, [
                                'paradestateparameter',
                                'paradeparameterconfiguration',
                            ])
                                ? 'start active open'
                                : '';
                        @endphp
                        <li class="nav-item {{ $current }}">
                            <a href="javascript:;" class="nav-link nav-toggle">
                                {{-- <i class="fa fa-th"></i> --}}
                                <span class="title">@lang('label.PARADE_STATE')</span>
                                <span class="arrow"></span>
                            </a>
                            <ul class="sub-menu">
                                <li <?php $current = in_array($controllerName, ['paradestateparameter']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('paradeState') }}" class="nav-link ">
                                        {{-- <i class="{{ !empty($iconArr[15]) ? $iconArr[15] : '' }}"></i> --}}
                                        <span class="title">@lang('label.PARAMETERS')</span>
                                    </a>
                                </li>

                                <li <?php $current = in_array($controllerName, ['paradeparameterconfiguration']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                    <a href="{{ url('paradeParameterConfiguration') }}" class="nav-link ">
                                        {{-- <i class="{{ !empty($iconArr[8]) ? $iconArr[8] : '' }}"></i> --}}
                                        <span class="title">@lang('label.PARADE_PARAMETER_CONFIGURATION')
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li <?php $current = in_array($controllerName, ['skill']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/skill') }}" class="nav-link">
                                <span class="title">@lang('label.SKILL')</span>
                            </a>
                        </li>

                        {{-- <li <?php $current = in_array($controllerName, ['profession']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/profession') }}" class="nav-link">
                                <span class="title">@lang('label.PROFESSION')</span>
                            </a>
                        </li> --}}

                        {{-- <li <?php $current = in_array($controllerName, ['civilcasecategory']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/civilCaseCategory') }}" class="nav-link">
                                <span class="title">@lang('label.CIVIL_CASE_CATEGORY')</span>
                            </a>
                        </li> --}}
                    </ul>
                </li>

                {{-- <li <?php $current = in_array($controllerName, ['unlockobsnmark']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-unlock"></i>
                        <span class="title">@lang('label.UNLOCK_REQUEST')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['unlockobsnmark']) && $routeName == 'unlockobsnmark/bonuspenaltyunlockreq' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockObsnMark/bonusPenaltyUnlockReq') }}" class="nav-link ">
                                <span class="title">@lang('label.UNLOCK_REQUEST_BONUS_PENALTY_MKS')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['unlockobsnmark']) && $routeName == 'unlockobsnmark/comdtunlockreq' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockObsnMark/comdtUnlockReq') }}" class="nav-link ">
                                <span class="title">@lang('label.UNLOCK_REQUEST_COMDT_OBSN_MKS')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['unlockobsnmark']) && $routeName == 'unlockobsnmark/dycomdtunlockreq' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockObsnMark/dyComdtUnlockReq') }}" class="nav-link ">
                                <span class="title">@lang('label.UNLOCK_REQUEST_DY_COMDT_OBSN_MKS')</span>
                            </a>
                        </li>

                        <li <?php $current = in_array($controllerName, ['unlockobsnmark']) && $routeName == 'unlockobsnmark/bncomdunlockreq' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockObsnMark/bnComdUnlockReq') }}" class="nav-link ">
                                <span class="title">@lang('label.UNLOCK_REQUEST_BN_COMD_OBSN_MKS')</span>
                            </a>
                        </li>
                    </ul>
                </li> --}}

                {{-- <li <?php $current = in_array($controllerName, ['rctstate']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-clock-o"></i>
                        <span class="title">@lang('label.RCT_STATE')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['rctstate']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('rctState/unlockReqList') }}" class="nav-link ">
                                <span class="title">@lang('label.UNLOCK_REQUEST')</span>
                            </a>
                        </li>
                    </ul>
                </li> --}}



                {{-- <?php
                $current = in_array($controllerName, ['documentcategory', 'document']) ? 'start active open' : '';
                ?>
                <li class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-file-pdf-o"></i>
                        <span class="title">@lang('label.DOCUMENT')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['documentcategory']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/documentCategory') }}" class="nav-link ">
                                <span class="title">@lang('label.DOCUMENT_CATEGORY')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['document']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/document') }}" class="nav-link ">
                                <span class="title">@lang('label.DOCUMENT')</span>
                            </a>
                        </li>
                    </ul>
                </li> --}}

                {{-- <?php
                $current = in_array($controllerName, ['photoalbum', 'gallery']) ? 'start active open' : '';
                ?>
                <li class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-photo"></i>
                        <span class="title">@lang('label.GALLERY')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <li <?php $current = in_array($controllerName, ['photoalbum']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/photoAlbum') }}" class="nav-link ">
                                <span class="title">@lang('label.PHOTO_ALBUM')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['gallery']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('/gallery') }}" class="nav-link ">
                                <span class="title">@lang('label.GALLERY')</span>
                            </a>
                        </li>
                    </ul>
                </li> --}}
            @endif

            @canany(['br_oic', 'rect_oic'])
                <li <?php $current = in_array($controllerName, ['assessment']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/assessment') }}" class="nav-link ">
                        <i class="fa fa-pencil-square-o"></i>
                        <span class="title">@lang('label.EVENT_ASSESSMENT')</span>
                    </a>
                </li>
            @endcan

            @canAny(['rect_oic', 'br_oic'])

                <li <?php $current = in_array($controllerName, ['characterassessmentmarking']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/characterAssessmentMarking') }}" class="nav-link ">
                        <i class="fa fa-pencil-square-o"></i>
                        <span class="title">@lang('label.CHARACTER_ASSESSMENT')</span>
                    </a>
                </li>

                @cannot('br_oic')
                    <li <?php $current = in_array($controllerName, ['observationmksrectoic']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('/observationMksRectOic') }}" class="nav-link ">
                            <i class="fa fa-bars"></i>
                            <span class="title">@lang('label.OBSN_MKS')</span>
                        </a>
                    </li>
                @endcannot
            @endcan

            @can('si')
                <li <?php $current = in_array($controllerName, ['observationmkssi']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/observationMksSi') }}" class="nav-link ">
                        <i class="fa fa-bars"></i>
                        <span class="title">@lang('label.OBSN_MKS')</span>
                    </a>
                </li>
            @endcan

            @can('ci')
                <li <?php $current = in_array($controllerName, ['observationmksci']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/observationMksCi') }}" class="nav-link ">
                        <i class="fa fa-bars"></i>
                        <span class="title">@lang('label.OBSN_MKS')</span>
                    </a>
                </li>
            @endcan

            @can(['batch_nco'])
                <li <?php $current = in_array($controllerName, ['rctstate']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/rctState') }}" class="nav-link ">
                        <i class="fa fa-clock-o"></i>
                        <span class="title">@lang('label.RCT_STATE')</span>
                    </a>
                </li>
            @endcan

            @can(['super_admin'])
                <li <?php $current = in_array($controllerName, ['recruitpunishment']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/recruitPunishment') }}" class="nav-link ">
                        <i class="fa fa-exclamation-triangle"></i>
                        <span class="title">@lang('label.RECRUIT_PUNISHMENT')</span>
                    </a>
                </li>
                <li <?php $current = in_array($controllerName, ['tradedistribution']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/tradeDistribution') }}" class="nav-link ">
                        <i class="fa fa-sitemap"></i>
                        <span class="title">@lang('label.TRADE_DISTRIBUTION')</span>
                    </a>
                </li>
                <li <?php $current = in_array($controllerName, ['unitdistribution']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/unitDistribution') }}" class="nav-link ">
                        <i class="fa fa-sitemap"></i>
                        <span class="title">@lang('label.UNIT_DISTRIBUTION')</span>
                    </a>
                </li>
            @endcan

            {{-- @if (in_array(Auth::user()->group_id, [1, 3, 4, 5, 6, 7, 8, 10, 11, 12, 13])) --}}
            <li <?php $current = in_array($routeName, ['dynamicsearch']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                <a href="{{ url('dynamicSearch') }}" class="nav-link ">
                    <i class="fa fa-search"></i>
                    <span class="title" id="dynamicSearch">@lang('label.DYNAMIC_SEARCH')</span>
                </a>
            </li>
            {{-- @endif --}}

            @canAny(['si', 'ci', 'super_admin'])
                <li <?php $current = in_array($controllerName, ['unlockobsnmark', 'unlockrequest', 'unlockcharacterassessmentrequest','rctstate']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-unlock"></i>
                        <span class="title">@lang('label.UNLOCK_REQUEST')</span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">

                        <li <?php $current = in_array($controllerName, ['unlockrequest']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockRequest') }}" class="nav-link ">
                                <span class="title">@lang('label.EVENT_ASSESSMENT')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['unlockcharacterassessmentrequest']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockCharacterAssessmentRequest') }}" class="nav-link ">
                                <span class="title">@lang('label.CHARACTER_ASSESSMENT')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['unlockobsnmark']) && $routeName == 'unlockobsnmark/unlockreqobsn' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('unlockObsnMark/unlockReqObsn') }}" class="nav-link ">
                                <span class="title">@lang('label.RECTOIC_OBSN')</span>
                            </a>
                        </li>
                        <li <?php $current = in_array($controllerName, ['rctstate']) && $routeName == 'rctstate/unlockreqlist' ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                            <a href="{{ url('rctState/unlockReqList') }}" class="nav-link ">
                                <span class="title">@lang('label.RCT_STATE')</span>
                            </a>
                        </li>



                    </ul>
                </li>

                {{-- <li <?php $current = in_array($controllerName, ['document']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('/document') }}" class="nav-link ">
                            <i class="fa fa-file-archive-o"></i>
                            <span class="title">@lang('label.DOCUMENT_GALLERY')</span>
                        </a>
                </li>

                <li <?php $current = in_array($controllerName, ['album']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/album') }}" class="nav-link ">
                        <i class="fa fa-photo"></i>
                        <span class="title">@lang('label.PHOTO_GALLERY')</span>
                    </a>
                </li> --}}
            @endcan

            <?php
            $iconArr = [
                '1' => 'fa fa-search',
                '2' => 'fa fa-file-text-o',
                '3' => 'fa fa-adjust',
                '4' => 'fa fa-asterisk',
                '5' => 'fa fa-certificate',
                '6' => 'fa fa-check-circle',
                '7' => 'fa fa-cube',
                '8' => 'fa fa-dot-circle-o',
                '9' => 'fa fa-external-link-square',
                '10' => 'fa fa-gear',
                '11' => 'fa fa-globe',
                '12' => 'fa fa-hdd-o',
                '13' => 'fa fa-industry',
                '14' => 'fa fa-inbox',
                '15' => 'fa fa-life-bouy',
                '16' => 'fa fa-square',
                '17' => 'fa fa-sun-o',
                '18' => 'fa fa-tachometer',
                '19' => 'fa fa-tasks',
                '20' => 'fa fa-university',
                '21' => 'fa fa-tag',
                '22' => 'fa fa-clone',
                '23' => 'fa fa-circle',
                '24' => 'fa fa-gg',
                '25' => 'fa fa-users',
                '26' => 'fa fa-heartbeat',
                '27' => 'fa fa-exchange',
            ];
            ?>
            <li <?php
            $current = in_array($controllerName, [
                                                  'detaileventresultreport',
                                                   'droprecruitlist', 
                                                   'markwtdistrreport',
                                                   'eventwiseresultreport',
                                                    'eventwiseresultcom', 
                                                    'recruitlistreport',
                                                    'courseresultreport',
                                                    'coursedetailsresultreport', 
                                                    'squadlistreport', 
                                                    'recruitprofilereport',
                                                    'recruitbiodatareport',
                                                    'coursereport',
                                                    'religionwisesummaryreport',
                                                    'maritalstatusreport', 
                                                    'familystatusreport',
                                                    'politicallyinvolvedlist',
                                                    'rectskillsetreport',
                                                    'jobexperiencedlist', 
                                                    'zonalstate',
                                                    'academicreport', 
                                                    'resultanalysis',
                                                    'borderdistancereport',
                                                    'querybuilderreport',
                                                    'subjectstate',
                                                    'squadanalysis',
                                                    'batteryanalysis',
                                                    'districtsummary',
                                                    'sschsccomreport',
                                                    'bruanalysis',
                                                    'reportanalysis',
                                                    'recruitperformance',
                                                    'nominalrollreport',
                                                    'termwiseresultreport',
                                                    'coywiseresultreport',
                                                    'instructorgradeanalysis',
                                                    'instructortraitreport', 
                                                    'recruithealthprofilereport',
                                                    'detaileventwiseresultcom',
                                                    'recruitpunishmentreport',
                                                    'paradestatereport',
                                                    'coursereport',
                                                    'logreport',
                                                    'recruitassessmentprofilereport'
                                                    ]) ? 'start active open' : '';
            ?> class="nav-item {{ $current }}">
                <a href="javascript:;" class="nav-link nav-toggle">
                    <i class="fa fa-file-text-o"></i>
                    <span class="title">@lang('label.REPORT')</span>
                    <span class="arrow"></span>
                </a>
                <ul class="sub-menu">

                    <li <?php $current = in_array($controllerName, ['detaileventresultreport', 'eventwiseresultreport', 'eventwiseresultcom', 'coursedetailsresultreport', 'coywiseresultreport', 'termwiseresultreport', 'courseresultreport', 'detaileventwiseresultcom', 'paradestatereport']) ? 'start active open' : '';
                    ?> class="nav-item {{ $current }}">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-edit"></i>
                            <span class="title">@lang('label.RESULT')</span>
                            <span class="arrow"></span>
                        </a>
                        <ul class="sub-menu">

                            <li <?php $current = in_array($controllerName, ['eventwiseresultreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('eventWiseResult') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[4]) ? $iconArr[4] : '' }}"></i>
                                    <span class="title">@lang('label.EVENT_WISE_RESULT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['eventwiseresultcom']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('eventWiseResultCom') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[7]) ? $iconArr[7] : '' }}"></i>
                                    <span class="title">@lang('label.EVENT_WISE_RESULT') (@lang('label.COMBINATION'))</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['detaileventresultreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('detailEventResult') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[15]) ? $iconArr[15] : '' }}"></i>
                                    <span class="title">@lang('label.SQUAD_WISE_RESULT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['detaileventwiseresultcom']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('detailEventWiseResultCom') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[8]) ? $iconArr[8] : '' }}"></i>
                                    <span class="title">@lang('label.DETAIL_EVENT')
                                        (@lang('label.COMBINATION'))</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['termwiseresultreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('termWiseResult') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[24]) ? $iconArr[24] : '' }}"></i>
                                    <span class="title">@lang('label.TERM_WISE_RESULT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['courseresultreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('courseResult') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[22]) ? $iconArr[22] : '' }}"></i>
                                    <span class="title">@lang('label.COURSE_RESULT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['coursedetailsresultreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('courseDetailsResult') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[2]) ? $iconArr[2] : '' }}"></i>
                                    <span class="title">@lang('label.COURSE_DETAILS_RESULT')</span>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li <?php $current = in_array($controllerName, ['droprecruitlist']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('dropRecruitList') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[8]) ? $iconArr[8] : '' }}"></i>
                            <span class="title">@lang('label.DROP_RECRUIT_LIST')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['recruitpunishmentreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('recruit-punishment-report') }}" class="nav-link ">
                            <i class="fa fa-exclamation-triangle"></i>
                            <span class="title">@lang('label.RECRUIT_PUNISHMENT')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['recruitbiodatareport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('recruitBioData') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[13]) ? $iconArr[13] : '' }}"></i>
                            <span class="title">@lang('label.RECRUIT_BIO_DATA')</span>
                        </a>
                    </li>

                    <li <?php $current = in_array($controllerName, ['markwtdistrreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('markWtDistr') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[10]) ? $iconArr[10] : 'fa fa-pie-chart' }}"></i>
                            <span class="title">@lang('label.MARKS_WT_DISTRIBUTION')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['nominalrollreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('nominalRoll') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[25]) ? $iconArr[25] : '' }}"></i>
                            <span class="title">@lang('label.NOMINAL_ROLL')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['squadlistreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('squadList') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[12]) ? $iconArr[12] : '' }}"></i>
                            <span class="title">@lang('label.BATCH_WISE_SQUAD')</span>
                        </a>
                    </li>
                    {{-- <li <?php $current = in_array($controllerName, ['recruitprofilereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('recruitProfile') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[14]) ? $iconArr[14] : '' }}"></i>
                            <span class="title">@lang('label.RECRUIT_PROFILE')</span>
                        </a>
                    </li> --}}

                    <li <?php $current = in_array($controllerName, ['recruitassessmentprofilereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ route('recruitAssessmentProfile.index') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[14]) ? $iconArr[14] : '' }}"></i>
                            <span class="title">@lang('label.RECRUIT_ASSESSMENT_PROFILE')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['coursereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('courseReport') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[15]) ? $iconArr[15] : '' }}"></i>
                            <span class="title">@lang('label.COURSE_REPORT')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['logreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('logReport') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[16]) ? $iconArr[16] : '' }}"></i>
                            <span class="title">@lang('label.LOG_REPORT')</span>
                        </a>
                    </li>
                    <li <?php $current = in_array($controllerName, ['paradestatereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('paradeStateReport') }}" class="nav-link ">
                            <i class="{{ !empty($iconArr[27]) ? $iconArr[27] : '' }}"></i>
                            <span class="title">@lang('label.PARADE_STATE')</span>
                        </a>
                    </li>


                    <li <?php $current = in_array($controllerName, ['squadanalysis', 'batteryanalysis', 'reportanalysis', 'recruitperformance', 'querybuilderreport', 'sschsccomreport', 'districtsummary', 'bruanalysis']) ? 'start active open' : '';
                    ?> class="nav-item {{ $current }}">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-edit"></i>
                            <span class="title">@lang('label.ANALYTICS_AND_STSTISTICS')</span>
                            <span class="arrow"></span>
                        </a>
                        <ul class="sub-menu">
                            <li <?php $current = in_array($controllerName, ['squadanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/squadAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.SQUAD')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['batteryanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/batteryAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.BATTERY')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['reportanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/reportAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.REPORT_ANALYSIS')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['recruitperformance']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/recruitPerformance') }}" class="nav-link">
                                    <span class="title">@lang('label.RECRUIT_PERFORMANCE')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['querybuilderreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/queryBuilder') }}" class="nav-link">
                                    <span class="title">@lang('label.QUERY_BUILDER')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['sschsccomreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/sscHscCom') }}" class="nav-link">
                                    <span class="title">@lang('label.SSC_HSC_COMPETITIVE_ANALYSIS')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['districtsummary']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/districtSummary') }}" class="nav-link">
                                    <span class="title">@lang('label.DISTRICT_SUMMARY')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['bruanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/bruAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.BRU')</span>
                                </a>
                            </li>
                        </ul>
                    </li>


                    {{-- <li <?php
                    $current = in_array($controllerName, ['droprecruitlist', 'recruitlistreport', 'nominalrollreport', 'squadlistreport', 'recruitprofilereport', 'recruitbiodatareport', 'coursereport', 'religionwisesummaryreport', 'maritalstatusreport', 'familystatusreport', 'politicallyinvolvedlist', 'rectskillsetreport', 'jobexperiencedlist', 'zonalstate', 'academicreport', 'borderdistancereport', 'subjectstate', 'recruithealthprofilereport']) ? 'start active open' : '';
                    ?> class="nav-item {{ $current }}">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-line-chart"></i>
                            <span class="title">@lang('label.RCT_STATE')</span>
                            <span class="arrow"></span>
                        </a>
                        <ul class="sub-menu second-layer">
                            <li <?php $current = in_array($controllerName, ['statewisedetailsreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('stateWiseDetails') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[7]) ? $iconArr[7] : '' }}"></i>
                                    <span class="title">@lang('label.STATE_WISE_DETAILS')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['droprecruitlist']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('dropRecruitList') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[8]) ? $iconArr[8] : '' }}"></i>
                                    <span class="title">@lang('label.DROP_RECRUIT_LIST')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['nominalrollreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('nominalRoll') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[25]) ? $iconArr[25] : '' }}"></i>
                                    <span class="title">@lang('label.NOMINAL_ROLL')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['recruitlistreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('recruitList') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[11]) ? $iconArr[11] : '' }}"></i>
                                    <span class="title">@lang('label.RECRUIT_PASSOUT_STATE')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['squadlistreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('squadList') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[12]) ? $iconArr[12] : '' }}"></i>
                                    <span class="title">@lang('label.SQUAD_STATE')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['coursereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('courseReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[15]) ? $iconArr[15] : '' }}"></i>
                                    <span class="title">@lang('label.COURSE_REPORT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['statewisedetailsreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('stateWiseDetails') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[16]) ? $iconArr[16] : '' }}"></i>
                                    <span class="title">@lang('label.STATE_WISE_DETAILS')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['recruitbiodatareport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('recruitBioData') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[13]) ? $iconArr[13] : '' }}"></i>
                                    <span class="title">@lang('label.RECRUIT_BIO_DATA')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['recruitprofilereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('recruitProfile') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[14]) ? $iconArr[14] : '' }}"></i>
                                    <span class="title">@lang('label.RECRUIT_PROFILE')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['recruithealthprofilereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('recuitHealthProfile') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[26]) ? $iconArr[26] : '' }}"></i>
                                    <span class="title">@lang('label.HEALTH_PROFILE')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['religionwisesummaryreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('religionWiseSummaryReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[17]) ? $iconArr[17] : '' }}"></i>
                                    <span class="title">@lang('label.RELIGOIN_WISE_SUMMARY')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['maritalstatusreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('maritalStatusReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[18]) ? $iconArr[18] : '' }}"></i>
                                    <span class="title">@lang('label.MARITAL_STATUS_WISE_REPORT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['jobexperiencedlist']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('jobExperiencedList') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[19]) ? $iconArr[19] : '' }}"></i>
                                    <span class="title">@lang('label.JOB_EXPERIENCED_LIST')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['politicallyinvolvedlist']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('politicallyInvolvedList') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[20]) ? $iconArr[20] : '' }}"></i>
                                    <span class="title">@lang('label.POLITICAL_INVOLVED_LIST')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['rectskillsetreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('rectSkillSetReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[21]) ? $iconArr[21] : '' }}"></i>
                                    <span class="title">@lang('label.RECT_SKILL_SET_REPORT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['zonalstate']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('zonalState') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[22]) ? $iconArr[22] : '' }}"></i>
                                    <span class="title">@lang('label.ZONAL_STATE')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['academicreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('academicReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[23]) ? $iconArr[23] : '' }}"></i>
                                    <span class="title">@lang('label.ACADEMIC_REPORT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['borderdistancereport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('borderDistanceReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[24]) ? $iconArr[24] : '' }}"></i>
                                    <span class="title">@lang('label.BORDER_DISTANCE_REPORT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['familystatusreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('familyStatusReport') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[25]) ? $iconArr[25] : '' }}"></i>
                                    <span class="title">@lang('label.FAMILY_STATUS_REPORT')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['subjectstate']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('subjectState') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[25]) ? $iconArr[25] : '' }}"></i>
                                    <span class="title">@lang('label.SUBJECT_STATE')</span>
                                </a>
                            </li>

                            <li <?php $current = in_array($controllerName, ['markwtdistrreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('markWtDistr') }}" class="nav-link ">
                                    <i class="{{ !empty($iconArr[10]) ? $iconArr[10] : 'fa fa-pie-chart' }}"></i>
                                    <span class="title">@lang('label.MARKS_WT_DISTRIBUTION')</span>
                                </a>
                            </li>
                        </ul>
                    </li> --}}

                    {{-- <li <?php
                    $current = in_array($controllerName, ['squadanalysis', 'batteryanalysis', 'districtsummary', 'sschsccomreport', 'armssvcanalysis', 'reportanalysis', 'recruitperformance', 'querybuilderreport', 'instructorgradeanalysis', 'instructortraitreport']) ? 'start active open' : '';
                    ?>class="nav-item {{ $current }}">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-bar-chart-o"></i>
                            <span class="title">@lang('label.TREND_ANALYSIS')</span>
                            <span class="arrow"></span>
                        </a>
                        <ul class="sub-menu">
                            <li <?php $current = in_array($controllerName, ['districtsummary']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/districtSummary') }}" class="nav-link">
                                    <span class="title">@lang('label.DISTRICT_SUMMARY')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['sschsccomreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/sscHscCom') }}" class="nav-link">
                                    <span class="title">@lang('label.SSC_HSC_COMPETITIVE_ANALYSIS')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['squadanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/squadAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.SQUAD')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['batteryanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/batteryAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.BATTERY')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['armssvcanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/armsSvcAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.ARMS_SERVICES')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['reportanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/reportAnalysis') }}" class="nav-link">
                                    <span class="title">@lang('label.REPORT_ANALYSIS')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['recruitperformance']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/recruitPerformance') }}" class="nav-link">
                                    <span class="title">@lang('label.RECRUIT_PERFORMANCE')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['querybuilderreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/queryBuilder') }}" class="nav-link">
                                    <span class="title">@lang('label.QUERY_BUILDER')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['instructorgradeanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/instructor-grade-report') }}" class="nav-link">
                                    <span class="title">@lang('label.INSTRUCTOR_GRADE')</span>
                                </a>
                            </li>
                            <li <?php $current = in_array($controllerName, ['instructortraitreport']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                                <a href="{{ url('/instructor-trait-report') }}" class="nav-link">
                                    <span class="title">@lang('label.INSTRUCTOR_TRAIT')</span>
                                </a>
                            </li>
                        </ul>
                    </li> --}}

                    {{-- <li <?php $current = in_array($controllerName, ['resultanalysis']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                        <a href="{{ url('resultAnalysis') }}" class="nav-link ">
                            <i class="fa fa-area-chart"></i>
                            <span class="title">@lang('label.RESULT_ANALYSIS')</span>
                        </a>
                    </li> --}}
                </ul>
            </li>

            @can('super_admin')
                {{-- <li <?php $current = in_array($controllerName, ['document']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/document') }}" class="nav-link ">
                        <i class="fa fa-file-archive-o"></i>
                        <span class="title">@lang('label.DOCUMENT_GALLERY')</span>
                    </a>
                </li>

                <li <?php $current = in_array($controllerName, ['album']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/album') }}" class="nav-link ">
                        <i class="fa fa-photo"></i>
                        <span class="title">@lang('label.PHOTO_GALLERY')</span>
                    </a>
                </li> --}}

                <li <?php $current = in_array($controllerName, ['slider']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('slider') }}" class="nav-link ">
                        <i class="fa fa-file-image-o"></i>
                        <span class="title">@lang('label.SLIDER')</span>
                    </a>
                </li>

                <li <?php $current = in_array($controllerName, ['majorevent']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/majorEvent') }}" class="nav-link ">
                        <i class="icon-calendar"></i>
                        <span class="title">@lang('label.MAJOR_EVENT')</span>
                    </a>
                </li>
            @endcan

            {{-- @if (in_array(Auth::user()->group_id, [3, 4, 5, 6, 7, 8, 10, 11, 12, 13]))
                <li <?php $current = in_array($controllerName, ['manual']) ? 'start active open' : ''; ?> class="nav-item {{ $current }}">
                    <a href="{{ url('/userManual') }}" target="_blank" class="nav-link ">
                        <i class="icon-docs"></i>
                        <span class="title"> @lang('label.USER_MANUAL')</span>
                    </a>
                </li>
            @endif --}}
        </ul>
    </div>
</div>
