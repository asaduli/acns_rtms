<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyMks;
use App\Models\ModuleWtDistr;
use App\Models\MutualAssessment;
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
use App\Models\Batch;
use App\Models\BatteryToSquad;
use App\Models\CharacterAssessmentMarking;
use App\Models\CompanyToPlatoon;
use App\Models\InstructorParameterConfiguration;
use App\Models\ModifyRctPosition;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToSquad;
use App\Models\RecruitToUnit;
use App\Models\SquadToBatch;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CourseReportController extends Controller
{

    #region Properties declaration 

    protected   $characterValueArr = ['1' => '1= Need Development', '2' => '2= Average', '3' => '3= Good', '4' => '4= Very Good', '5' => '5= Excellent'];

    protected   $upperCaseAlpArr = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z"];

    protected  $drillArr = [
                                '1' => 'Need development of basic knowledge',
                                '2' => 'Need improvement on the saluting/Arms drill',
                                '3' => 'Need improvement on the turn out bearing',
                                '4' => 'If any greatest/dextrous',
                                '5' => 'Unavailable',
                          ];


    #endregion  Properties declaration

    public function index(Request $request)
    {

        $recruitInfoArr = [];

        //get training year list
        $trainingYearList = TrainingYear::where('status', '!=', '0')
                                        ->orderBy('id', 'desc')
                                        ->pluck('name', 'id')
                                        ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'), '0')
                                        ->toArray();

        //get batchList before and after generate 
        $batchList = Batch::where('training_year_id', $request->training_year_id)
                            ->where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')
                            ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')
                            ->toArray();

        //get batteryList before and after generate    
        $batteryList =  BatteryToSquad::where('battery_to_squad.batch_id',$request->batch_id)
                                        ->join('battery','battery.id','battery_to_squad.battery_id')
                                        ->pluck('battery.name','battery.id')
                                        ->prepend(__('label.SELECT_BATTERY_OPT'),'0')
                                        ->toArray();

        //get squadList
        $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                    ->leftJoin('battery_to_squad', 'squad.id', '=', 'battery_to_squad.squad_id')
                                    ->where('squad_to_batch.batch_id', $request->batch_id)
                                    ->when($request->battery_id, function($query,$batteryId){
                                     return $query->where('battery_to_squad.battery_id',$batteryId);
                                    })->pluck('squad.name', 'squad.id')
                                    ->prepend(__('label.SELECT_SQUAD_OPT'),'0')->toArray();                                

        $targetArr = [];
        if ($request->generate == 'true') {
           
            $batchIdArray = Batch::where('training_year_id',$request->training_year_id)->pluck('id')->toArray();
    

            //get active or last close term id

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                     ->where('active', '1')
                                     ->select('term_id')->first();

            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                                ->where('term.status', '1')
                                                ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                ->orderBy('term.order', 'desc')
                                                ->select('term.id as term_id')->first();

            $termId = '';
            if (!empty($activeTerm)) {
                $termId = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }


            //End of get term Id
            
            $recruitNo = '';
            if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
            }
         

            $recruitInfoArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
                                        ->leftJoin('course_report', 'course_report.recruit_id', '=', 'recruit.id')
                                        ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
                                        ->leftJoin('trades', 'trades.id', '=', 'recruit_to_trade.trade_id')
                                        ->leftJoin('recruit_to_unit',fn($join)=>$join->on('recruit_to_unit.recruit_id', '=', 'recruit.id'))
                                        ->leftJoin('units', 'units.id', '=', 'recruit_to_unit.unit_id')
                                        ->leftJoin('recruit_to_squad',function($join)use($termId){
                                            $join->on('recruit_to_squad.recruit_id','recruit.id')
                                            ->where('recruit_to_squad.term_id',$termId);
                                        })
                                        ->leftJoin('battery_to_squad','battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                        ->when($recruitNo,fn($query)=>$query->whereIn('recruit.recruit_no', $recruitNo))
                                        ->when($request->name_search, fn($query, $name) => $query->where('recruit.full_name', 'LIKE', "%$name%"))
                                        ->when((!empty($request->training_year_id) && empty($request->batch_id)),fn($query)=>$query->whereIn('recruit.batch_id', $batchIdArray))
                                        ->when($request->batch_id,fn($query,$batchId)=>$query->where('recruit.batch_id', $batchId))
                                        ->when($request->battery_id, fn($query, $batteryId) => $query->where('battery_to_squad.battery_id', $batteryId))
                                        ->when($request->squad_id, fn($query, $squadId) => $query->where('recruit_to_squad.squad_id',$squadId))
                                        ->select(
                                                'recruit.id as recruit_id',
                                                'recruit.recruit_no',
                                                'recruit.army_no',
                                                'recruit.full_name',
                                                'recruit.photo',
                                                'recruit.nick_name',
                                                'course_report.status as course_report_status',
                                                'trades.name as tradeName',
                                                'units.name as unitName',
                                                'batches.name as batch_name',
                                                'batches.training_year_id'
                                            )->orderBy('recruit.id', 'asc')->get();
        } //if debug true

        return view('report.courseReport.index')->with(compact(
            'trainingYearList',
            'batchList',
            'recruitInfoArr',
            'batteryList',
            'squadList',
        ));
    }
    public function getBatch(Request $request)
    {
        $batchList = Batch::where('training_year_id', $request->training_year_id)
                            ->where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')
                            ->prepend(__('label.SELECT_BATCH_OPT'),'0')
                            ->toArray();
        return response()->json(['batchList' => $batchList]);
    }
    public function getBattery(Request $request)
    {
      $batteryList = BatteryToSquad::join('battery', 'battery.id', '=', 'battery_to_squad.battery_id')
                                    ->where('battery_to_squad.batch_id', $request->batch_id)
                                    ->pluck('battery.name', 'battery.id')
                                    ->prepend(__('label.SELECT_BATTERY_OPT'),'0')
                                    ->toArray();                            
        return response()->json(['batteryList' => $batteryList]);
    }

    public function getSquad(Request $request){

        $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                   ->leftJoin('battery_to_squad', 'squad.id', '=', 'battery_to_squad.squad_id')
                                    ->where('squad_to_batch.batch_id', $request->batch_id)
                                    ->when($request->battery_id, function($query,$batteryId){
                                    return $query->where('battery_to_squad.battery_id',$batteryId);
                                    })->pluck('squad.name', 'squad.id')
                                    ->prepend(__('label.SELECT_SQUAD_OPT'),'0')
                                    ->toArray();
        return response()->json(['squadList' => $squadList]);                           
    }

    public function filter(Request $request)
    {

        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        return redirect('courseReport?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id  . '&recruit_no=' . $recruitNo 
            . '&name_search=' . $request->name_search . '&recruit_id=' . $request->recruit_id. '&battery_id=' . $request->battery_id. '&squad_id=' .$request->squad_id);
    }

    public function reportGenerate($id)
    {
        $batchList = Batch::where('status', '!=', '0')
                                ->orderBy('id', 'desc')
                                ->pluck('name', 'id')->toArray();


        $characterValueArr = $this->characterValueArr;

        $upperCaseAlpArr = $this->upperCaseAlpArr;

        $recruitInfo = Recruit::find($id);
        
        //getting recruit's trade
        $recruitTradeInfo = RecruitToTrade::join('trades', 'trades.id', '=', 'recruit_to_trade.trade_id')
                                            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
                                            ->select('trades.name')
                                            ->first();
        //getting recruit's Unit
        $recruitUnitInfo = RecruitToUnit::join('units', 'units.id', '=', 'recruit_to_unit.unit_id')
                                            ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
                                            ->select('units.name')->first();
      
         //getting batch duration                                    
        $batchDuration = Batch::where('id', $recruitInfo->batch_id)->first();

           
        $recruitDataArr = $this->getEventMarkingWt($id);
       
        //getting recruit Education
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
                                        )->get();

      $academicLevelArr = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();


        return view('report.courseReport.reportGenerate')->with(compact(
            'batchList',
            'recruitInfo',
            'batchDuration',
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

                #region Validation start
                $rules  = $messages = [];

                //define validation rules
                $rules['boxing.physical_fitness'] = 'present';
                $rules['boxing.mental_courage'] = 'present';
                $rules['boxing.result'] = 'present';
                $rules['boxing.overall_standard'] = 'present';
        
                //create customize message for validation
                $messages = [
                    
                    'boxing.physical_fitness.present' => 'Please select boxing physical fitness standard',
                    'boxing.mental_courage.present' => 'Please select boxing mental courage standard',
                    'boxing.result.present' => 'Please select boxing result standard',
                    'boxing.overall_standard.present' => 'Please select boxing overall standard',
                ];
        
                $validator = Validator::make($request->all(), $rules, $messages);
        
                if ($validator->fails()) {
                    return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
                }
        
                #endregion Validation End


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
        $data['beyonet_fighting'] = $request->beyonet_fighting;
        $data['bmr'] = $request->bmr;
        $data['boxing'] = $request->boxing;
        $data['gmt'] = $request->gmt;
        $data['character'] = $request->character;
        $data['specialist'] = $request->specialist;
        $data['overall_evaluation'] = $request->overall_evaluation;
        $data = json_encode($data);

        $recruitId = $request->recruit_id;
        $recruitInfo = Recruit::find($recruitId);

        CourseReport::where('recruit_id', $request->recruit_id)->delete();

        $courseReport = new CourseReport;
        $courseReport->batch_id = $recruitInfo->batch_id;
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
        $batchList = Batch::where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')->toArray();
                        
        $characterValueArr = $this->characterValueArr;
        $upperCaseAlpArr = $this->upperCaseAlpArr;

        $recruitInfo = Recruit::find($id);

        $recruitUnitInfo = RecruitToUnit::join('units', 'units.id', '=', 'recruit_to_unit.unit_id')
                                        ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
                                        ->select('units.name')
                                        ->first();

        $recruitTradeInfo = RecruitToTrade::join('trades', 'trades.id', '=', 'recruit_to_trade.trade_id')
                                            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
                                            ->select('trades.name')
                                            ->first();

        $batchDuration = Batch::where('id', $recruitInfo->batch_id)->first();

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
     
        $courseReportInfo = CourseReport::where('recruit_id', $recruitInfo->id)->first();
        $targetArr = json_decode($courseReportInfo->report_obj);

        

        // dd($targetArr);

        return view('report.courseReport.reportEdit')->with(compact(
            'batchList',
            'recruitInfo',
            'batchDuration',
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

        // dd($dataArr);

                #region Validation start
                $rules  = $messages = [];

                //define validation rules
                $rules['boxing.physical_fitness'] = 'present';
                $rules['boxing.mental_courage'] = 'present';
                $rules['boxing.result'] = 'present';
                $rules['boxing.overall_standard'] = 'present';
        
                //create customize message for validation
                $messages = [
                    
                    'boxing.physical_fitness.present' => 'Please select boxing physical fitness standard',
                    'boxing.mental_courage.present' => 'Please select boxing mental courage standard',
                    'boxing.result.present' => 'Please select boxing result standard',
                    'boxing.overall_standard.present' => 'Please select boxing overall standard',
                ];
        
                $validator = Validator::make($request->all(), $rules, $messages);
        
                if ($validator->fails()) {
                    return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
                }
        
                #endregion Validation End

        $specialistArr = [];
        if (!empty($request->specialist)) {
            foreach ($request->specialist as $key => $item) {
                if (!empty($item)) {
                    $specialistArr[$key] = $item;
                }
            }
        }

        $data = [];
        $data['pt'] = $request->pt;
        $data['drill'] = $request->drill;
        $data['firing'] = $request->firing;
        $data['assault'] = $request->assault;
        $data['beyonet_fighting'] = $request->beyonet_fighting;
        $data['bmr'] = $request->bmr;
        $data['boxing'] = $request->boxing;
        $data['gmt'] = $request->gmt;
        $data['character'] = $request->character;
        $data['specialist'] = $request->specialist;
        $data['overall_evaluation'] = $request->overall_evaluation;
        $data = json_encode($data);

        //data insert
        $recruitId = $request->recruit_id;
        $recruitInfo = Recruit::find($recruitId);

        CourseReport::where('recruit_id', $request->recruit_id)->delete();

        $courseReport = new CourseReport;
        $courseReport->batch_id = $recruitInfo->batch_id;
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

        $batchList = Batch::where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')->toArray();

        $characterValueArr = $this->characterValueArr;

        $upperCaseAlpArr = $this->upperCaseAlpArr;

        $recruitInfo = Recruit::find($id);

         $recruitUnitInfo = RecruitToUnit::join('units', 'units.id', '=', 'recruit_to_unit.unit_id')
                                            ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
                                            ->select('units.name')
                                            ->first();

       
        $recruitTradeInfo = RecruitToTrade::join('trades', 'trades.id', '=', 'recruit_to_trade.trade_id')
                                            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
                                            ->select('trades.name')
                                            ->first();

        $batchDuration = Batch::where('id', $recruitInfo->batch_id)->first();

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

        $drillArr = $this->drillArr;

        //Generate course report info
        $courseReportInfo = CourseReport::where('recruit_id', $recruitInfo->id)->first();
        $targetArr = json_decode($courseReportInfo->report_obj);

        if ($request->view == 'print') {
            return view('report.courseReport.print.index')->with(compact(
                'request',
                'batchList',
                'recruitInfo',
                'batchDuration',
                'educationLevelArr',
                'characterValueArr',
                'targetArr',
                'upperCaseAlpArr',
                'drillArr',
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
            //     'educationLevelArr',
            //     'characterValueArr',
            //     'targetArr',
            //     'upperCaseAlpArr',
            //     'drillArr',
            //     'recruitTradeInfo',
            //     'recruitDataArr',
            //     'academicLevelArr',
            //     'recruitUnitInfo'
            // ))
            //     ->setPaper('a3', 'portrait')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Course_Report.pdf');
            //               return $pdf->stream();


            $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];

            $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'];

             $url= public_path();

            $mpdf = new \Mpdf\Mpdf([
                'fontDir' => array_merge($fontDirs, ["{$url}/fonts",]),
                'fontdata' => $fontData + [ // lowercase letters only in font key
                    'solaiman' => [
                        'R' => "SolaimanLipi.ttf",
                        'B' => "DejaVuSans-Bold.ttf",
                        'useOTL' => 0xFF,
                        // 'I' => 'FrutigerObl-Normal.ttf',
                    ]
                ],
                'default_font' => 'solaiman',
                'mode' => 'utf-8',
                'format' => 'Legal',
            ]);

            $html = view('report.courseReport.print.index',  compact('request','batchList', 'recruitInfo', 'batchDuration',
            'educationLevelArr','characterValueArr','targetArr','upperCaseAlpArr', 'drillArr', 'recruitTradeInfo',
            'recruitDataArr','academicLevelArr', 'recruitUnitInfo'))->render();

            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->defaultheaderfontsize = 7;
            $mpdf->defaultheaderfontstyle = 'R';
            $mpdf->defaultheaderline = 0;
            $mpdf->setHeader('|<h3>RESTRICTED</h3>|');
            $mpdf->setFooter('|<h3>RESTRICTED</h3> <br> {PAGENO} |');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Course_Report.pdf');

        }

        return view('report.courseReport.reportView')->with(compact(
            'batchList',
            'recruitInfo',
            'batchDuration',
            'educationLevelArr',
            'characterValueArr',
            'targetArr',
            'upperCaseAlpArr',
            'drillArr',
            'recruitDataArr',
            'recruitTradeInfo',
            'academicLevelArr',
            'recruitUnitInfo'
        ));
    }

    public function reportDelete($id)
    {
        $recruitInfo = Recruit::find($id);
        $trainingYear = Batch::where('id', $recruitInfo->batch_id)->first();
        $delete = CourseReport::where('recruit_id', $id);

        if ($delete->delete()) {
            Session::flash('success', __('label.COURSE_REPORT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.COURSE_REPORT_CAN_NOT_BE_DELETED'));
        }
            return  Redirect::back();
    }

    private function getEventMarkingWt($recruitId = null)
    {

        $recruitInfo = Recruit::find($recruitId);

        //get course Report Parameters
        $courseParameterIds = array_keys(Helper::courseParameter());


        #region Parameter wise mark wt distribution and result
        //
        $eventWtInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $recruitInfo->batch_id)
                                    ->whereIn('event.course_parameter_id', $courseParameterIds)  
                                    ->select('event.id as event_id', 'event.name', 'event.course_parameter_id', 'event_wt_distr.weight')
                                    ->get()
                                    ->groupBy(fn($item)=>$item->course_parameter_id)
                                    ->transform(function($item){
                                        $totalWeightCount = $item->sum(fn($item)=>$item->weight);
                                        return ['weight'=>$item,'total_weight'=>$totalWeightCount];
                                    });


        $markingTotalWtInfo = Marking::join('event', 'event.id', '=', 'marking.event_id')
                                        ->where('marking.recruit_id', $recruitInfo->id)
                                        ->whereIn('event.course_parameter_id', $courseParameterIds)
                                        ->groupBy('event.id')
                                        ->select(
                                            DB::raw('sum(marking.weight) as total_weight'),
                                            'event.id as event_id',
                                            'event.course_parameter_id'
                                        )
                                        ->get()
                                        ->groupBy(fn($item)=>$item->course_parameter_id)
                                    ->transform(function($item){
                                        $totalWeightCount = $item->sum(fn($item)=>$item->total_weight);
                                        return ['weight'=>$item,'total_weight'=>$totalWeightCount];
                                    });

        #endregion Parameter wise mark wt distribution and result

        #region Course Parameter Result Percentage 
         
        //get Physical Fitness Result Percentage 
        //for course report parameter id=1 ('1' => ' Fitness')

        $physicalFitnessResultPercentage = null;
        if (isset($markingTotalWtInfo[1]['total_weight']) && isset($eventWtInfo[1]['total_weight'])) {
            $physicalFitnessResultPercentage =Helper::numberformat($markingTotalWtInfo[1]['total_weight'] * 100 / $eventWtInfo[1]['total_weight']);
        }
        //End: Physical Fitness Result Percentage



        // Drill Exam Result percentage
        //for course report parameter id=2 ('2' => 'Drill')
        $drillResultPercentage = null;
        if (isset($markingTotalWtInfo[2]['total_weight']) && isset($eventWtInfo[2]['total_weight'])) {
            $drillResultPercentage = Helper::numberformat ($markingTotalWtInfo[2]['total_weight'] * 100 / $eventWtInfo[2]['total_weight']);
        }
       //End: Drill Exam Result Percentage

        // Firing Small Arms
        //for course report parameter id=3 ('3' => 'Firing (Small Arms)')

        $firingSmallArmsResultPercentage = null;
        if (isset($markingTotalWtInfo[3]['total_weight']) && isset($eventWtInfo[3]['total_weight'])) {
            $firingSmallArmsResultPercentage = Helper::numberformat ($markingTotalWtInfo[3]['total_weight'] * 100 / $eventWtInfo[3]['total_weight']);       
        }
       //End Firing Small Arms Result Percentage

        // grenade Firing Result percentage
         //for course report parameter id=4
        $grenadeFiringResultPercentage = null;
        if (isset($markingTotalWtInfo[4]['total_weight']) && isset($eventWtInfo[4]['total_weight'])) {
            $grenadeFiringResultPercentage =Helper::numberformat($markingTotalWtInfo[4]['total_weight'] * 100 / $eventWtInfo[4]['total_weight']);
        }
        //End Grenade Firing Result Percentage


        //----Assault Course Result Percentage
        
        $assaultCourseResultPercentage =null;
        if (isset($markingTotalWtInfo[5]['total_weight']) && isset($eventWtInfo[5]['total_weight'])) {
            $assaultCourseResultPercentage = Helper::numberformat($markingTotalWtInfo[5]['total_weight'] * 100 / $eventWtInfo[5]['total_weight']);
           
        }
        //---End Assault Course Result Percentage
        
        //Bayonet Fighting
    
        // $bayonetFighting = $markingTotalWtInfo['total_weight'][6] * 100 / $eventWtInfo['total_weight'][6];


        //---- BMR Written Exam Percentage
        $bmrWrittenPercentage = null;
        if (isset($markingTotalWtInfo[7]['total_weight']) && isset($eventWtInfo[7]['total_weight'])) {
            $bmrWrittenPercentage = Helper::numberformat($markingTotalWtInfo[7]['total_weight'] * 100 / $eventWtInfo[7]['total_weight']);
        }
        //---End BMR Written Exam Percentage


        //---- BMR Practical Exam Percentage
        $bmrPracticalPercentage = null;
        if (isset($markingTotalWtInfo[8]['total_weight']) && isset($eventWtInfo[8]['total_weight'])) {
            $bmrPracticalPercentage = Helper::numberformat($markingTotalWtInfo[8]['total_weight'] * 100 / $eventWtInfo[8]['total_weight']);
        }

       //---End BMR Practical Exam Percentage
       


          
        //---- GMT Written Exam Percentage
        $gmtWrittenPercentage = null;
        if (isset($markingTotalWtInfo[10]['total_weight']) && isset($eventWtInfo[10]['total_weight'])) {
            $gmtWrittenPercentage = Helper::numberformat($markingTotalWtInfo[10]['total_weight'] * 100 / $eventWtInfo[10]['total_weight']);
           
        }
        //---End GMT Written Exam Percentage

        //---- GMT Practical Exam Percentage
        $gmtPracticalPercentage = null;
        if (isset($markingTotalWtInfo[11]['total_weight']) && isset($eventWtInfo[11]['total_weight'])) {
            $gmtPracticalPercentage = Helper::numberformat($markingTotalWtInfo[11]['total_weight'] * 100 / $eventWtInfo[11]['total_weight']);
        }
        //----End GMT Practical Exam Percentage

        #endregion Course Parameter Result Percentage

        #region Calculation All recruits Achieved Weight

        // Start All Event Total Weight And marking total Weight
        $allEventWtInfo = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                        ->join('subject', 'subject.id', 'event_wt_distr.subject_id')
                                        ->distinct('event_wt_distr.subject_id')
                                        ->where('event_wt_distr.batch_id', $recruitInfo->batch_id)
                                        ->select('event_wt_distr.batch_id', 'event_wt_distr.event_id', 'event_wt_distr.weight')
                                        ->get();

        $allEventTotalWtArr = [];
        if ($allEventWtInfo->isNotEmpty()) {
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

        $RectArr = Recruit::where('batch_id', $recruitInfo->batch_id)->pluck('id');



        // Final Exam Result
        $finalExamWtInfo = Marking::where('marking.batch_id', $recruitInfo->batch_id)
                                    ->groupBy('marking.recruit_id')
                                    ->select(DB::raw('sum(marking.weight) as total_weight'), 'marking.recruit_id')
                                    ->get()->keyBy('recruit_id');

      
        #region calculating recruit position
        
        $recruitPositionArr = ModifyRctPosition::where('batch_id',$recruitInfo->batch_id) //get position from modified recruit position table if exist
                                                ->pluck('actual_position','rect_id')
                                                ->whenEmpty(function($collection)use($recruitInfo){  //when data not found from modify_rect_position table we will calculate position from all marking table
                          
                            //sum recruit total weight form all marking table
                            $recruitsTotalWeight = Marking::where('batch_id', $recruitInfo->batch_id)
                                                            ->selectRaw('recruit_id, SUM(weight) AS total_weight')
                                                            ->groupBy('recruit_id')
                                                            ->unionAll(
                                                            CharacterAssessmentMarking::where('batch_id', $recruitInfo->batch_id)
                                                                                        ->selectRaw('recruit_id, SUM(weight) AS total_weight')
                                                                                        ->groupBy('recruit_id')
                                                            )
                                                            ->unionAll(
                                                                ObservationMarking::where('batch_id', $recruitInfo->batch_id)
                                                                                        ->selectRaw('recruit_id, SUM(weight) AS total_weight')
                                                                                        ->groupBy('recruit_id')
                                                            );

                            //get position from total weight in descending order by mysql dense_rank() function. 
                            $positionArr = DB::query()->fromSub($recruitsTotalWeight, 'table')
                                                                ->selectRaw('recruit_id, dense_rank() over (order by total_weight desc) as position')
                                                                ->pluck('position','recruit_id');
                                                                    
                                                  return $positionArr;

                                            });

        $rectPosition =  $recruitPositionArr[$recruitId];                                   

        #endregion calculating recruit position 
       
        /*Calculating Total Recruit */
        $totalRect = Recruit::where('batch_id', $recruitInfo->batch_id)->count();
       
         #region Getting Recruit Skill 
        $rectSkill = SpecialSkill::join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
                                    ->where('rec_special_skill.recruit_id', $recruitInfo->id)
                                    ->orderBy('rec_skill.order', 'asc')
                                    ->select('rec_skill.name as skill')
                                    ->get();
   
        #endregion Recruit Skill 
    
        return $targetArr = [
            'physicalFitnessResultPercentage' => $physicalFitnessResultPercentage, 'drillResultPercentage' => $drillResultPercentage, 'firingSmallArmsResultPercentage' => $firingSmallArmsResultPercentage,
            'grenadeFiringResultPercentage' => $grenadeFiringResultPercentage, 'assaultCourseResultPercentage' => $assaultCourseResultPercentage, 'bmrWrittenPercentage' => $bmrWrittenPercentage,
            'bmrPracticalPercentage' => $bmrPracticalPercentage,'gmtWrittenPercentage' => $gmtWrittenPercentage,'gmtPracticalPercentage' => $gmtPracticalPercentage,    'finalResultPercentage' => '', 
             'rectPosition'=>$rectPosition,'totalRect' => $totalRect, 'rectSkill' => $rectSkill,
        ];

    }
    public function loadRecruitName(Request $request)
    {
        $query = "%" . $request->search_keyword . "%";
        $nameArr = Recruit::select('full_name', 'id')
                            ->where('status', '1')
                            ->where('full_name', 'like', $query)
                            ->orderBy('id', 'asc')
                            ->get();


        $view = view('report.courseReport.showName', compact('nameArr'))->render();
        return response()->json(['html' => $view]);
    }


    public function docxDownload(Request $request, $id)
    {

        $batchList = Batch::where('status', '!=', '0')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')->toArray();

        $characterValueArr = $this->characterValueArr;
        $upperCaseAlpArr = $this->upperCaseAlpArr;

        $drillArr = $this->drillArr;

        $recruitInfo = Recruit::find($id);
          
        $recruitTradeInfo = RecruitToTrade::join('trades', 'trades.id', '=', 'recruit_to_trade.trade_id')
                                            ->where('recruit_to_trade.recruit_id', $recruitInfo->id)
                                            ->select('trades.name')
                                            ->first();

        $recruitUnitInfo = RecruitToUnit::join('units', 'units.id', '=', 'recruit_to_unit.unit_id')
                                        ->where('recruit_to_unit.recruit_id', $recruitInfo->id)
                                        ->select('units.name')
                                        ->first();



        $batchDuration = Batch::where('id', $recruitInfo->batch_id)->first();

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

        //Generate course report info
      
        $courseReportInfo = CourseReport::where('recruit_id', $recruitInfo->id)->first();

        $targetArr = json_decode($courseReportInfo->report_obj);

    
       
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
        $footer->addText('RESTRICTED', 'rHFStyle', 'pHFStyle');
        $footer->addPreserveText('{PAGE}', 'rHFStyle', 'pHFStyle');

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

        #region recruit basic info
        $tableStyle = array('borderSize' => 4, 'borderColor' => 'c3c3c3', 'cellMargin' => 0, 'alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER, 'cellSpacing' => 0);
        $tableFirstRowStyle = array('borderBottomSize' => 6, 'borderBottomColor' => 'c3c3c3', 'bgColor' => 'ffffff');
        $cellVCentered = array('valign' => 'center');
        $tableFontStyle = array('bold' => true);
        $cellColSpan1 = array('gridSpan' => 5, 'valign' => 'center');
        $cellHCentered = array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER);
        $cellRowSpan = array('vMerge' => 'restart', 'valign' => 'center', 'bgColor' => 'FFFFFF');
        $cellRowContinue = array('vMerge' => 'continue');
        //End of table style

        if (!empty($recruitInfo->final_army_no)) {
            $recruitNo = __('label.ARMY_NO') . ': ' . $recruitInfo->final_army_no;
           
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

        #endregion recruit basic info

        #region Physical Fitness 
        $unCheck = '&#9634;';
        $check = '&#9745;';

        $test = !empty($check) ? $check : $unCheck;
        $space2 = '&#032;&#032;&#032;&#032;';
        $space4 = '&#032;&#032;';
        $section->addText(''); //null space
        $html2 = "<p><b>1.$space2<u>" . __('label.PHYSICAL_FITNESS') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";


        if (!isset($targetArr->pt->val)) {
           
            $html2 .= "<span>".__('label.N_A')."</span></p>";
        } else {
            if (isset($targetArr->pt->val) && ($targetArr->pt->val == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->pt->val) && ($targetArr->pt->val == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->pt->val) && ($targetArr->pt->val == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }
        $ptRemarks = !empty($targetArr->pt->remark) ? $targetArr->pt->remark . '.' : __('label.N_A');
        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.REMARKS_TITLE_ONE') . ": </b>" . $ptRemarks . "<br></br></p>";

        #endregion Physical Fitness 

        #region Drill Exam
        $sl = 1;
        $html2 .= "<p><b>2.$space2<u>" . __('label.DRILL') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";

        if (!isset($targetArr->drill->val)) {
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";
        } else {
            if (isset($targetArr->drill->val) && ($targetArr->drill->val == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->drill->val) && ($targetArr->drill->val == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->drill->val) && ($targetArr->drill->val == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.REMARKS_IF_ANY') . ": </b></p>";

        if (isset($targetArr->drill->remarks)) {
            $i = 0;
            foreach ($targetArr->drill->remarks as $item) {
                if (!empty($item)) {
                    $html2 .= "<p>$space1<span>" .++$i . ".</span>$space1$drillArr[$item].</p>";
                }
            }
        } else {
            $html2 .= "<p>$space1<span>" . __('label.N_A') . "</span></p>";
        }


        // $value =  isset($targetArr->drill->remarks )? $drillArr[$targetArr->drill->remarks ]. (isset($targetArr->drill->text)? " : {$targetArr->drill->text} " :'')  : __('label.N_A');
        // $html2 .= "<p>$space1 $space1" . $value . "</p>";
        

        #endregion Drill Exam 

        #region Firing 
        $html2 .= "<br></br><p><b>3.$space2<u>" . __('label.FIRING') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.SMALL_ARMS') . ".</b></p>";
        $html2 .= "<p>$space1 $space1 <span>(1) </span><b>" . __('label.STANDARD') . ": </b>";

        if ((!isset($targetArr->firing->small_val))) {
            $NA =__('label.N_A');
            $html2 .= "<span>$NA</span></p>";
        } else {
            if (isset($targetArr->firing->small_val) && ($targetArr->firing->small_val == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->firing->small_val) && ($targetArr->firing->small_val == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->firing->small_val) && ($targetArr->firing->small_val == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $firingRemarks = !empty($targetArr->firing->small_remarks) ? $targetArr->firing->small_remarks . '.' : __('label.N_A');
        $html2 .= "<p>$space1 $space1 <span>(2) </span><b>" . __('label.REMARKS_IF_ANY') . ": </b>$firingRemarks</p>";

        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.GRENADE') . ".</b></p>";
        $html2 .= "<p>$space1 $space1 <span>(1) </span><b>" . __('label.STANDARD') . ": </b>";

        if  (empty($recruitDataArr['grenadeFiringResultPercentage'])) {
            $NA =__('label.N_A');
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ( isset($targetArr->firing->grenade_val) && ($targetArr->firing->grenade_val == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ( isset($targetArr->firing->grenade_val) && ($targetArr->firing->grenade_val == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if ( isset($targetArr->firing->grenade_val) && ($targetArr->firing->grenade_val == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $grenadeRemarks = !empty($targetArr->firing->grenade_remarks) ? $targetArr->firing->grenade_remarks . '.' : __('label.N_A');
        $html2 .= "<p>$space1 $space1 <span>(2) </span><b>" . __('label.REMARKS_IF_ANY') . ": </b>$grenadeRemarks<br></br></p>";
 
       #endregion Firing 

        #region Assault Course
        $html2 .= "<p><b>4.$space2<u>" . __('label.ASSAULT_COURSE') . ".</u></b></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";

        if (!isset($targetArr->assault->val)) {
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";
        } else {
            if (isset($targetArr->assault->val) && ($targetArr->assault->val == '1') ) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->assault->val) && ($targetArr->assault->val == '2') ) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->assault->val) && ($targetArr->assault->val == '3') ) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

        $assaultRemarks = !empty($targetArr->assault->remarks) ? $targetArr->assault->remarks . '.' : __('label.N_A');
        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.REMARKS_TITLE_FOUR') . ": </b>$assaultRemarks<br></br></p>";
        #endregion Assault Course

        #region Beyonet Fighting 
        $html2 .= "<p><b>5.$space2<u>" . __('label.BAYONET_FIGHTING') . ".</u></b></p>";

        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.STANDARD') . ": </b>";

        if (!isset($targetArr->beyonet_fighting->val)) {
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";
        } else {
            if ( isset($targetArr->beyonet_fighting->val) && ($targetArr->beyonet_fighting->val == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->assault->val) && ($targetArr->assault->val == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            } else if (isset($targetArr->assault->val) && ($targetArr->assault->val == '3'))  {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT') . "</p>";
            }
        }

  
        #endregion Beyonet Fighting 

         #region BMR (MAP Reading)
         $html2 .= "<p><b>6.$space2<u>" . __('label.MAP_STRUCTURE') . ".</u></b></p>";
    
        if((!isset($targetArr->bmr->written))){
            $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.WRITTEN') . ": </b>";
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";

            // $string = "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            // $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), $targetArr->bmr->practical , __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrWrittenPercentage']], $string);
        } else{
            $string = isset($targetArr->bmr->written) && ($targetArr->bmr->written == '1')? "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrWrittenPercentage']], $string);
        }
        if(!isset($targetArr->bmr->practical)){

            $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.PRACTICAL') . ": </b>";
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";
            // $string = "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            // $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), $recruitDataArr['bmrPracticalResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrPracticalPercentage']], $string);
        } else{
            $string =  isset($targetArr->bmr->practical) && ($targetArr->bmr->practical == '1') ? "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['bmrPracticalPercentage']], $string);
        }
        $string = "<p>$space1<span>C.</span>$space1<b>:label_REMARKS: </b>$space2:remarks</p>";
        $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.REMARKS_IF_ANY'), $targetArr->bmr->remarks], $string);

        // $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.WRITTEN') . ": </b>" . $recruitDataArr['bmrWrittenResult'] . ".</p>";
        // $mapBmrPercent = !empty($recruitDataArr['mapReadingBmrPercent']) ? helper::numberformat($recruitDataArr['mapReadingBmrPercent']) : 0;
        // $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.OBTAINED_NUMBER') . ": </b>$mapBmrPercent" . __('label.PARCENTAGE') . ".</p>";
        // $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.POSITION') . ": </b>" . $recruitDataArr['bmrRecruitPosition'] . ".<br></br></p>";
         
        #endregion BMR

        #region Boxing 
        $space3 = '&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;&#032;';
        $html2 .= "<p><b>7.$space2<u>" . __('label.BOXING_KARATE') . ".</u></b></p>";
        //        $physicalStatus = !empty($recruitDataArr['boxingInfo']->physical_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->physical_id) : __('label.N_A');
        //        $mentalStatus = !empty($recruitDataArr['boxingInfo']->mental_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->mental_id) : __('label.N_A');
        //        $state = !empty($recruitDataArr['boxingInfo']->state_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->state_id, 'state') : __('label.N_A');
        //        $overAllStandard = !empty($recruitDataArr['boxingInfo']->overall_std_id) ? Helper::boxingValue($recruitDataArr['boxingInfo']->overall_std_id) : __('label.N_A');
        //        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.PHYSICAL_FITNESS') . ": </b>$physicalStatus.$space3 <span>B.</span>$space1<b>" . __('label.MENTAL_COURAGE') . ": </b>$mentalStatus. </p>";
        //        $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.STATE') . ": </b>$state.$space3 <span>D.</span>$space1<b>" . __('label.OVERALL_STANDARD') . ": </b>$overAllStandard. <br></br></p>";
        $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.PHYSICAL_FITNESS') . ": </b>";

        if (!isset($targetArr->boxing->physical_fitness)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if (isset($targetArr->boxing->physical_fitness) && ($targetArr->boxing->physical_fitness == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if (isset($targetArr->boxing->physical_fitness) && ($targetArr->boxing->physical_fitness == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if (isset($targetArr->boxing->physical_fitness) && ($targetArr->boxing->physical_fitness == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT');
            }
        }
        $html2 .= "</p>";

        $html2 .= "<p>$space1 <span>B.</span>$space1<b>" . __('label.MENTAL_COURAGE') . ": </b>";

        if (!isset($targetArr->boxing->mental_courage)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ( isset($targetArr->boxing->mental_courage) && ($targetArr->boxing->mental_courage == '1') ) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if (isset($targetArr->boxing->mental_courage) && ($targetArr->boxing->mental_courage == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if (isset($targetArr->boxing->mental_courage) && ($targetArr->boxing->mental_courage == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT');
            }
        }

        $html2 .= "</p>";
        $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.RESULT') . ": </b>";
        if (!isset($targetArr->boxing->result)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ( isset($targetArr->boxing->result) && ($targetArr->boxing->result == '1') ) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.WINNER') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.VANQUISHED');
            } else if (isset($targetArr->boxing->result) && ($targetArr->boxing->result == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.WINNER') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.VANQUISHED');
            }
        
        }
        $html2 .= "</p>";
        $html2 .= "<p>$space1 <span>D.</span>$space1<b>" . __('label.OVERALL_STANDARD') . ": </b>";

        if (!isset($targetArr->boxing->overall_standard)) {
            $html2 .= "<span>" . __('label.N_A') . "</span>";
        } else {
            if ( isset($targetArr->boxing->overall_standard) && ($targetArr->boxing->overall_standard == '1')) {
                $html2 .= "<span style='font-size: 16px;'>$check</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if (isset($targetArr->boxing->overall_standard) && ($targetArr->boxing->overall_standard == '2')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$check</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.NEED_DEVELOPMENT');
            } else if (isset($targetArr->boxing->overall_standard) && ($targetArr->boxing->overall_standard == '3')) {
                $html2 .= "<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.GOOD') . "$space4<b>&#824;</b>$space4<span style='font-size: 16px;'>$unCheck</span>$space4" . __('label.SATISFACTORY') . "$space4<b>&#824;</b>$space4"
                    . "<span style='font-size: 16px;'>$check</span>$space4" . __('label.NEED_DEVELOPMENT');
            }
        }

        $html2 .= "<br></br></p>";

        #endregion Boxing

        #region General Military Training
        $html2 .= "<p><b>8.$space2<u>" . __('label.GENERAL_MILITARY_TRAINING') . ".</u></b></p>";
        // dd($recruitDataArr);
        if(!isset($targetArr->gmt->written)){
            $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.WRITTEN') . ": </b>";
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";
            // $string = "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2 :result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            // $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), $recruitDataArr['gmtWrittenResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtWrittenPercentage']], $string);
        } else{
            $string =  isset($targetArr->gmt->written) && ($targetArr->gmt->written == '1') ? "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>A.</span>$space1<b>:label_WRITTEN: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.WRITTEN'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtWrittenPercentage']], $string);
        }
        if(!isset($targetArr->gmt->practical)){
            $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.PRACTICAL') . ": </b>";
            $NA = __('label.N_A');
            $html2 .= "<span>$NA</span></p>";
            // $string = "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2 :result $space2 :label_OBTAINED_NUMBER: :marks </p>";
            // $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), $recruitDataArr['gmtPracticalResult'], __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtPracticalPercentage']], $string);
        } else{
            $string = isset($targetArr->gmt->practical) && ($targetArr->gmt->practical == '1') ? "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $check $space2 :label_FAIL $unCheck $space2 :label_OBTAINED_NUMBER: :marks </p>"
                                                                : "<p>$space1<span>B.</span>$space1<b>:label_PRACTICAL: </b>$space2:label_PASS $unCheck $space2 :label_FAIL $check $space2 :label_OBTAINED_NUMBER: :marks </p>";
            $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.PRACTICAL'), __('label.PASS'), __('label.FAIL'), __('label.OBTAINED_NUMBER'), $recruitDataArr['gmtPracticalPercentage']], $string);
        }
        $string = "<p>$space1<span>C.</span>$space1<b>:label_REMARKS: </b>$space2:remarks</p>";
        $html2 .= preg_replace_array('/:[a-zA-Z_]+/', [ __('label.REMARKS_IF_ANY'), $targetArr->gmt->remarks], $string);
        // $html2 .= "<p>$space1 <span>A.</span>$space1<b>" . __('label.RESULT') . ": </b>" . Helper::mapReadingBmrGrade($recruitDataArr['finalResultParcentage']) . ".$space3$space3 <span>B.</span>$space1<b>" . __('label.OBTAINED_NUMBER') . ": </b>" . Helper::numberFormat($recruitDataArr['finalResultParcentage']) . __('label.PARCENTAGE') . ".</p>";

        // $finalResultRemarks = !empty($targetArr->final_result->val_4) ? $targetArr->final_result->val_4 . '.' : __('label.N_A');
        // $html2 .= "<p>$space1 <span>C.</span>$space1<b>" . __('label.REMARKS_TITLE_FIVE') . ": </b>$finalResultRemarks<br></br></p>";
       
        #endregion General Military Training

        #region  Academic Result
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
        #endregion Academic Result

        #region Character Observation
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
            if ($targetArr->character->loyalty == $key) {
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
            if ($targetArr->character->honesty == $key) {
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
            if ($targetArr->character->discipline == $key) {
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
            if ($targetArr->character->reliability == $key) {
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
            if ($targetArr->character->spontaneity == $key) {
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
            if ($targetArr->character->co_operation == $key) {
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

        #endregion Character Observation

        #region Sports and others Expertness.
        $html5 = "<br></br><p><b>11.$space2<u>" . __('label.SPORTS_EXPERTNESS') . ".</u></b></p>";
        if (!$recruitDataArr['rectSkill']->isEmpty()) {
            $i = 0;
            foreach ($recruitDataArr['rectSkill'] as $item) {
                $html5 .= "<p>$space1<span>" . $upperCaseAlpArr[$i++] . ".</span>$space1$item->skill.</p>";
            }
        } else {
            $html5 .= "<p>$space1<span>" . __('label.N_A') . "</span></p>";
        }

        #endregion Sports and others Expertness.

        #region Significant Special Individualism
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

        #endregion  Significant Special Individualism

        #region Final Result.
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
        #endregion Final Result
        
       #region Signature
        $html6 = "<br></br><br></br><p>$space1 ____________ $space1$space1$space1$space1$space1 $space1 $space1$space1$space1$space1$space1$space1$space1 _____________</p>";
        $html6 .= "<p>"."$space1$space1$space1". __('label.OIC_COY') . " $space1$space1$space1$space1$space1$space1$space1$space1$space1$space1$space1$space1$space1$space1 " . __('label.HEAD_TEACHER') . "</p>";


        $html6 .= "<br></br><p>$space1 ". __('label.DATE') . ": <sub>_______________</sub> $space1$space1$space1$space1$space1$space1$space1$space1$space1$space1$space1 " . __('label.DATE') . ": <sub>_______________</sub> </p>";
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html6);  //output code
        #endregion Signature
      
       // Saving the document as OOXML file...
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');

        try {
            $objWriter->save(storage_path('course-report.docx'));
        } catch (Exception $e) {
        }
        return response()->download(storage_path('course-report.docx'));
    }
}
