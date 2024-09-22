<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExcelExport;
use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentMarkingLock;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\MajorEvent;
use App\Models\ObservationMarkingLock;
use App\Models\ObservationWtDistr;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\RctState;
use App\Models\Recruit;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{

    public function __construct()
    {
        //$this->middleware('auth');
    }

    public function index(Request $request)
    {
        $userId = Auth::user()->id;

        $groupId = Auth::user()->group_id;

        // dd($groupId);

        $userDashboard = [];
        // $userDashboard = DashboardSetup::select('*')->where('user_id', $userId)->where('group_id', $groupId)->first();

        // dd($userDashboard);

        $dashboardLayout = [];
        if (!empty($userDashboard)) {
            $dashboardLayout = json_decode($userDashboard->layout, true);
        }

        // major event
        $currentDate = date('Y-m-d');
        $majorEvent = MajorEvent::where('status', '1')
            ->where('from_date', '<=', $currentDate)
            ->where(function ($query) use ($currentDate) {
                $query->where('to_date', '>=', $currentDate)
                    ->orWhereNull('to_date')
                    ->where('from_date', $currentDate);
            })->orderBy('from_date', 'asc')
            ->select('major_event.*')
            ->get();

        //****** active training year wise batch wise all center *******
        $activeTrainingYear = TrainingYear::where('status', '1')
            ->select('id')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.DASHBOARD');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $activeBatchId = Batch::where('training_year_id', $activeTrainingYear->id)->where('status', '1')->value('id');

        //all batch recruit planned active training year wise
        $recruitPlanned = Batch::where('training_year_id', $activeTrainingYear->id)->sum('planned_rect');

        // Total Recruit Count
        $recruitJoint = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
            ->where('batches.training_year_id', $activeTrainingYear->id)
            ->count();

        $recruitCurrent = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
            ->where('batches.training_year_id', $activeTrainingYear->id)
            ->where('recruit.batch_id', $activeBatchId)
            ->count();
        // dd($recruitCurrent);
        $droppedRecruit = 0;

        // all center & all batches on-parade & absent :: Today Date
        $today = date('Y-m-d');
        $getRctStateDetails = RctState::where('state_date', $today)
            ->where('center_id', 1)
            ->select('rct_state.*')->get();

        $RctStateinfoArr = [];
        foreach ($getRctStateDetails as $value) {
            $RctStateinfoArr[] = json_decode($value->info);
        }
        $onParadeArr = $ppgfArr = $absentArr = $otherAbsentArr = [];
        $ppgfCount = $onParadeCount = $absentcount = 0;

        // dd($RctStateinfoArr);
        foreach ($RctStateinfoArr as $val) {
            // $val = json_decode($val);
            foreach ($val as $recruitId => $item) {
                if ($item->parade_state == 1) {
                    $onParadeArr[] = $item->parade_state;
                    $onParadeCount = count($onParadeArr);
                } else if ($item->parade_state == 3) {
                    $ppgfArr[] = $item->parade_state;
                    $ppgfCount = count($ppgfArr);
                } else {
                    $otherAbsentArr[$item->parade_state][] = $recruitId;
                    $absentArr[] = $item->parade_state;
                    $absentcount = count($absentArr);
                }
            }
        }

        if (empty($recruitPlanned)) {
            $recruitJoint = 0;
            $recruitCurrent = 0;
            $onParadeCount = 0;
            $ppgfCount = 0;
            $absentcount = 0;
            $otherAbsentArr = '';
        }

        //****** active training year wise batch wise all center *******
        // On parade & Absent end

        $activeYearRecruitPlain = Batch::where('training_year_id', $activeTrainingYear->id)->get()->toArray();

        $recruitDropStatus = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
            // ->join('center', 'center.id', '=', 'recruit.center_id')
            ->where('batches.training_year_id', $activeTrainingYear->id)
            // ->where('recruit.drop_status', '1')
            // ->groupBy('center.name', 'center.id')
            // ->select('center.name', 'center.id', DB::raw('count(recruit.id) as drop_total'))
            // ->orderBy('center.id', 'asc')
            ->get();
        //active year
        $recruitJoinedCount = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
            // ->join('center', 'center.id', '=', 'recruit.center_id')
            ->where('batches.training_year_id', $activeTrainingYear->id)
            // ->groupBy('center.name', 'center.id')
            // ->select('center.name', 'center.id', DB::raw('count(recruit.id) as total'))
            // ->orderBy('center.id', 'asc')
            ->get();
        $recruitAbsent = null;
        $recruitDrop = null;
        $countRecruitJoined = null;

        $totalDropArr = [];
        // if (!$recruitJoinedCount->isEmpty()) {
        //     if (!$recruitDropStatus->isEmpty()) {
        //         foreach ($recruitJoinedCount as $joinedItem) {
        //             $totaljoinedArr[$joinedItem->id] = $joinedItem->total;
        //             foreach ($recruitDropStatus as $item) {
        //                 if ($joinedItem->id == $item->id) {
        //                     if (!empty($activeYearRecruitPlain)) {
        //                         $totalDropArr[$item->id] = (100 * $item->drop_total) / $totaljoinedArr[$item->id];
        //                         $totalDropArr[$item->id] = Helper::numberFormat($totalDropArr[$item->id]);
        //                     } else {
        //                         $totalDropArr[$item->id] = Helper::numberFormat(0);
        //                     }
        //                 }
        //             }
        //         }
        //     }
        // }

        if (empty($recruitPlanned)) {
            $totalDropArr = [];
        }

        //active year  drop status end
        // active year :: current batch ::center :: event :: joined recruit :: PL CMDR count
        $countCurrentBatch = Batch::where('training_year_id', $activeTrainingYear->id)->where('status', '1')->count();

        // dd($countCurrentBatch);

        // $countCenter = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'batches.id')
        //                 ->groupBy('center_to_batch.center_id')
        //                 ->select('center_to_batch.center_id')
        //                 ->where('batches.training_year_id', $activeTrainingYear->id)->get();

        $countTotalEvent = Batch::join('event_wt_distr', 'event_wt_distr.batch_id', '=', 'batches.id')
            ->groupBy('event_wt_distr.event_id')
            ->select('event_wt_distr.event_id')
            ->where('batches.training_year_id', $activeTrainingYear->id)->get();

        /*Start:: Term Progress  */

        $termArr = TermToBatch::join('batches', 'term_to_batch.batch_id', 'batches.id')
            ->join('term', 'term_to_batch.term_id', 'term.id')
            ->where('batches.training_year_id', $activeTrainingYear->id)
            ->where('term_to_batch.batch_id', $activeBatchId)
            ->orderBy('term.order', 'asc')
            ->pluck('term.name', 'term_to_batch.term_id')->toArray();

        // Initialize the array
        $finalMarkingLockArr = $eventWithParticularWtDistrArr = $eventWithParticularLockArr = $finalPercentCountingArr = [];

        if (!empty($termArr)) {
            foreach ($termArr as $termId => $termName) {

                // Start:: Create arrays for already inserted in term relation and wt distr table

                $eventWtDistrArr = EventWtDistr::join('batches', 'event_wt_distr.batch_id', 'batches.id')
                    ->join('term_to_event', 'event_wt_distr.event_id', 'term_to_event.event_id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('term_to_event.batch_id', $activeBatchId)
                    ->where('event_wt_distr.batch_id', $activeBatchId)
                    ->where('event_wt_distr.particular', '0')
                    ->select('term_to_event.term_id', 'event_wt_distr.event_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->mapWithKeys(function ($items, $termId) {
                        return [
                            $termId => $items->pluck('event_id')->mapWithKeys(function ($eventId) {
                                return [$eventId => $eventId]; // Map each event_id to itself
                            })->toArray(),
                        ];
                    })
                    ->toArray();

                $particularWtDistrArrEventWise = ParticularWtDistr::join('batches', 'particular_wt_distr.batch_id', 'batches.id')
                    ->join('term_to_particular', 'particular_wt_distr.particular_id', 'term_to_particular.particular_id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('term_to_particular.batch_id', $activeBatchId)
                    ->where('particular_wt_distr.batch_id', $activeBatchId)
                    ->select('term_to_particular.term_id', 'particular_wt_distr.event_id', 'particular_wt_distr.particular_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->map(function ($terms) {
                        return $terms->groupBy('event_id') // Group by event_id within each term_id
                            ->map(function ($events) {
                                return $events->mapWithKeys(function ($item) {
                                    return [$item['particular_id'] => $item['particular_id']]; // Map particular_id to itself
                                })->toArray();
                            })->toArray();
                    })->toArray();

                // End:: Create arrays for already inserted in term relation and wt distr table

                // Start:: Create arrays for already inserted in marking lock table
                $eventLockArr = EventMarkingLock::join('batches', 'event_marking_lock.batch_id', 'batches.id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('event_marking_lock.batch_id', $activeBatchId)
                    ->select('event_marking_lock.term_id', 'event_marking_lock.event_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->mapWithKeys(function ($items, $termId) {
                        return [
                            $termId => $items->pluck('event_id')->mapWithKeys(function ($eventId) {
                                return [$eventId => $eventId]; // Map each event_id to itself
                            })->toArray(),
                        ];
                    })
                    ->toArray();

                $particularLockArrEventWise = ParticularMarkingLock::join('batches', 'particular_marking_lock.batch_id', 'batches.id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('particular_marking_lock.batch_id', $activeBatchId)
                    ->select('particular_marking_lock.term_id', 'particular_marking_lock.event_id', 'particular_marking_lock.particular_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->map(function ($terms) {
                        return $terms->groupBy('event_id') // Group by event_id within each term_id
                            ->map(function ($events) {
                                return $events->mapWithKeys(function ($item) {
                                    return [$item['particular_id'] => $item['particular_id']]; // Map particular_id to itself
                                })->toArray();
                            })->toArray();
                    })->toArray();

                // End:: Create arrays for already inserted in marking lock table

                // // Merging the arrays
                $eventWithParticularWtDistrArr[$termId] = (isset($eventWtDistrArr[$termId]) ? $eventWtDistrArr[$termId] : []) + (isset($particularWtDistrArrEventWise[$termId]) ? $particularWtDistrArrEventWise[$termId] : []);
                $eventWithParticularLockArr[$termId] = (isset($particularLockArrEventWise[$termId]) ? $particularLockArrEventWise[$termId] : []) + (isset($eventLockArr[$termId]) ? $eventLockArr[$termId] : []);
            }
        }
        // dd($eventWtDistrArr, $particularWtDistrArrEventWise, $eventWithParticularWtDistrArr);
        // dd($eventLockArr, $particularLockArrEventWise, $eventWithParticularLockArr);

        // Loop through eventWithParticularWtDistrArr
        if (isset($eventWithParticularWtDistrArr)) {
            foreach ($eventWithParticularWtDistrArr as $termId => $subArray) {
                // Initialize term array
                $finalPercentCountingArr[$termId] = [];

                // Check if termId exists in eventWithParticularLockArr
                if (isset($eventWithParticularLockArr[$termId])) {
                    foreach ($subArray as $eventId => $values1) {
                        if (isset($eventWithParticularLockArr[$termId][$eventId])) {
                            // Check if eventId exists in eventWithParticularLockArr and is an array
                            if (is_array($values1) && is_array($eventWithParticularLockArr[$termId][$eventId])) {
                                // Check if all values in eventWithParticularWtDistrArr are present in eventWithParticularLockArr
                                $values1 = array_values($values1);
                                $values2 = array_values($eventWithParticularLockArr[$termId][$eventId]);
                                $isSubset = !array_diff($values1, $values2);

                                // If subset matches, add to finalPercentCountingArr with value 1
                                if ($isSubset) {
                                    $finalPercentCountingArr[$termId][$eventId] = 1;
                                } else {
                                    // If subset does not match, add 0
                                    $finalPercentCountingArr[$termId][$eventId] = 0;
                                }
                            } else {
                                // If values1 is not an array, just check for equality
                                if ($values1 == $eventWithParticularLockArr[$termId][$eventId]) {
                                    $finalPercentCountingArr[$termId][$eventId] = 1;
                                } else {
                                    $finalPercentCountingArr[$termId][$eventId] = 0;
                                }
                            }
                        } else {
                            // If eventId does not exist in eventWithParticularLockArr, add 0
                            $finalPercentCountingArr[$termId][$eventId] = 0;
                        }
                    }
                } else {
                    // If termId does not exist in eventWithParticularLockArr, add 0 for all eventIds
                    if (!empty($subArray)) {
                        foreach ($subArray as $eventId => $values1) {
                            $finalPercentCountingArr[$termId][$eventId] = 0;
                        }
                    }
                }
            }
        }
        // Initialize arrays for totals and counts
        $termWiseTotals = $termWiseCounts = $termWisePercent = [];

        if (isset($finalPercentCountingArr)) {
            foreach ($finalPercentCountingArr as $termId => $events) {
                $totalValue = 0;
                $totalCount = 0;
                $termWisePercent[$termId] = 0;

                if (!empty($events)) {
                    foreach ($events as $eventId => $value) {
                        $totalValue += $value;
                        $totalCount++;
                    }
                }

                // Store results
                $termWiseTotals[$termId] = $totalValue; //stored in lock table
                $termWiseCounts[$termId] = $totalCount; //stored in mks wt distr table

                if (isset($termWiseTotals[$termId]) && isset($termWiseCounts[$termId]) && !empty($termWiseCounts[$termId])) {
                    $termWisePercent[$termId] = ($termWiseTotals[$termId] * 100) / $termWiseCounts[$termId];
                }
            }
        }

        // dd($finalPercentCountingArr, $termWiseTotals, $termWiseCounts, $termWisePercent);

        /*End:: Term Progress  */

        /*START:: Training Year Progress  */

        $termWt = trans('label.TERM_WT_FOR_PROGRESS') ?? 80;
        $characterAssessmentWt = trans('label.CHARAC_WT_FOR_PROGRESS') ?? 10;
        $obsnWt = trans('label.OBSN_WT_FOR_PROGRESS') ?? 10;

        // Count with weight distribution table
        $termCount = is_array($termArr) ? count($termArr) : 0;

        // Get the count of Character Assessments linked to weight distribution for the active batch
        $characterAssessmentCount = CharacterAssessment::join('character_assmt_wt_distr', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
            ->where('character_assmt_wt_distr.batch_id', $activeBatchId)
            ->count();

        // Count of Observations for specific observer IDs
        $obsnCount = ObservationWtDistr::where('batch_id', $activeBatchId)
            ->whereIn('observer_id', [1, 2, 3])
            ->count();

        // Count of Character Assessment Marking Locks for the active batch
        $characterAssessmentLockCount = CharacterAssessmentMarkingLock::where('batch_id', $activeBatchId)->count();

        // Count of Observation Marking Locks for the active batch
        $obsnLockCount = ObservationMarkingLock::where('batch_id', $activeBatchId)->count();

        $termProgress = $characterAssessProgress = $obsnProgress = $trainingYearProgress = 0;

        if (!empty($termWisePercent)) {
            $termCountBefore = count($termWisePercent);
            $termWtBefore = $termCountBefore * 100; //when term progress calculate, we count every term wt 100
            $termProgressBefore = array_sum($termWisePercent);
            $termProgress = ($termProgressBefore * $termWt) / $termWtBefore;
        }

        if (!empty($characterAssessmentCount)) {
            $characterAssessProgress = ($characterAssessmentLockCount * $characterAssessmentWt) / $characterAssessmentCount;
        }

        if (!empty($obsnLockCount)) {
            $obsnProgress = ($obsnLockCount * $obsnWt) / $obsnCount;
        }

        $trainingYearProgress = $termProgress + $characterAssessProgress + $obsnProgress;

        // dd($termProgressBefore, $termCountBefore, $termCount, $termProgress);
        // dd($termProgress, $characterAssessProgress, $obsnProgress, $trainingYearProgress);

        /*End:: Training Year Progress  */

        /*Start:: Dashboard circle counter data  */
        $totalGradedEvent = $plannedBatchRecruit = 0;
        //planned recruit for next batch
        $plannedBatchRecruit = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
            ->where('batches.status', '0')
            ->count();

        // All stored events id in lock table
        $allEventsArr = [];
        if (!empty($eventWithParticularLockArr)) {
            foreach ($eventWithParticularLockArr as $subArray) {
                if (is_array($subArray)) {
                    // Merge keys from the current sub-array into the $keys array
                    $allEventsArr = array_merge($allEventsArr, array_keys($subArray));
                }
            }
        }

        //already locked events count
        $totalGradedEvent = !empty($allEventsArr) ? count(array_unique($allEventsArr)) : 0;

        /*End:: Dashboard circle counter data  */

        // if (in_array(Auth::user()->group_id, [2])) {
        // superAdmin=3;
        $batchList = Batch::where('training_year_id', $activeTrainingYear->id)
            ->where('status', '1')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        return view('admin.dashboard')->with(compact(
            // dd($recruitCurrent),
            'majorEvent',
            'recruitJoint',
            'recruitAbsent',
            'recruitDrop',
            'recruitDropStatus',
            'totalDropArr',
            'countCurrentBatch',
            'countRecruitJoined',
            'countTotalEvent',
            'batchList',
            'activeYearRecruitPlain',
            'onParadeCount',
            'ppgfCount',
            'absentcount',
            'otherAbsentArr',
            'userDashboard',
            'dashboardLayout',
            'termWisePercent',
            'termArr',
            'trainingYearProgress',
            'droppedRecruit',
            'recruitCurrent',
            'recruitPlanned',
            'plannedBatchRecruit',
            'totalGradedEvent',
        ));
        // }

        // if (in_array(Auth::user()->group_id, [1, 3, 4, 5, 6, 7, 8])) {

        //     $batchList = null;
        //     $lastFiveYearArr = null;
        //     $lastYearDropStatus = null;
        //     $targetArr = null;
        //     $batchArr = null;
        //     $colorArr = null;

        //     $today = date('Y-m-d');
        //     $RctStateDetails = RctState::where('state_date', $today)
        //         // ->where('created_by', Auth::user()->id)
        //         ->select('rct_state.*')->get();

        //     $otherAbsentArr = $RctStateinfoArr = [];
        //     if (!$RctStateDetails->isEmpty()) {
        //         foreach ($getRctStateDetails as $value) {
        //             $RctStateinfoArr[] = json_decode($value->info);
        //         }
        //         //                $absentinfo = json_decode($RctStateDetails->info);
        //         foreach ($RctStateinfoArr as $dataArr) {
        //             // $dataArr = json_decode($dataArr);
        //             foreach ($dataArr as $recruitId => $item) {
        //                 if ($item->parade_state != 1 && $item->parade_state != 3) {
        //                     $otherAbsentArr[$item->parade_state][] = $recruitId;
        //                 }
        //             }
        //         }
        //     }
        //     if (empty($recruitPlanned)) {
        //         $otherAbsentArr = '';
        //     }

        //     return view('admin.others.dashboard')->with(compact(
        //         'majorEvent',
        //         'batchList',
        //         'recruitPlanned',
        //         'recruitJoint',
        //         'countCurrentBatch',
        //         'countTotalEvent',
        //         'onParadeCount',
        //         'ppgfCount',
        //         'absentcount',
        //         'otherAbsentArr',
        //         'recruitCurrent',
        //         'lastFiveYearArr',
        //         'lastYearDropStatus',
        //         'targetArr',
        //         'batchArr',
        //         'colorArr',
        //         'userDashboard',
        //         'dashboardLayout',
        //         'termWisePercent',
        //         'termArr',
        //         'trainingYearProgress',
        //         'droppedRecruit',
        //         'recruitPlanned',
        //         'plannedBatchRecruit',
        //         'totalGradedEvent',
        //     ));
        // }
    }

    public function getRecruitData(Request $request)
    {
        // Admin Control
        //all batch recruit data center wise :: active training year wise

        $recruitPlanned = Batch::when($request->batch_id, function ($query, $batchId) {
            return $query->where('batches.id', $batchId);
        })->sum('planned_rect');

        $rectJoint = Recruit::when($request->batch_id, function ($query, $batchId) {
            return $query->where('batch_id', $batchId);
        })->count();

        $rectCurrent = Recruit::when($request->batch_id, function ($query, $batchId) {
            return $query->where('batch_id', $batchId);
        })->count();

        // all center & all batches on-parade & absent :: Today Date
        $today = date('Y-m-d');
        $getRctStateDetails = RctState::where('state_date', $today);
        if (!empty($request->batch_id)) {
            $getRctStateDetails = $getRctStateDetails->where('batch_id', $request->batch_id);
        }
        $getRctStateDetails = $getRctStateDetails->select('rct_state.*')->get();

        $RctStateinfoArr = [];
        foreach ($getRctStateDetails as $value) {
            $RctStateinfoArr[] = json_decode($value->info);
        }
        $onParadeArr = $absentArr = [];
        $rectOnParadeCount = $rectAbsentcount = 0;
        // foreach ($RctStateinfoArr as $val) {
        //     foreach ($val as $recruitId => $item) {
        //         if ($item == 1) {
        //             $onParadeArr[] = $item;
        //             $rectOnParadeCount = count($onParadeArr);
        //         } else {
        //             $absentArr[] = $item;
        //             $rectAbsentcount = count($absentArr);
        //         }
        //     }
        // }

        foreach ($RctStateinfoArr as $val) {
            foreach ($val as $recruitId => $paradeState) {

                foreach ($paradeState as $state => $item) {

                    if ($item == 1) {
                        $onParadeArr[] = $item;
                        $rectOnParadeCount = count($onParadeArr);
                    } else {
                        // $otherAbsentArr[$item] = $recruitId;
                        $absentArr[] = $item;
                        $rectAbsentcount = count($absentArr);
                    }
                }
            }
        }

        if (empty($rectPlanned)) {
            $rectJoint = 0;
            $rectCurrent = 0;
            $rectOnParadeCount = 0;
            $rectAbsentcount = 0;
        }

        //****** active training year wise batch wise all center *******
        // On parade & Absent end

        $view = view('admin.admin.getRecruitData', compact(
            'recruitPlanned',
            'rectJoint',
            'rectCurrent',
            'rectOnParadeCount',
            'rectAbsentcount'
        ))->render();
        return response()->json(['html' => $view]);
    }

    //active training year
    public function getBatchActiveYear(Request $request)
    {

        $activeTrainingYear = TrainingYear::where('status', '1')
            ->select('id')->first();

        $centerArr = [];

        // $centerArr = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'batches.id')
        //         ->join('center', 'center.id', '=', 'center_to_batch.center_id')
        //         ->where('center_to_batch.batch_id', $request->batch_id)
        //         ->where('batches.training_year_id', $activeTrainingYear->id)
        //         ->select('center.id as center_id', 'center.name as center_name', 'center_to_batch.planned_rect')
        //         ->orderBy('center.id', 'asc')
        //         ->get();

        // $joinedArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
        //                 // ->join('center', 'center.id', '=', 'recruit.center_id')
        //                 ->where('batches.training_year_id', $activeTrainingYear->id)
        //                 ->where('recruit.batch_id', $request->batch_id)
        //                 // ->groupBy('center.id')
        //                 ->select('center.id', DB::raw('count(recruit.id) as total'))
        //                 ->orderBy('center.id', 'asc')
        //                 ->pluck('total', 'id')->toArray();

        // $currentArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
        //                 ->join('center', 'center.id', '=', 'recruit.center_id')
        //                 ->where('batches.training_year_id', $activeTrainingYear->id)
        //                 ->where('recruit.batch_id', $request->batch_id)
        //                 ->where('recruit.drop_status', '0')
        //                 ->groupBy('center.id')
        //                 ->select('center.id', DB::raw('count(recruit.id) as total'))
        //                 ->orderBy('center.id', 'asc')
        //                 ->pluck('total', 'id')->toArray();

        $targetArr = [];
        // if (!$centerArr->isEmpty()) {
        //     foreach ($centerArr as $item) {
        //         $targetArr[$item->center_id]['name'] = $item->center_name;
        //         if (empty($item->planned_rect)) {
        //             $targetArr[$item->center_id]['planned'] = 0;
        //             $targetArr[$item->center_id]['joined'] = 0;
        //             $targetArr[$item->center_id]['current'] = 0;
        //         } else {
        //             $targetArr[$item->center_id]['planned'] = $item->planned_rect;
        //             $targetArr[$item->center_id]['joined'] = !empty($joinedArr[$item->center_id]) ? $joinedArr[$item->center_id] : 0;
        //             $targetArr[$item->center_id]['current'] = !empty($currentArr[$item->center_id]) ? $currentArr[$item->center_id] : 0;
        //         }
        //     }
        // }

        $view = view('admin.getBatchData', compact('centerArr', 'targetArr'))->render();
        return response()->json(['html' => $view]);
    }
    public function getAttendanceSummary(Request $request)
    {
        $rctStateInfo = $recruitIdArr = $recruitArr = [];

        $currentDate = date('Y-m-d');
        $categoryName = $request->categories_name;

        $absentCategoriesArr = Helper::paradeStates('absent');
        $absentCategoriesIdArr = array_flip($absentCategoriesArr);
        $categoryId = $absentCategoriesIdArr[$categoryName];

        $rctStateData = RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

        $rectStateInfoArray = [];
        $recruitIdArr = [];

        if (!empty($rctStateData)) {
            foreach ($rctStateData as $data) {
                $rectStateInfoArray[] = json_decode($data->info, true);
            }
        }
        foreach ($rectStateInfoArray as $rctStateArr) {
            foreach ($rctStateArr as $recruitId => $info) {
                if ($info['parade_state'] == $categoryId) {
                    $recruitIdArr[] = $recruitId;
                }
            }
        }

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            // ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )
            ->get();
        $view = view('admin.others.showAttendanceSummary', compact('request', 'recruitArr', 'categoryId'))->render();
        return response()->json(['html' => $view]);
    }

    public function getRecruitSummary(Request $request)
    {
        $rctStateInfo = $recruitIdArr = $recruitArr = [];
        $categoryId = '';

        $categoryName = $request->category;
        $currentDate = date('Y-m-d');
        if ($categoryName != 'Absent') {
            $presentCategoriesArr = Helper::paradeStates('present');
            $presentCategoriesIdArr = array_flip($presentCategoriesArr);
            $categoryId = $presentCategoriesIdArr[$categoryName];
        }

        $rctStateData = RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

        $rectStateInfoArray = [];
        $recruitIdArr = [];

        if (!empty($rctStateData)) {
            foreach ($rctStateData as $data) {
                $rectStateInfoArray[] = json_decode($data->info, true);
            }
        }

        if (!empty($rectStateInfoArray)) {

            foreach ($rectStateInfoArray as $rctStateArr) {

                foreach ($rctStateArr as $recruitId => $info) {

                    if (empty($categoryId)) {
                        if ($info['parade_state'] != "1" && $info['parade_state'] != "3") {
                            $recruitIdArr[] = $recruitId;
                        }
                    } else if ($info['parade_state'] == $categoryId) {
                        $recruitIdArr[] = $recruitId;
                    }
                }
            }
        }
        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            // ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )
            ->get();

        $view = view('admin.others.showRecruitSummary', compact('request', 'recruitArr', 'categoryId'))->render();
        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request)
    {
        $currentDate = date('Y-m-d');
        $rctStateData = RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

        $rectStateInfoArray = [];
        $recruitIdArr = [];

        if (!empty($rctStateData)) {
            foreach ($rctStateData as $data) {
                $rectStateInfoArray[] = json_decode($data->info, true);
            }
        }
        foreach ($rectStateInfoArray as $rctStateArr) {
            foreach ($rctStateArr as $recruitId => $info) {
                if ($info['parade_state'] == $request->category_id) {
                    $recruitIdArr[] = $recruitId;
                }
            }
        }

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            // ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )->get();

        if ($request->view == 'print') {
            return view('admin.others.print.rectPrint')->with(compact(
                'request',
                'recruitArr'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.religionWiseSummaryReport.print.rectPrint', compact(
            //     'request',
            //     'recruitArr',
            //     'recruitTradeArr',
            //     'tradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'religionList',
            //     'centerList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');
            // //                         return $pdf->stream();

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('admin.others.print.rectPrint', compact(
                'request',
                'recruitArr'
            ))->render();

            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'admin.others.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        }
    }

    public function recruitSummaryPrint(Request $request)
    {
        $recruitIdArr = [];
        $currentDate = date('Y-m-d');

        $categoryId = $request->category_id;
        $rctStateData = RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

        $rectStateInfoArray = [];
        $recruitIdArr = [];

        if (!empty($rctStateData)) {
            foreach ($rctStateData as $data) {
                $rectStateInfoArray[] = json_decode($data->info, true);
            }
        }

        if (!empty($rectStateInfoArray)) {

            foreach ($rectStateInfoArray as $rctStateArr) {

                foreach ($rctStateArr as $recruitId => $info) {

                    if (empty($categoryId)) {
                        if ($info['parade_state'] != "1" && $info['parade_state'] != "3") {
                            $recruitIdArr[] = $recruitId;
                        }
                    } else if ($info['parade_state'] == $categoryId) {
                        $recruitIdArr[] = $recruitId;
                    }
                }
            }
        }

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            // ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )->get();

        if ($request->view == 'print') {
            return view('admin.others.print.rectPrint')->with(compact(
                'request',
                'recruitArr'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.religionWiseSummaryReport.print.rectPrint', compact(
            //     'request',
            //     'recruitArr',
            //     'recruitTradeArr',
            //     'tradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'religionList',
            //     'centerList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');
            // //                         return $pdf->stream();

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('admin.others.print.rectPrint', compact(
                'request',
                'recruitArr'
            ))->render();

            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'admin.others.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        }
    }





    public function  getProgressDetails(Request $request)
    {
        $termIdReq = $request->term_id;
        $activeTrainingYear = TrainingYear::where('status', '1')
            ->select('id', 'name')->first();
        $activeBatch = Batch::where('training_year_id', $activeTrainingYear->id)->where('status', '1')->select('id', 'name')->first();

        $term = Term::where('id', $termIdReq)->value('name');

        $activeBatchId = $activeBatch->id ?? null;
        $termArr = TermToBatch::join('batches', 'term_to_batch.batch_id', 'batches.id')
            ->join('term', 'term_to_batch.term_id', 'term.id')
            ->where('batches.training_year_id', $activeTrainingYear->id)
            ->where('term_to_batch.batch_id', $activeBatchId)
            ->orderBy('term.order', 'asc')
            ->pluck('term.name', 'term_to_batch.term_id')->toArray();

        $eventArr = Event::where('status', '1')->pluck('name', 'id')->toArray();

        // Initialize the array
        $eventWithParticularWtDistrArr = $eventWithParticularLockArr = [];

        if (!empty($termArr)) {
            foreach ($termArr as $termId => $termName) {

                // Start:: Create arrays for already inserted in term relation and wt distr table

                $eventWtDistrArr = EventWtDistr::join('batches', 'event_wt_distr.batch_id', 'batches.id')
                    ->join('event', 'event_wt_distr.event_id', 'event.id')
                    ->join('term_to_event', 'event_wt_distr.event_id', 'term_to_event.event_id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('term_to_event.batch_id', $activeBatchId)
                    ->where('event_wt_distr.batch_id', $activeBatchId)
                    ->where('event_wt_distr.particular', '0')
                    ->orderBy('event.order', 'asc')
                    ->select('term_to_event.term_id', 'event_wt_distr.event_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->mapWithKeys(function ($items, $termId) {
                        return [
                            $termId => $items->pluck('event_id')->mapWithKeys(function ($eventId) {
                                return [$eventId => $eventId]; // Map each event_id to itself
                            })->toArray(),
                        ];
                    })
                    ->toArray();

                $particularWtDistrArrEventWise = ParticularWtDistr::join('batches', 'particular_wt_distr.batch_id', 'batches.id')
                    ->join('term_to_particular', 'particular_wt_distr.particular_id', 'term_to_particular.particular_id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('term_to_particular.batch_id', $activeBatchId)
                    ->where('particular_wt_distr.batch_id', $activeBatchId)
                    ->select('term_to_particular.term_id', 'particular_wt_distr.event_id', 'particular_wt_distr.particular_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->map(function ($terms) {
                        return $terms->groupBy('event_id') // Group by event_id within each term_id
                            ->map(function ($events) {
                                return $events->mapWithKeys(function ($item) {
                                    return [$item['particular_id'] => $item['particular_id']]; // Map particular_id to itself
                                })->toArray();
                            })->toArray();
                    })->toArray();

                // End:: Create arrays for already inserted in term relation and wt distr table

                // Start:: Create arrays for already inserted in marking lock table
                $eventLockArr = EventMarkingLock::join('batches', 'event_marking_lock.batch_id', 'batches.id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('event_marking_lock.batch_id', $activeBatchId)
                    ->select('event_marking_lock.term_id', 'event_marking_lock.event_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->mapWithKeys(function ($items, $termId) {
                        return [
                            $termId => $items->pluck('event_id')->mapWithKeys(function ($eventId) {
                                return [$eventId => $eventId]; // Map each event_id to itself
                            })->toArray(),
                        ];
                    })
                    ->toArray();

                $particularLockArrEventWise = ParticularMarkingLock::join('batches', 'particular_marking_lock.batch_id', 'batches.id')
                    ->where('batches.training_year_id', $activeTrainingYear->id)
                    ->where('particular_marking_lock.batch_id', $activeBatchId)
                    ->select('particular_marking_lock.term_id', 'particular_marking_lock.event_id', 'particular_marking_lock.particular_id')
                    ->get()
                    ->groupBy('term_id') // Group by term_id
                    ->map(function ($terms) {
                        return $terms->groupBy('event_id') // Group by event_id within each term_id
                            ->map(function ($events) {
                                return $events->mapWithKeys(function ($item) {
                                    return [$item['particular_id'] => $item['particular_id']]; // Map particular_id to itself
                                })->toArray();
                            })->toArray();
                    })->toArray();

                // End:: Create arrays for already inserted in marking lock table

                // // Merging the arrays
                $eventWithParticularWtDistrArr[$termId] = (isset($eventWtDistrArr[$termId]) ? $eventWtDistrArr[$termId] : []) + (isset($particularWtDistrArrEventWise[$termId]) ? $particularWtDistrArrEventWise[$termId] : []);
                $eventWithParticularLockArr[$termId] = (isset($particularLockArrEventWise[$termId]) ? $particularLockArrEventWise[$termId] : []) + (isset($eventLockArr[$termId]) ? $eventLockArr[$termId] : []);
            }
        }


        // Get the count of Character Assessments linked to weight distribution for the active batch
        $characterAssessmentCount = CharacterAssessment::join('character_assmt_wt_distr', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
            ->where('character_assmt_wt_distr.batch_id', $activeBatchId)
            ->count();

        // Count of Observations for specific observer IDs
        $obsnCount = ObservationWtDistr::where('batch_id', $activeBatchId)
            ->whereIn('observer_id', [1, 2, 3])
            ->count();

        // Count of Character Assessment Marking Locks for the active batch
        $characterAssessmentLockCount = CharacterAssessmentMarkingLock::where('batch_id', $activeBatchId)->count();

        // Count of Observation Marking Locks for the active batch
        $obsnLockCount = ObservationMarkingLock::where('batch_id', $activeBatchId)->count();
        // dd($eventWithParticularWtDistrArr, $eventWithParticularLockArr);
        $html = view('admin.getProgressDetails', compact('activeTrainingYear', 'activeBatch', 'termArr', 'termIdReq'
        , 'term', 'eventArr', 'eventWithParticularWtDistrArr', 'eventWithParticularLockArr'
        , 'characterAssessmentCount', 'obsnCount', 'characterAssessmentLockCount', 'obsnLockCount'))->render();
        return response()->json(['html' => $html]);
    }
}
