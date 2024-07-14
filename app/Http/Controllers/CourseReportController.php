<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyMks;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\ModuleWtDistr;
use App\Models\MutualAssessment;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\EduLevel;
use App\Models\CourseReport;
use App\Models\RecruitToTrade;
use App\Models\ObservationMarking;
use App\Models\Marking;
use App\Models\EventWtDistr;
use App\Models\SpecialSkill;
use App\Models\AcademicLevel;
use App\Models\CompanyToPlatoon;
use App\Models\InstructorParameterConfiguration;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToUnit;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CourseReportController extends Controller
{

    public function index(Request $request)
    {

        $centerList  = $trainingYearList = $termList = $recruitList = $recruitInfoArr =
            $batchDuration =  $trainingYearArr = [];

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report


        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)
            ->where('company_to_platoon.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;

        //        FILTER END

        $religionList = array(
            '0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS')
        );

        $targetArr = [];
        if ($request->generate == 'true') {
            $trainingYearArr = TrainingYear::orderBy('id', 'desc')->pluck('name', 'id')->toArray();
            //recruit info without drop recruit
            $batchId = RecruitBatch::where('training_year_id', $request->training_year_id)->pluck('id')->toArray();

            //company wise recruit
            $companyWisePlatoon = CompanyToPlatoon::where('company_to_platoon.batch_id', $request->batch_id)
                ->where('company_to_platoon.company_id', $request->company_id)
                ->where('company_to_platoon.center_id', 1)
                ->pluck('company_to_platoon.platoon_id')->toArray();


            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                         ->where('center_id', 1)->where('status', '1')->first();



            $recruitToPlatoonArr = [];
            if (!empty($activeTerm)) {
                $recruitToPlatoonArr = RecruitToPlatoon::where('batch_id', $request->batch_id)
                    ->where('term_id', $activeTerm->term_id)
                    ->whereIn('platoon_id', $companyWisePlatoon)->where('center_id', 1)->pluck('recruit_id')->toArray();
            }


            // endOF Company Wise Recruit Show

            $recruitNo = '';
            if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
            }
            $chestNo = '';
            if (!empty($request->chest_no)) {
                $chestNo = explode(',', $request->chest_no);
            }

            $recruitInfoArr = Recruit::leftJoin('course_report', 'course_report.recruit_id', '=', 'recruit.id')
                ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
                ->leftJoin('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                ->join('center', 'center.id', '=', 'recruit.center_id')
                ->join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit.drop_status', '0')
                ->where('recruit.center_id', 1);

            if (!empty($request->company_id)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.id', $recruitToPlatoonArr);
            }

            if (!empty($recruitNo)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.recruit_no', $recruitNo);
            }
            if (!empty($chestNo)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.army_no', $chestNo);
            }
            if (!empty($request->recruit_id)) {
                $recruitInfoArr = $recruitInfoArr->where('recruit.id', $request->recruit_id);
            }
            if (!empty($request->training_year_id) && empty($request->batch_id)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.batch_id', $batchId);
            }
            if (!empty($request->batch_id)) {
                $recruitInfoArr = $recruitInfoArr->where('recruit.batch_id', $request->batch_id);
            }

            $recruitInfoArr = $recruitInfoArr->select(
                'recruit.id as recruit_id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'recruit.nick_name',
                'course_report.status as course_report_status',
                'trade.name as tradeName',
                'recruit.recruit_trade',
                'recruit_batch.name as batch_name',
                'center.name as center_name',
                'arms_service.code as arms_name',
                'recruit_batch.training_year_id'
            )

                ->orderBy('recruit.id', 'asc')->get();

        } //if debug true

        return view('report.courseReport.index')->with(compact(
            'request',
            'trainingYearList',
            'batchList',
            'centerList',
            'termList',
            'recruitList',
            'recruitInfoArr',
            'batchDuration',
            'trainingYearArr',
            'companyList'
        ));
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.courseReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }


    public function getCompany(Request $request)
    {
        $company = '';
        //get center list

        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)
            ->where('company_to_platoon.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;

        if (!empty($companyList)) {
            $company = view('report.recruitList.showCompany', compact('companyList'))->render();
        }
        return response()->json(['company' => $company]);
    }

    public function filter(Request $request)
    {

        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        return redirect('courseReport?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
            . '&recruit_no=' . $recruitNo . '&chest_no=' . $chestNo . '&name_search=' . $request->name_search . '&recruit_id=' . $request->recruit_id
            . '&company_id=' . $request->company_id);
    }

    public function reportGenerate($id)
    {
        $batchList = RecruitBatch::where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        $valueList = ['1' => 'Good', '2' => 'Satisfactory', '3' => 'Need Development'];
        $valueList2 = ['1' => 'Winner', '2' => 'Vanquished'];
        $characterValueArr = ['1' => '1= Need Development', '2' => '2= Average', '3' => '3= Good', '4' => '4= Very Good', '5' => '5= Excellent'];
        $upperCaseAlpArr = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];
        $recruitInfo = Recruit::find($id);
        $recruitTradeInfo = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
            ->select('trade.name')->first();

        // dd($recruitInfo->id);


        $recruitUnitInfo = RecruitToUnit::join('unit', 'unit.id', '=', 'recruit_to_unit.unit_id')
            ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
            ->select('unit.name')->first();

        $batchDuration = RecruitBatch::where('id', $recruitInfo->batch_id)->first();


        $recruitDataArr = $this->getEventMarkingWt($id);
        //echo '<pre>' ;print_r($recruitDataArr);exit;

        $educationLevelArr = EduLevel::join('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id')
            ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
            ->where('rec_edu_level.recruit_id', $recruitInfo->id)
            ->select(
                'rec_academic_level.name as academic_name',
                'rec_grade.name as grade',
                'rec_edu_level.division',
                'rec_edu_level.year_achivement',
                'rec_edu_level.result',
                'rec_edu_level.remarks'
            )
            ->get();

        $academicLevelArr = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();


        return view('report.courseReport.reportGenerate')->with(compact(
            'batchList',
            'recruitInfo',
            'batchDuration',
            'valueList',
            'valueList2',
            'educationLevelArr',
            'characterValueArr',
            'recruitTradeInfo',
            'recruitUnitInfo',
            'recruitDataArr',
            'academicLevelArr',
            'upperCaseAlpArr'
        ));
    }

    public function reportGenerateSave(Request $request)
    {
        $dataArr = $request->all();

        // dd($dataArr);

        $specialistArr = [];
        if (!empty($request->specialist)) {
            foreach ($request->specialist as $key => $item) {
                if (!empty($item)) {
                    $specialistArr[$key] = $item;
                }
            }
        }

        // report obj
        $data = [];
        $data['pt'] = $request->pt;
        $data['drill'] = $request->drill;
        $data['firing'] = $request->firing;
        $data['assault'] = $request->assault;
        $data['final_result'] = $request->final_result;
        $data['gmt'] = $request->gmt;
        $data['bmr'] = $request->bmr;
        $data['character'] = $request->character;
        $data['specialist'] = $specialistArr;
        $data['other_Info'] = $request->other_Info;
        $data = json_encode($data);

        $recruitId = $request->recruit_id;
        $recruitInfo = Recruit::find($recruitId);

        CourseReport::where('recruit_id', $request->recruit_id)->delete();

        $courseReport = new CourseReport;
        $courseReport->batch_id = $recruitInfo->batch_id;
        $courseReport->center_id = $recruitInfo->center_id;
        $courseReport->recruit_id = $request->recruit_id;
        $courseReport->status = $request->status;
        $courseReport->report_obj = $data;
        $courseReport->created_at = date('Y-m-d H:i:s');
        $courseReport->created_by = Auth::user()->id;

        if ($courseReport->save()) {
            Session::flash('success', trans('label.COURSE_REPORT_GENERATED_SUCCESSFULLY'));
        } else {
            Session::flash('success', trans('label.COURSE_REPORT_CAN_NOT_BE_GENERATED'));
        }
    }

    public function reportEdit($id)
    {
        $batchList = RecruitBatch::where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        $valueList = ['1' => 'Good', '2' => 'Satisfactory', '3' => 'Need Development'];
        $valueList2 = ['1' => 'Winner', '2' => 'Vanquished'];
        $characterValueArr = ['1' => '1= Need Development', '2' => '2= Average', '3' => '3= Good', '4' => '4= Very Good', '5' => '5= Excellent'];


        $recruitInfo = Recruit::find($id);

        $recruitUnitInfo = RecruitToUnit::join('unit', 'unit.id', '=', 'recruit_to_unit.unit_id')
            ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
            ->select('unit.name')->first();

        $recruitTradeInfo = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
            ->select('trade.name')->first();

        $batchDuration = RecruitBatch::where('id', $recruitInfo->batch_id)->first();

        $educationLevelArr = EduLevel::join('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id')
            ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
            ->where('rec_edu_level.recruit_id', $recruitInfo->id)
            ->select(
                'rec_academic_level.name as academic_name',
                'rec_grade.name as grade',
                'rec_edu_level.division',
                'rec_edu_level.year_achivement',
                'rec_edu_level.result',
                'rec_edu_level.remarks'
            )
            ->get();

        $academicLevelArr = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        // function call
        $recruitDataArr = $this->getEventMarkingWt($id);
        // End function call
        //Generate course report info
        $upperCaseAlpArr = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];
        $courseReportInfo = CourseReport::where('recruit_id', $recruitInfo->id)->first();
        $targetArr = json_decode($courseReportInfo->report_obj);

        return view('report.courseReport.reportEdit')->with(compact(
            'batchList',
            'recruitInfo',
            'batchDuration',
            'valueList',
            'valueList2',
            'educationLevelArr',
            'characterValueArr',
            'targetArr',
            'upperCaseAlpArr',
            'recruitTradeInfo',
            'recruitDataArr',
            'academicLevelArr',
            'recruitUnitInfo'
        ));
    }

    public function reportEditSave(Request $request)
    {
        $dataArr = $request->all();

        $specialistArr = [];
        if (!empty($request->specialist)) {
            foreach ($request->specialist as $key => $item) {
                if (!empty($item)) {
                    $specialistArr[$key] = $item;
                }
            }
        }

        // report obj
        $data = [];
        $data['pt'] = $request->pt;
        $data['drill'] = $request->drill;
        $data['firing'] = $request->firing;
        $data['assault'] = $request->assault;
        $data['gmt'] = $request->gmt;
        $data['bmr'] = $request->bmr;
        $data['final_result'] = $request->final_result;
        $data['character'] = $request->character;
        $data['specialist'] = $specialistArr;
        $data['other_Info'] = $request->other_Info;
        $data = json_encode($data);

        //data insert
        $recruitId = $request->recruit_id;
        $recruitInfo = Recruit::find($recruitId);

        CourseReport::where('recruit_id', $request->recruit_id)->delete();

        $courseReport = new CourseReport;
        $courseReport->batch_id = $recruitInfo->batch_id;
        $courseReport->center_id = $recruitInfo->center_id;
        $courseReport->recruit_id = $request->recruit_id;
        $courseReport->status = $request->status;
        $courseReport->report_obj = $data;
        $courseReport->created_at = date('Y-m-d H:i:s');
        $courseReport->created_by = Auth::user()->id;

        if ($courseReport->save()) {
            Session::flash('success', trans('label.COURSE_REPORT_EDIT_SUCCESSFULLY'));
        } else {
            Session::flash('success', trans('label.COURSE_REPORT_CAN_NOT_BE_EDIT'));
        }
    }

    public function reportView(Request $request, $id)
    {

        $batchList = RecruitBatch::where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        $valueList = ['1' => 'Good', '2' => 'Satisfactory', '3' => 'Need Development'];
        $valueList2 = ['1' => 'Winner', '2' => 'Vanquished'];
        $characterValueArr = ['1' => '1= Need Development', '2' => '2= Average', '3' => '3= Good', '4' => '4= Very Good', '5' => '5= Excellent'];

        $recruitInfo = Recruit::find($id);

        $recruitUnitInfo = RecruitToUnit::join('unit', 'unit.id', '=', 'recruit_to_unit.unit_id')
            ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
            ->select('unit.name')->first();

        $recruitTradeInfo = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
            ->select('trade.name')->first();

        $batchDuration = RecruitBatch::where('id', $recruitInfo->batch_id)->first();

        $educationLevelArr = EduLevel::join('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id')
            ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
            ->where('rec_edu_level.recruit_id', $recruitInfo->id)
            ->select(
                'rec_academic_level.name as academic_name',
                'rec_grade.name as grade',
                'rec_edu_level.division',
                'rec_edu_level.year_achivement',
                'rec_edu_level.result',
                'rec_edu_level.remarks'
            )
            ->get();
        // function call
        $academicLevelArr = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $recruitDataArr = $this->getEventMarkingWt($id);
        // End function call

        $drillArr = [
            '1' => 'Basic knowledge need development',
            '2' => 'Need improvement on the saluting/Arms drill',
            '3' => 'Need improvement on the turn out bearing',
            '4' => 'If any greatest/dextrous',
            '5' => 'Unavailable',
        ];

        //Generate course report info
        $upperCaseAlpArr = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];
        $courseReportInfo = CourseReport::where('recruit_id', $recruitInfo->id)->first();
        $targetArr = json_decode($courseReportInfo->report_obj);



        // final drill arr
        $drillFinalArr = [];
        if (!empty($targetArr->drill->val_2->remarks_1)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_1] = $drillArr[$targetArr->drill->val_2->remarks_1];
        }
        if (!empty($targetArr->drill->val_2->remarks_2)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_2] = $drillArr[$targetArr->drill->val_2->remarks_2];;
        }
        if (!empty($targetArr->drill->val_2->remarks_3)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_3] = $drillArr[$targetArr->drill->val_2->remarks_3];
        }
        if (!empty($targetArr->drill->val_2->remarks_4) && !empty($targetArr->drill->text)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_4] = $drillArr[$targetArr->drill->val_2->remarks_4] . ': ' . $targetArr->drill->text;
        }
        if (!empty($targetArr->drill->val_2->remarks_6)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_6] = $drillArr[$targetArr->drill->val_2->remarks_6];
        }

        // end final drill arr
        $sportsArr = ['1' => 'Football', '2' => 'Volleyball', '3' => 'Basketball', '4' => 'Rugby', '5' => 'Boxing', '6' => 'Swimming', '7' => 'Others',];
        $otherexpertArr = ['1' => 'Music', '2' => 'Dance', '3' => 'Instant Speech', '4' => 'Funny Comedy', '5' => 'Others',];

        if ($request->view == 'print') {
            return view('report.courseReport.print.index')->with(compact(
                'request',
                'batchList',
                'recruitInfo',
                'batchDuration',
                'valueList',
                'valueList2',
                'educationLevelArr',
                'characterValueArr',
                'targetArr',
                'upperCaseAlpArr',
                'drillFinalArr',
                'sportsArr',
                'otherexpertArr',
                'recruitTradeInfo',
                'recruitDataArr',
                'academicLevelArr',
                'recruitUnitInfo'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.courseReport.print.index', compact(
            //     'request',
            //     'batchList',
            //     'recruitInfo',
            //     'batchDuration',
            //     'valueList',
            //     'valueList2',
            //     'educationLevelArr',
            //     'characterValueArr',
            //     'targetArr',
            //     'upperCaseAlpArr',
            //     'drillFinalArr',
            //     'sportsArr',
            //     'otherexpertArr',
            //     'recruitTradeInfo',
            //     'recruitDataArr',
            //     'academicLevelArr',
            //     'recruitUnitInfo'
            // ))
            //     ->setPaper('a3', 'portrait')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Course_Report.pdf');
            // //               return $pdf->stream();

            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.courseReport.print.index',  compact('request','batchList', 'recruitInfo', 'batchDuration', 'valueList', 'valueList2',
            'educationLevelArr','characterValueArr','targetArr','upperCaseAlpArr', 'drillFinalArr', 'sportsArr','otherexpertArr', 'recruitTradeInfo',
            'recruitDataArr','academicLevelArr', 'recruitUnitInfo'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Course_Report.pdf');

        }

        return view('report.courseReport.reportView')->with(compact(
            'batchList',
            'recruitInfo',
            'batchDuration',
            'valueList',
            'valueList2',
            'educationLevelArr',
            'characterValueArr',
            'targetArr',
            'upperCaseAlpArr',
            'drillFinalArr',
            'sportsArr',
            'otherexpertArr',
            'recruitDataArr',
            'recruitTradeInfo',
            'academicLevelArr',
            'recruitUnitInfo'
        ));
    }

    public function reportDelete($id)
    {
        $recruitInfo = Recruit::find($id);
        $trainingYear = RecruitBatch::where('id', $recruitInfo->batch_id)->first();
        $delete = CourseReport::where('recruit_id', $id);

        if ($delete->delete()) {
            Session::flash('success', __('label.COURSE_REPORT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.COURSE_REPORT_CAN_NOT_BE_DELETED'));
        }

            $centerId = '';


        return redirect('courseReport?generate=true&training_year_id='
            . $trainingYear->training_year_id . '&batch_id=' . $recruitInfo->batch_id . '&center_id=' . $centerId);
    }

    private function getEventMarkingWt($recruitId = null)
    {

        $recruitInfo = Recruit::find($recruitId);





        //---- Total Event Wt
        $courseParameterId = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11'];

        // dd($courseParameterId);

        $EventWtInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $recruitInfo->batch_id)
            ->whereIn('event.course_parameter_id', $courseParameterId)
            ->select('event.id as event_id', 'event.name', 'event.course_parameter_id', 'event_wt_distr.weight')
            ->get();



        $EventTotalWtArr = [];
        if (!$EventWtInfo->isEmpty()) {
            foreach ($EventWtInfo as $item) {
                $EventTotalWtArr['weight'][$item->course_parameter_id][$item->event_id] = $item->weight;
                $EventTotalWtArr['total_weight'][$item->course_parameter_id] = array_sum($EventTotalWtArr['weight'][$item->course_parameter_id]);
            }
        }

        // dd($EventWtInfo);

        // dd($EventTotalWtArr);
        //---- End Total Event Wt
        // '1' => 'Physical Fitness','2' => 'Drill','3' => 'Firing (Small Arms)','4' => 'Firing (Grenade)','5' => 'Assault Course',
        // '6' => 'Bayonet Fighting', '7' => 'Map Reading (BMR)', '8' => 'Boxing/Taekwondo/Karate',

        $markingTotalWtInfo = Marking::join('event', 'event.id', '=', 'marking.event_id')
            ->where('marking.recruit_id', $recruitInfo->id)
            ->whereIn('event.course_parameter_id', $courseParameterId)
            ->groupBy('event.id')
            ->groupBy('event.course_parameter_id')
            ->select(
                DB::raw('sum(marking.weight) as total_weight'),
                'event.id as event_id',
                'event.course_parameter_id'
            )
            ->get();




        $markingTotalWtArr = [];
        if (!$markingTotalWtInfo->isEmpty()) {
            foreach ($markingTotalWtInfo as $item) {
                $markingTotalWtArr['weight'][$item->course_parameter_id][$item->event_id] = $item->total_weight;
                $markingTotalWtArr['total_weight'][$item->course_parameter_id] = array_sum($markingTotalWtArr['weight'][$item->course_parameter_id]);
            }
        }


        // dd($markingTotalWtInfo, $markingTotalWtArr);



        // End Event & marking Total Wt
        //---- Physical Fitness
        $physicalFitness = 0;
        $physicalFitnessResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][1]) && isset($EventTotalWtArr['total_weight'][1])) {
            $physicalFitness = $markingTotalWtArr['total_weight'][1] * 100 / $EventTotalWtArr['total_weight'][1];
            $physicalFitnessResult = Helper::physicalDrillGrade(Helper::numberformat($physicalFitness));
        }

        // dd($physicalFitnessResult);



        // Drill
        $drill = 0;
        $drillResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][2]) && isset($EventTotalWtArr['total_weight'][2])) {
            $drill = $markingTotalWtArr['total_weight'][2] * 100 / $EventTotalWtArr['total_weight'][2];
            $drillResult = Helper::physicalDrillGrade(Helper::numberformat($drill));
        }


        // Firing Small Arms
        $firingSmallArms = 0;
        $firingSmallArmsResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][3]) && isset($EventTotalWtArr['total_weight'][3])) {
            $firingSmallArms = $markingTotalWtArr['total_weight'][3] * 100 / $EventTotalWtArr['total_weight'][3];
            $firingSmallArmsResult = Helper::firingGrade(Helper::numberformat($firingSmallArms));
        }


        // grenade Firing
        $grenadeFiring = 0;
        $grenadeFiringResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][4]) && isset($EventTotalWtArr['total_weight'][4])) {
            $grenadeFiring = $markingTotalWtArr['total_weight'][4] * 100 / $EventTotalWtArr['total_weight'][4];
            $grenadeFiringResult = Helper::firingGrade(Helper::numberformat($grenadeFiring));
        }
        //Assault Course
        $assaultCourse = 0;
        $assaultCourseResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][5]) && isset($EventTotalWtArr['total_weight'][5])) {
            $assaultCourse = $markingTotalWtArr['total_weight'][5] * 100 / $EventTotalWtArr['total_weight'][5];
            $assaultCourseResult = Helper::assaultCourseGrade(Helper::numberformat($assaultCourse));
        }


        //Bayonet Fighting
        //        $bayonetFighting = $markingTotalWtArr['total_weight'][6] * 100 / $EventTotalWtArr['total_weight'][6];
        //Map Reading (BMR)
        $mapReadingBmr = 0;
        $mapReadingBmrResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][7]) && isset($EventTotalWtArr['total_weight'][7])) {
            $mapReadingBmr = $markingTotalWtArr['total_weight'][7] * 100 / $EventTotalWtArr['total_weight'][7];
            $mapReadingBmrResult = Helper::mapReadingBmrGrade(Helper::numberformat($mapReadingBmr));
        }

        //Boxing/Taekwondo/Karate
        //        $Boxing = $markingTotalWtArr['total_weight'][8] * 100 / $EventTotalWtArr['total_weight'][8];
        //  end grade
        //  '6' => 'Bayonet Fighting',
        $bayonetFightingInfo = Marking::join('event', 'event.id', '=', 'marking.event_id')
            ->where('marking.batch_id', $recruitInfo->batch_id)
            ->where('marking.center_id', $recruitInfo->center_id)
            ->where('event.course_parameter_id', 6)
            ->select(
                'marking.recruit_id',
                'event.id as event_id',
                'event.course_parameter_id',
                'marking.completed_in_minute',
                'marking.mark'
            )
            ->orderBy('mark', 'asc')
            ->get();

        $bayonetFightingArr = [];
        if (!$bayonetFightingInfo->isEmpty()) {
            foreach ($bayonetFightingInfo as $item) {

                if (!isset($bayonetFightingArr['first_position_minute'][$item->mark]) || ($bayonetFightingArr['first_position_minute'][$item->mark] < $item->mark)) {
                    $bayonetFightingArr['first_position_minute'] = $item->completed_in_minute;
                    $bayonetFightingArr['first_position_mark'] = $item->mark;
                }
                $bayonetFightingArr['own_minute'][$item->recruit_id] = $item->completed_in_minute;
            }
        }


        //  end Bayonet Fighting
        // '7' => 'Map Reading (BMR)',
        $BmrPositioninfo = Marking::join('event', 'event.id', '=', 'marking.event_id')
            ->where('marking.batch_id', $recruitInfo->batch_id)
            ->where('marking.center_id', $recruitInfo->center_id)
            ->where('event.course_parameter_id', 7)
            ->groupBy('marking.recruit_id')
            ->select(DB::raw('sum(marking.weight) as total_weight'), 'marking.recruit_id')
            ->get();
        //get position
        $positionData = [];
        $positionArr = [];
        $i = 0;
        if (!$BmrPositioninfo->isEmpty()) {
            foreach ($BmrPositioninfo as $key => $target) {
                $positionData[$key] = Helper::numberFormat($target->total_weight);
            }
        }

        if (!empty($positionData)) {
            rsort($positionData);
            foreach ($positionData as $totalWt) {
                if (!array_key_exists($totalWt, $positionArr)) {
                    ++$i;
                }
                $positionArr[$totalWt] = $i;
            }
        }
        $bmrRecruitPosition = 0;
        if (isset($markingTotalWtArr['total_weight'][7])) {
            $bmrRecruitPosition = $positionArr[Helper::numberformat($markingTotalWtArr['total_weight'][7])];
        }





        // End Position & BMR Position
        // '8' => 'Boxing/Taekwondo/Karate',
        $boxingInfo = Marking::join('event', 'event.id', '=', 'marking.event_id')
            ->where('marking.recruit_id', $recruitInfo->id)
            ->where('event.course_parameter_id', 8)
            ->select(
                'marking.recruit_id',
                'marking.physical_id',
                'marking.mental_id',
                'marking.state_id',
                'marking.overall_std_id'
            )
            ->first();


        //---- GMT Written
        $gmtWrittenPercentage = 0;
        $gmtWrittenResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][10]) && isset($EventTotalWtArr['total_weight'][10])) {
            $gmtWrittenPercentage = Helper::numberformat($markingTotalWtArr['total_weight'][10] * 100 / $EventTotalWtArr['total_weight'][10]);
            $gmtWrittenResult = Helper::gmtWrittenGrade(Helper::numberformat($gmtWrittenPercentage));
        }

        // dd($gmtWritten);



        //---- GMT Practical
        $gmtPracticalPercentage = 0;
        $gmtPracticalResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][11]) && isset($EventTotalWtArr['total_weight'][11])) {
            $gmtPracticalPercentage = Helper::numberformat($markingTotalWtArr['total_weight'][11] * 100 / $EventTotalWtArr['total_weight'][11]);
            $gmtPracticalResult = Helper::gmtPracticalGrade(Helper::numberformat($gmtPracticalPercentage));
        }



        //---- BMR Written
        $bmrWrittenPercentage = 0;
        $bmrWrittenResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][7]) && isset($EventTotalWtArr['total_weight'][7])) {
            $bmrWrittenPercentage = Helper::numberformat($markingTotalWtArr['total_weight'][7] * 100 / $EventTotalWtArr['total_weight'][7]);
            $bmrWrittenResult = Helper::bmrWrittenGrade(Helper::numberformat($bmrWrittenPercentage));
        }


        //---- BMR Practical
        $bmrPracticalPercentage = 0;
        $bmrPracticalResult = __('label.N_A');
        if (isset($markingTotalWtArr['total_weight'][8]) && isset($EventTotalWtArr['total_weight'][8])) {
            $bmrPracticalPercentage = Helper::numberformat($markingTotalWtArr['total_weight'][8] * 100 / $EventTotalWtArr['total_weight'][8]);
            $bmrPracticalResult = Helper::bmrPracticalGrade(Helper::numberformat($bmrPracticalPercentage));
        }


        // dd($markingTotalWtArr, $EventTotalWtArr);


        // End Boxing Arr
        // Start All Event Total Weight And markin total Weight
        $allEventWtInfo = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
            ->join('subject', 'subject.id', 'event_wt_distr.subject_id')
            ->distinct('event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $recruitInfo->batch_id)
            ->select('event_wt_distr.batch_id', 'event_wt_distr.event_id', 'event_wt_distr.weight')
            ->get();

        $allEventTotalWtArr = [];
        if (!$allEventWtInfo->isEmpty()) {
            foreach ($allEventWtInfo as $item) {
                $allEventTotalWtArr['weight'][$item->event_id] = $item->weight;
                $allEventTotalWtArr['total_weight'] = array_sum($allEventTotalWtArr['weight']);
            }
        }


        //start get all observation total weight
        $totalObsnWeight =ModuleWtDistr::join('character_assmt_wt_distr','character_assmt_wt_distr.module_id','module_wt_distr.module_id')
                                    ->leftJoin('observation_wt_distr','observation_wt_distr.module_id','module_wt_distr.module_id')
                                    ->where('module_wt_distr.batch_id',$recruitInfo->batch_id)
                                    ->select(DB::raw('sum(module_wt_distr.weight) as total_weight'))->value('total_weight');

         //end All observation total weight

         //calculate total assigned weight

        $totalWt = (!empty($allEventTotalWtArr['total_weight']) ? $allEventTotalWtArr['total_weight'] : 0) + $totalObsnWeight;



        // End All Total Weight

        $RectArr = Recruit::where('batch_id', $recruitInfo->batch_id)->where('drop_status', '0')->pluck('id');



        // Final Exam Result
        $finalExamWtInfo = Marking::where('marking.batch_id', $recruitInfo->batch_id)
            ->where('marking.center_id', $recruitInfo->center_id)
            ->groupBy('marking.recruit_id')
            ->select(DB::raw('sum(marking.weight) as total_weight'), 'marking.recruit_id')
            ->get()->keyBy('recruit_id');


        // Start: get all instr 1st term + Final term wt summary
              //get active instr parameter id list


             
              $activeInstrArr = InstructorParameterConfiguration::where('batch_id',$recruitInfo->batch_id)->pluck('instr_parameter_id');
              $instrWtArr=[];
              foreach($activeInstrArr As $roleId){
                 $instrWtArr[$roleId] = (Helper::getCoyPlInfo($roleId))::where('batch_id', $recruitInfo->batch_id)->where('center_id', 1)
                                                                        ->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))
                                                                        ->groupBy('recruit_id')
                                                                        ->get()->keyBy('recruit_id')->transform(function($value, $recruitId){
                                                                            return $value->weight;
                                                                        });
              }



        


         // End: get all instr 1st term + Final term wt summary


         //sum of all instructor total weight

        $allInstrTotalWt = [];

        foreach($RectArr as $recruitId){
            $allInstrTotalWt[$recruitId] = 0;
            foreach($instrWtArr As $roleId=>$weightValueArr){
                $allInstrTotalWt[$recruitId] +=isset($weightValueArr[$recruitId]  )? $weightValueArr[$recruitId]:0;

        }
    }


        //End Calculating All Instructor total weight


        //get Mua Assmt Wt

        $mutualAssmtMarkData = MutualAssessment::where('batch_id',  $recruitInfo->batch_id)
                             ->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id'))
                             ->groupBy('recruit_id')->get()->keyBy('recruit_id');

        $observationWt = ObservationMarking::where('batch_id', $recruitInfo->batch_id)
                                         ->where('observation_marking.center_id', 1)
                                        ->select(DB::raw('sum(bn_comd_weight + dy_comdt_weight + comdt_weight) as totalWeight ,recruit_id'))
                                        ->groupBy('recruit_id')->get()->keyBy('recruit_id');

        $bonusPenaltyAddlWtArr = BonusPenaltyMks::where('batch_id',  $recruitInfo->batch_id)
                                            ->where('center_id', 1)
                                            ->select(DB::raw('sum(additional_weight) as weight ,recruit_id'))
                                            ->groupBy('recruit_id')->get()->keyBy('recruit_id');


        $markingDataArr = [];
        if (!$finalExamWtInfo->isEmpty()) {
            foreach ($RectArr as $recruitId) {

                // $markingDataArr['weight'][$item->recruit_id] = $item->total_weight;

                $markingDataArr['total_weight'][$recruitId] = (isset($finalExamWtInfo[$recruitId]->total_weight) ? $finalExamWtInfo[$recruitId]->total_weight : 0 )
                                                                    + (isset($allInstrTotalWt[$recruitId]) ? $allInstrTotalWt[$recruitId] :0)
                                                                    +(isset($mutualAssmtMarkData[$recruitId]->weight)? $mutualAssmtMarkData[$recruitId]->weight : 0)
                                                                    +(isset($observationWt[$recruitId]->totalWeight)? $observationWt[$recruitId]->totalWeight : 0)
                                                                    +(isset($bonusPenaltyAddlWtArr[$recruitId]->weight)? $bonusPenaltyAddlWtArr[$recruitId]->weight : 0);

            }
        }


        // ser no 8
        $totalMarkinObjWt = !empty($markingDataArr['total_weight'][$recruitInfo->id]) ? Helper::numberformat($markingDataArr['total_weight'][$recruitInfo->id]) : 0;



        if (!empty($totalMarkinObjWt) && !empty($totalWt)) {
            $finalResultParcentage = Helper::numberFormat(($totalMarkinObjWt * 100) / $totalWt);
        } else {
            $finalResultParcentage = Helper::numberFormat(0);
        }


        // ser no 8
        // for course Report 14 no line
        $rectPosData = [];
        if (!empty($markingDataArr)) {
            foreach ($markingDataArr['total_weight'] as $key => $target) {

                if (!in_array($target, $rectPosData)) {
                    $rectPosData[$key] = $target;
                }
            }
        }

        rsort($rectPosData);



        $ptn2 = 0;
        $rectPosArr = [];
        if (!empty($rectPosData)) {
            foreach ($rectPosData as $totalWt) {
                if (!empty($totalWt)) {
                    if (!array_key_exists(strval($totalWt), $rectPosArr)) {
                        $rectPosArr[strval($totalWt)] = ++$ptn2;
                    }
                    //$rectPosArr[$totalWt] = $i;
                }
            }
        }

        $rectPosData = $rectPosArr;


        $rectPosition = isset($rectPosData[strval($markingDataArr['total_weight'][$recruitInfo->id])]) ? $rectPosData[strval($markingDataArr['total_weight'][$recruitInfo->id])] : '';

        $totalRect = Recruit::where('batch_id', $recruitInfo->batch_id)->where('drop_status', '0')->count(); // for course Report 14 no ser
        //End Final Exam Result
        // ser no 11 sports and Expertss
        $rectSkill = SpecialSkill::join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
            ->where('rec_special_skill.recruit_id', $recruitInfo->id)
            ->orderBy('rec_skill.order', 'asc')
            ->select('rec_skill.name as skill')
            ->get();

        return $targetArr = [
            'physicalFitnessResult' => $physicalFitnessResult, 'drillResult' => $drillResult, 'firingSmallArmsResult' => $firingSmallArmsResult,
            'grenadeFiringResult' => $grenadeFiringResult, 'assaultCourseResult' => $assaultCourseResult, 'mapReadingBmrResult' => $mapReadingBmrResult,
            'bayonetFightingArr' => $bayonetFightingArr, 'mapReadingBmrPercent' => $mapReadingBmr, 'bmrRecruitPosition' => $bmrRecruitPosition, 'boxingInfo' => $boxingInfo,
            'finalResultParcentage' => $finalResultParcentage, 'rectPosition' => $rectPosition, 'totalRect' => $totalRect, 'rectSkill' => $rectSkill,

            'gmtWrittenResult' => $gmtWrittenResult, 'gmtWrittenPercentage' => $gmtWrittenPercentage, 'gmtPracticalResult' => $gmtPracticalResult, 'gmtPracticalPercentage' => $gmtPracticalPercentage,

            'bmrWrittenResult' => $bmrWrittenResult, 'bmrWrittenPercentage' => $bmrWrittenPercentage,
            'bmrPracticalResult' => $bmrPracticalResult, 'bmrPracticalPercentage' => $bmrPracticalPercentage,
        ];
    }

    public function loadRecruitName(Request $request)
    {
        $query = "%" . $request->search_keyword . "%";
        $nameArr = Recruit::select('full_name', 'id')->where('status', '1')
            ->where('full_name', 'like', $query)
            ->orderBy('id', 'asc')->get();


        $view = view('report.courseReport.showName', compact('nameArr'))->render();
        return response()->json(['html' => $view]);
    }


    public function docxDownload(Request $request, $id)
    {

        $batchList = RecruitBatch::where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        $valueList = ['1' => 'Good', '2' => 'Satisfactory', '3' => 'Need Development'];
        $valueList2 = ['1' => 'Winner', '2' => 'Vanquished'];
        $characterValueArr = ['1' => '1= Need Development', '2' => '2= Average', '3' => '3= Good', '4' => '4= Very Good', '5' => '5= Excellent'];

        $recruitInfo = Recruit::find($id);
        $recruitTradeInfo = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
            ->select('trade.name')->first();

        $recruitUnitInfo = RecruitToUnit::join('unit', 'unit.id', '=', 'recruit_to_unit.unit_id')
            ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
            ->select('unit.name')->first();

        $batchDuration = RecruitBatch::where('id', $recruitInfo->batch_id)->first();

        $educationLevelArr = EduLevel::join('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id')
            ->join('rec_grade', 'rec_grade.id', '=', 'rec_edu_level.grade_id')
            ->where('rec_edu_level.recruit_id', $recruitInfo->id)
            ->select(
                'rec_academic_level.name as academic_name',
                'rec_grade.name as grade',
                'rec_edu_level.division',
                'rec_edu_level.year_achivement',
                'rec_edu_level.result',
                'rec_edu_level.remarks'
            )
            ->get();
        // function call
        $academicLevelArr = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $recruitDataArr = $this->getEventMarkingWt($id);
        // End function call

        $drillArr = [
            '1' => 'Basic knowledge need development',
            '2' => 'Need improvement on the saluting/Arms drill',
            '3' => 'Need improvement on the turn out bearing',
            '4' => 'If any greatest/dextrous',
            '5' => 'Unavailable',
        ];

        //Generate course report info
        $upperCaseAlpArr = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];
        $courseReportInfo = CourseReport::where('recruit_id', $recruitInfo->id)->first();
        $targetArr = json_decode($courseReportInfo->report_obj);

        // dd($targetArr);


        // final drill arr
        $drillFinalArr = [];
        if (!empty($targetArr->drill->val_2->remarks_1)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_1] = $drillArr[$targetArr->drill->val_2->remarks_1];
        }
        if (!empty($targetArr->drill->val_2->remarks_2)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_2] = $drillArr[$targetArr->drill->val_2->remarks_2];;
        }
        if (!empty($targetArr->drill->val_2->remarks_3)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_3] = $drillArr[$targetArr->drill->val_2->remarks_3];
        }
        if (!empty($targetArr->drill->val_2->remarks_4) && !empty($targetArr->drill->text)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_4] = $drillArr[$targetArr->drill->val_2->remarks_4] . ': ' . $targetArr->drill->text;
        }
        if (!empty($targetArr->drill->val_2->remarks_6)) {
            $drillFinalArr[$targetArr->drill->val_2->remarks_6] = $drillArr[$targetArr->drill->val_2->remarks_6];
        }

        // end final drill arr
        $sportsArr = ['1' => 'Football', '2' => 'Volleyball', '3' => 'Basketball', '4' => 'Rugby', '5' => 'Boxing', '6' => 'Swimming', '7' => 'Others',];
        $otherexpertArr = ['1' => 'Music', '2' => 'Dance', '3' => 'Instant Speech', '4' => 'Funny Comedy', '5' => 'Others',];

        //************************************DOCX FILE DOWNLOAD START ***********************************
        $phpWord = new \PhpOffice\PhpWord\PhpWord();

        $phpWord->addFontStyle('r1Style', array('bold' => true, 'italic' => false, 'size' => 15));
        $phpWord->addParagraphStyle('p1Style', array('align' => 'center'));

        $phpWord->addFontStyle('r2Style', array('bold' => true, 'italic' => false, 'size' => 15));
        $phpWord->addParagraphStyle('p2Style', array('align' => 'center', 'spaceBefore' => 150, 'spaceAfter' => 300));

        $phpWord->addFontStyle('r3Style', array('bold' => true, 'italic' => false, 'size' => 12, 'underline' => 'single'));
        $phpWord->addParagraphStyle('p3Style', array('align' => 'center', 'spaceBefore' => 300, 'spaceAfter' => 150));

        $phpWord->addFontStyle('rHFStyle', array('bold' => false, 'italic' => false, 'size' => 10));
        $phpWord->addParagraphStyle('pHFStyle', array('align' => 'center'));

        $imageStyle = array(
            'width' => 135,
            'height' => 135,
            'wrappingStyle' => 'square',
            'positioning' => 'absolute',
            'posHorizontal' => \PhpOffice\PhpWord\Style\Image::POSITION_HORIZONTAL_CENTER,
            'posHorizontalRel' => 'margin',
            'posVerticalRel' => 'line',
            'marginBottom' => 600,
        );

        $imageStyle2 = array(
            'width' => 110,
            'height' => 130,
            'wrappingStyle' => 'square',
            'positioning' => 'absolute',
            'posHorizontal' => \PhpOffice\PhpWord\Style\Image::POSITION_HORIZONTAL_RIGHT,
            'posHorizontalRel' => 'margin',
            'posVerticalRel' => 'line',
            'wrapDistanceBottom' => 100,
        );


        $section = $phpWord->addSection();

        // add header and footer
        $phpWord->addParagraphStyle('HerderFooterStyle', array('align' => 'center'));
        $header = $section->addHeader();
        $header->addText('RESTRICTED', 'rHFStyle', 'pHFStyle');
        $footer = $section->addFooter();
        //        $footer->addPreserveText('{PAGE}', 'rHFStyle', 'pHFStyle');
        $footer->addText('RESTRICTED', 'rHFStyle', 'pHFStyle');

        //title

        // logo
        $section->addImage("public/img/logo.png", $imageStyle);
        // null space
        $section->addText('');
        $section->addText('');
        $section->addText('');
        $section->addText('');
        $section->addText('');
        $section->addText('');
        $title2 = __('label.COURSE_REPORT_TITLE');
        $title3 = __('label.RECT_BATCH') . ": " . $batchList[$recruitInfo->batch_id];

        $section->addText($title2, 'r3Style', 'p3Style');
        $section->addText($title3, 'r3Style', 'p3Style');

        //ENDOF TITLE
        //DATA
        $space1 = '&#032;&#032;&#032;&#032;&#032;&#032;';
        $initialDate = Helper::printDate($batchDuration->initial_date);
        $terminationDate = Helper::printDate($batchDuration->termination_date);

        $html1 = '<p style="font-size: 15px "><b>' . __('label.DURATION') . ': </b>' . $space1 . '<b><u>' . $initialDate . '</u></b>' . $space1 . __('label.TO') . $space1 . ' <b><u>' . $terminationDate . '</u></b>  </p> ';
        $section->addText(''); //null space
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html1);

        // recruit basic info table
        $tableStyle = array('borderSize' => 4, 'borderColor' => 'c3c3c3', 'cellMargin' => 0, 'alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER, 'cellSpacing' => 0);
        $tableFirstRowStyle = array('borderBottomSize' => 6, 'borderBottomColor' => 'c3c3c3', 'bgColor' => 'ffffff');
        $cellVCentered = array('valign' => 'center');
        $tableFontStyle = array('bold' => true);
        $cellColSpan1 = array('gridSpan' => 5, 'valign' => 'center');
        $cellHCentered = array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER);
        $cellRowSpan = array('vMerge' => 'restart', 'valign' => 'center', 'bgColor' => 'FFFFFF');
        $cellRowContinue = array('vMerge' => 'continue');
        //End of table style

        if (!empty($recruitInfo->army_no)) {
            $recruitNo = __('label.CHEST_NO') . ': ' . $recruitInfo->army_no;
           
        } else {
            $recruitNo = __('label.RECRUIT_NO') . ': ' . $recruitInfo->recruit_no;
        }
        $rankTrade = !empty($recruitTradeInfo) ? $recruitTradeInfo->name : '';
        $recruitTrade = 'Rank &#47; Allotted Trade: ' . $rankTrade;
        $transferredUnit =  !empty($recruitUnitInfo->name) ? $recruitUnitInfo->name : __('label.N_A');


        $phpWord->addTableStyle('info', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('info');
        $table->addRow();
        $table->addCell(3000, $cellVCentered)->addText($recruitNo, $tableFontStyle);
        $table->addCell(3500, $cellVCentered)->addText($recruitTrade, $tableFontStyle + array('name' => 'Nirmala UI'));
        $table->addCell(3500, $cellVCentered)->addText(__('label.NAME') . ': ' . $recruitInfo->full_name, array('bold' => true, 'name' => 'Nirmala UI'));
        $table->addRow();
        $table->addCell(3000, $cellVCentered)->addText(__('label.DATE_OF_BIRTH') . ': ' . Helper::printDate($recruitInfo->date_of_birth), $tableFontStyle);
        $table->addCell(3500, $cellVCentered)->addText(__('label.HEIGHT') . ': ' . $recruitInfo->height . ' ' . __('label.FEET'), $tableFontStyle);
        $table->addCell(3500, $cellVCentered)->addText(__('label.TRANSFERRED_UNIT') . ': ' . $transferredUnit, $tableFontStyle);

        // end table data
        // Physical Fitness
        $unCheck = '&#9634;';
        $check = '&#9745;';

        $test = !empty($check) ? $check : $unCheck;
        $space2 = '&#032;&#032;&#032;&#032;';
        $space4 = '&#032;&#032;';
        $section->addText(''); //null space
        $html2 = "<p><b>1.$space2<u>" . __('label.PHYSICAL_FITNESS') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";


        if (strpos($recruitDataArr['physicalFitnessResult'], 'N/A') !== false) {
            $NA = $recruitDataArr['physicalFitnessResult'];
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ($recruitDataArr['physicalFitnessResult'] == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['physicalFitnessResult'] == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['physicalFitnessResult'] == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }




        $ptRemarks = !empty($targetArr->pt->remark) ? $targetArr->pt->remark . '.' : __('label.N_A');
        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.REMARKS_TITLE_ONE') . ": </b>" . $ptRemarks . "<br></br></p>";

        //  Drill
        $sl = 1;
        $html2 .= "<p><b>2.$space2<u>" . __('label.DRILL') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";

        if (strpos($recruitDataArr['drillResult'], 'N/A') !== false) {
            $NA = $recruitDataArr['drillResult'];
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ($recruitDataArr['drillResult'] == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['drillResult'] == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['drillResult'] == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }



        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.REMARKS_TITLE_two') . ": </b></p>";
        if (!empty($drillFinalArr)) {
            foreach ($drillFinalArr as $item) {
                $value = !empty($item) ? $item . '.' : __('label.N_A');
                $html2 .= "<p>$space1 $space1 <span> (" . $sl++ . ")</span> " . $value . "</p>";
            }
        } else {
            $value = __('label.N_A');
            $html2 .= "<p>$space1 $space1" . $value . "</p>";
        }

        //  Firing
        $html2 .= "<br></br><p><b>3.$space2<u>" . __('label.FIRING') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.SMALL_ARMS') . ".</b></p>";
        $html2 .= "<p>$space1 $space1 <span>(1) </span><b>" . __('label.STANDARD') . ": </b>";

        if (strpos($recruitDataArr['firingSmallArmsResult'], 'N/A') !== false) {
            $NA = $recruitDataArr['firingSmallArmsResult'];
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ($recruitDataArr['firingSmallArmsResult'] == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['firingSmallArmsResult'] == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['firingSmallArmsResult'] == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $firingRemarks = !empty($targetArr->firing->small_remarks) ? $targetArr->firing->small_remarks . '.' : __('label.N_A');
        $html2 .= "<p>$space1 $space1 <span>(2) </span><b>" . __('label.REMARKS_TITLE_three') . ": </b>$firingRemarks</p>";

        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.GRENADE') . ".</b></p>";
        $html2 .= "<p>$space1 $space1 <span>(1) </span><b>" . __('label.STANDARD') . ": </b>";

        if (strpos($recruitDataArr['grenadeFiringResult'], 'N/A') !== false) {
            $NA = $recruitDataArr['grenadeFiringResult'];
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ($recruitDataArr['grenadeFiringResult'] == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['grenadeFiringResult'] == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['grenadeFiringResult'] == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $grenadeRemarks = !empty($targetArr->firing->grenade_remarks) ? $targetArr->firing->grenade_remarks . '.' : __('label.N_A');
        $html2 .= "<p>$space1 $space1 <span>(2) </span><b>" . __('label.REMARKS_TITLE_three') . ": </b>$grenadeRemarks<br></br></p>";

        // Assault Course.
        $html2 .= "<p><b>4.$space2<u>" . __('label.ASSAULT_COURSE') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";

        if (strpos($recruitDataArr['assaultCourseResult'], 'N/A') !== false) {
            $NA = $recruitDataArr['assaultCourseResult'];
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ($recruitDataArr['assaultCourseResult'] == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['assaultCourseResult'] == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ($recruitDataArr['assaultCourseResult'] == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $assaultRemarks = !empty($targetArr->assault->remarks) ? $targetArr->assault->remarks . '.' : __('label.N_A');
        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.REMARKS_TITLE_FOUR') . ": </b>$assaultRemarks<br></br></p>";

        //Bayonet Fighting.
        $html2 .= "<p><b>5.$space2<u>" . __('label.BAYONET_FIGHTING') . ".</u></b></p>";
        $ownMinute = !empty($recruitDataArr['bayonetFightingArr']['own_minute'][$recruitInfo->id]) ? $recruitDataArr['bayonetFightingArr']['own_minute'][$recruitInfo->id] : 0;
        $firstPosMinute = !empty($recruitDataArr['bayonetFightingArr']['first_position_minute']) ? $recruitDataArr['bayonetFightingArr']['first_position_minute'] : 0;
        $html2 .= "<p>&#032;$space1" . __('label.FINISH_MINUTE') . " <b>$ownMinute</b> " . __('label.MINUTE') . ". <b>$firstPosMinute </b>" . __('label.1ST_PLACE_OCCUPATION') . "</p>";

        //Map Reading (BMR).
        $html2 .= "<p><b>6.$space2<u>" . __('label.MAP_STRUCTURE') . ".</u></b></p>";
        // dd($recruitDataArr);
        if(Str::contains($recruitDataArr['bmrWrittenResult'], 'N/A')){
            $string = "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), $recruitDataArr['bmrWrittenResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrWrittenPercentage']], $string);
        } else{
            $string = $recruitDataArr['bmrWrittenResult'] == '1' ? "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrWrittenPercentage']], $string);
        }
        if(Str::contains($recruitDataArr['bmrPracticalResult'], 'N/A')){
            $string = "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), $recruitDataArr['bmrPracticalResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrPracticalPercentage']], $string);
        } else{
            $string = $recruitDataArr['bmrPracticalResult'] == '1' ? "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrPracticalPercentage']], $string);
        }
        $string = "<p>$space1<span>C.</span>$space1<b>:label_REMARKS: </b>$space2:remarks</p>";
        $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.REMARKS_IF_ANY'), $targetArr->bmr->remarks], $string);

        // $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.WRITTEN') . ": </b>" . $recruitDataArr['bmrWrittenResult'] . ".</p>";
        // $mapBmrPercent = !empty($recruitDataArr['mapReadingBmrPercent']) ? helper::numberformat($recruitDataArr['mapReadingBmrPercent']) : 0;
        // $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.OBTAINED_NUMBER') . ": </b>$mapBmrPercent" . __('label.PARCENTAGE') . ".</p>";
        // $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.POSITION') . ": </b>" . $recruitDataArr['bmrRecruitPosition'] . ".<br></br></p>";

        //BOXING_KARATE
        $space3 = '&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;';
        $html2 .= "<p><b>7.$space2<u>" . __('label.BOXING_KARATE') . ".</u></b></p>";
        //        $physicalStatus = !empty($recruitDataArr['boxingInfo']->physical_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->physical_id) : __('label.N_A');
        //        $mentalStatus = !empty($recruitDataArr['boxingInfo']->mental_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->mental_id) : __('label.N_A');
        //        $state = !empty($recruitDataArr['boxingInfo']->state_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->state_id, 'state') : __('label.N_A');
        //        $overAllStandard = !empty($recruitDataArr['boxingInfo']->overall_std_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->overall_std_id) : __('label.N_A');
        //        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.PHYSICAL_FITNESS') . ": </b>$physicalStatus.$space3 <span>B.</span>$space1<b>" . __('label.MENTAL_COURAGE') . ": </b>$mentalStatus. </p>";
        //        $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.STATE') . ": </b>$state.$space3 <span>D.</span>$space1<b>" . __('label.OVERALL_STANDARD') . ": </b>$overAllStandard. <br></br></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.PHYSICAL_FITNESS') . ": </b>";

        if (empty($recruitDataArr['boxingInfo']->physical_id)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ($recruitDataArr['boxingInfo']->physical_id == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if ($recruitDataArr['boxingInfo']->physical_id == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if ($recruitDataArr['boxingInfo']->physical_id == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT');
            }
        }
        $html2 .= "</p>";

        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.MENTAL_COURAGE') . ": </b>";

        if (empty($recruitDataArr['boxingInfo']->mental_id)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ($recruitDataArr['boxingInfo']->mental_id == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if ($recruitDataArr['boxingInfo']->mental_id == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if ($recruitDataArr['boxingInfo']->mental_id == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT');
            }
        }

        $html2 .= "</p>";
        $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.STATE') . ": </b>";
        if (empty($recruitDataArr['boxingInfo']->state_id)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ($recruitDataArr['boxingInfo']->state_id == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.WINNER') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.VANQUISHED');
            } else if ($recruitDataArr['boxingInfo']->state_id == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.WINNER') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.VANQUISHED');
            }
        }
        $html2 .= "</p>";
        $html2 .= "<p>$space1 <span>D.</span>$space1<b>" . __('label.OVERALL_STANDARD') . ": </b>";

        if (empty($recruitDataArr['boxingInfo']->overall_std_id)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ($recruitDataArr['boxingInfo']->overall_std_id == '1') {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if ($recruitDataArr['boxingInfo']->overall_std_id == '2') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if ($recruitDataArr['boxingInfo']->overall_std_id == '3') {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT');
            }
        }

        $html2 .= "<br></br></p>";
        //Final Result
        $html2 .= "<p><b>8.$space2<u>" . __('label.GENERAL_MILITARY_TRAINING') . ".</u></b></p>";
        // dd($recruitDataArr);
        if(Str::contains($recruitDataArr['gmtWrittenResult'], 'N/A')){
            $string = "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2 :result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), $recruitDataArr['gmtWrittenResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtWrittenPercentage']], $string);
        } else{
            $string = $recruitDataArr['gmtWrittenResult'] == '1' ? "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtWrittenPercentage']], $string);
        }
        if(Str::contains($recruitDataArr['gmtPracticalResult'], 'N/A')){
            $string = "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2 :result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), $recruitDataArr['gmtPracticalResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtPracticalPercentage']], $string);
        } else{
            $string = $recruitDataArr['gmtPracticalResult'] == '1' ? "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtPracticalPercentage']], $string);
        }
        $string = "<p>$space1<span>C.</span>$space1<b>:label_REMARKS: </b>$space2:remarks</p>";
        $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.REMARKS_IF_ANY'), $targetArr->gmt->remarks], $string);
        // $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.RESULT') . ": </b>" . Helper::mapReadingBmrGrade($recruitDataArr['finalResultParcentage']) . ".$space3$space3 <span>B.</span>$space1<b>" . __('label.OBTAINED_NUMBER') . ": </b>" . Helper::numberFormat($recruitDataArr['finalResultParcentage']) . __('label.PARCENTAGE') . ".</p>";

        // $finalResultRemarks = !empty($targetArr->final_result->val_4) ? $targetArr->final_result->val_4 . '.' : __('label.N_A');
        // $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.REMARKS_TITLE_FIVE') . ": </b>$finalResultRemarks<br></br></p>";


        // Academic.
        $html2 .= "<p><b>9.$space2<u>" . __('label.ACADEMIC') . ".</u></b></p>";
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html2); //output code

        $cellColSpan5 = array('gridSpan' => 6, 'valign' => 'center');
        $phpWord->addTableStyle('academic', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('academic');
        $table->addRow(500);
        $table->addCell(2000, $cellVCentered)->addText(__('label.DESCRIPTION'), $tableFontStyle, $cellHCentered);
        $table->addCell(1000, $cellVCentered)->addText(__('label.EXAM'), $tableFontStyle, $cellHCentered);
        $table->addCell(2000, $cellVCentered)->addText(__('label.YEAR_ACHIVEMENT'), $tableFontStyle, $cellHCentered);
        $table->addCell(2000, $cellVCentered)->addText(__('label.DIVISION'), $tableFontStyle, $cellHCentered);
        $table->addCell(1000, $cellVCentered)->addText(__('label.RESULT'), $tableFontStyle, $cellHCentered);
        $table->addCell(2000, $cellVCentered)->addText(__('label.REMARKS'), $tableFontStyle, $cellHCentered);

        // data
        if (!$educationLevelArr->isEmpty()) {
            //            $table->addRow();
            //            $table->addCell(2000, $cellRowSpan)->addText(__('label.ADMISSION_TIME'));
            foreach ($educationLevelArr as $target) {
                $table->addRow();
                //                $table->addCell(null, $cellRowContinue);
                $table->addCell(2000, $cellRowSpan)->addText(__('label.ADMISSION_TIME'));
                $table->addCell(1000)->addText($target->academic_name);
                $table->addCell(2000)->addText($target->year_achivement);
                $table->addCell(2000)->addText(helper::eduDivision($target->division));
                $table->addCell(1000)->addText($target->result);
                $table->addCell(2000)->addText(!empty($target->remarks) ? $target->remarks : 'Nill');
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan5)->addText(__('label.N_A'));
        }
        //SPECIAL_OBSERVATION
        $section->addText(''); //null space
        $html3 = "<p><b>10.$space2<u>" . __('label.SPECIAL_OBSERVATION') . ".</u></b></p>";

        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html3);  //output code
        $style = "font-size:16px;font-weight: bold;text-align: center;";
        $html4 = '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tbody>
                    <tr>
                    <td style="">A.' . $space2 . '<b>' . __('label.LOYALTY') . '</b></td>';
        $html4 .= '<td style="">';
        $html4 .= '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;border:1px #666666 single">
                            <tbody>
                                <tr>';
        foreach ($characterValueArr as $key => $item) {
            if ($targetArr->character->val_1 == $key) {
                $bgColor = "background-color: #e7505a; color:  #FFFFFF;";
            } else {
                $bgColor = "background-color:  #FFFFFF;   color: #666666;";
            }
            $html4 .= '<td style="' . $bgColor . $style . '">&#160;&#160;' . $key . '&#160;&#160;&#160;</td>';
        }
        $html4 .= '</tr>
                            </tbody>
                        </table>';
        $html4 .= '</td>';
        $html4 .= '<td style="text-align:center"><u>' . __('label.STANDARD') . '</u></td>
                </tr>
                <tr><td colspan="3" style="font-size:1px;">&#160;</td></tr>
                <tr>
                    <td>B.' . $space2 . '<b>' . __('label.HONESTY') . '</b></td>';

        $html4 .= '<td>';
        $html4 .= '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;border:1px #666666 single">
                            <tbody>
                                <tr>';
        foreach ($characterValueArr as $key => $item) {
            if ($targetArr->character->val_2 == $key) {
                $bgColor = "background-color: #e7505a; color:  #FFFFFF;";
            } else {
                $bgColor = "background-color:  #FFFFFF;   color: #666666;";
            }
            $html4 .= '<td style="' . $bgColor . $style . '">&#160;&#160;' . $key . '&#160;&#160;&#160;</td>';
        }
        $html4 .= '</tr>
                            </tbody>
                        </table>';
        $html4 .= '</td>';

        $html4 .= '<td style="max-width: 350px;white-space: nowrap;">&#160;&#160;1=&#160;Need&#160;Development</td>
                    </tr>
                    <tr><td colspan="3" style="font-size:1px;">&#160;</td></tr>
                    <tr>
                    <td>C.' . $space2 . '<b>' . __('label.DISCIPLINE') . '</b></td>';
        $html4 .= '<td>';
        $html4 .= '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;border:1px #666666 single">
                            <tbody>
                                <tr>';
        foreach ($characterValueArr as $key => $item) {
            if ($targetArr->character->val_3 == $key) {
                $bgColor = "background-color: #e7505a; color:  #FFFFFF;";
            } else {
                $bgColor = "background-color:  #FFFFFF;   color: #666666;";
            }
            $html4 .= '<td style="' . $bgColor . $style . '">&#160;&#160;' . $key . '&#160;&#160;&#160;</td>';
        }
        $html4 .= '</tr>
                            </tbody>
                        </table>';
        $html4 .= '</td>';
        $html4 .= '<td>&#032;&#032; 2= Average</td>
                    </tr>
                    <tr><td colspan="3" style="font-size:1px;">&#160;</td></tr>
                    <tr>
                    <td>D.' . $space2 . '<b>' . __('label.RELIABILITY') . '</b></td>';
        $html4 .= '<td>';
        $html4 .= '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;border:1px #666666 single">
                            <tbody>
                                <tr>';
        foreach ($characterValueArr as $key => $item) {
            if ($targetArr->character->val_4 == $key) {
                $bgColor = "background-color: #e7505a; color:  #FFFFFF;";
            } else {
                $bgColor = "background-color:  #FFFFFF;   color: #666666;";
            }
            $html4 .= '<td style="' . $bgColor . $style . '">&#160;&#160;' . $key . '&#160;&#160;&#160;</td>';
        }
        $html4 .= '</tr>
                            </tbody>
                        </table>';
        $html4 .= '</td>';
        $html4 .= '<td>&#032;&#032; 3= Good</td>
                    </tr>
                    <tr><td colspan="3" style="font-size:1px;">&#160;</td></tr>
                    <tr>
                    <td>E.' . $space2 . '<b>' . __('label.SPONTANEITY') . '</b></td>';
        $html4 .= '<td>';
        $html4 .= '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;border:1px #666666 single">
                            <tbody>
                                <tr>';
        foreach ($characterValueArr as $key => $item) {
            if ($targetArr->character->val_5 == $key) {
                $bgColor = "background-color: #e7505a; color:  #FFFFFF;";
            } else {
                $bgColor = "background-color:  #FFFFFF;   color: #666666;";
            }
            $html4 .= '<td style="' . $bgColor . $style . '">&#160;&#160;' . $key . '&#160;&#160;&#160;</td>';
        }
        $html4 .= '</tr>
                            </tbody>
                        </table>';
        $html4 .= '</td>';
        $html4 .= '<td>&#032;&#032; 4= Very Good</td>
                    </tr>
                    <tr><td colspan="3" style="font-size:1px;">&#160;</td></tr>
                    <tr>
                    <td>F.' . $space2 . '<b>' . __('label.RELATIONSHIPS_WITH_CO_WORKERS') . '</b></td>';
        $html4 .= '<td>';
        $html4 .= '<table align="center" cellpadding="0" cellspacing="0" style="width: 100%;border:1px #666666 single">
                            <tbody>
                                <tr>';
        foreach ($characterValueArr as $key => $item) {
            if ($targetArr->character->val_6 == $key) {
                $bgColor = "background-color: #e7505a; color:  #FFFFFF;";
            } else {
                $bgColor = "background-color:  #FFFFFF;   color: #666666;";
            }
            $html4 .= '<td style="' . $bgColor . $style . '">&#160;&#160;' . $key . '&#160;&#160;&#160;</td>';
        }
        $html4 .= '</tr>
                            </tbody>
                        </table>';
        $html4 .= '</td>';
        $html4 .= '<td>&#032;&#032; 5= Excellent</td>
                    </tr>
                </tbody>
            </table>';

        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html4);  //output code
        //ENDOF SPECIAL_OBSERVATION
        //Sports and others Expertness.
        $html5 = "<br></br><p><b>11.$space2<u>" . __('label.SPORTS_EXPERTNESS') . ".</u></b></p>";
        if (!$recruitDataArr['rectSkill']->isEmpty()) {
            $i = 0;
            foreach ($recruitDataArr['rectSkill'] as $item) {
                $html5 .= "<p>$space1<span>" . $upperCaseAlpArr[$i++] . ".</span>$space1$item->skill.</p>";
            }
        } else {
            $html5 .= "<p>$space1<span>" . __('label.N_A') . "</span></p>";
        }

        //Significant Special Individualism
        $html5 .= "<br></br><p><b>12.$space2<u>" . __('label.SIGNIFICANT_SPECIAL_INDIVIDUALISM') . ".</u></b></p>";
        if (!empty($targetArr->specialist)) {
            $i = 0;
            foreach ($targetArr->specialist as $item) {
                if (!empty($item)) {
                    $html5 .= "<p>$space1<span>" . $upperCaseAlpArr[$i++] . ".</span>$space1$item.</p>";
                }
            }
        } else {
            $html5 .= "<p>$space1<span>" . __('label.N_A') . "</span></p>";
        }


        //Final Result.
        $html5 .= "<br></br><p><b>13.$space2<u>" . __('label.FINAL_RESULT') . ".</u></b></p>";
        $html5 .= '<table align="center" style="width: 90%; border: 2px #c3c3c3 single;">
                <thead>
                    <tr style="font-weight: bold;">
                        <th style="text-align: center;">' . __('label.EARNED_POSITION') . '</th>
                        <th style="text-align: center;">' . __('label.TOTAL_RECRUIT') . '</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td style="text-align: center;">' . $recruitDataArr['rectPosition'] . '</td>
                    <td style="text-align: center;">' . $recruitDataArr['totalRect'] . '</td>
                    </tr>
                </tbody>
            </table>';

        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html5);  //output code
        //signature point.
        $html6 = "<br></br><br></br><p>$space1 _____________ $space1$space1$space1$space1$space1$space1 ____________ $space1$space1$space1$space1$space1 _____________</p>";
        $html6 .= "<p>" . __('label.COMPANY_COMD') . " $space1$space1$space1$space1$space1$space1$space1 " . __('label.OIC_COY') . " $space1$space1$space1$space1$space1$space1 " . __('label.HEAD_TEACHER') . "</p>";


        $html6 .= "<br></br><p>$space1 " . __('label.DATE') . ": <sub>_______________</sub>$space1$space1$space1$space1$space1 " . __('label.DATE') . ": <sub>_______________</sub> $space1$space1$space1$space1$space1 " . __('label.DATE') . ": <sub>_______________</sub> </p>";
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html6);  //output code
        //ENDOF DATA
        // Saving the document as OOXML file...
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');

        try {
            $objWriter->save(storage_path('course-report.docx'));
        } catch (Exception $e) {
        }
        return response()->download(storage_path('course-report.docx'));
    }
}
