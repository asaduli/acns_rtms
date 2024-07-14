<?php

namespace App\Http\Controllers;

use App\Models\ArmsService;
use App\Models\DropStatus; //model class
use App\Models\DropCategory; //model class
use App\Models\Recruit; //model class
use App\Models\RecruitBatch; //model class
use Auth; //model class
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Models\Company;
use Helper;
use Redirect;
use Session;

class DropRecruitListController extends Controller {

    public function __construct() {
//
    }

    private $parentArr = [];

    public function index(Request $request) {
       

        
        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + RecruitBatch::where('status', '!=', '0')
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')->toArray();

        
        $companyList =  array('0' => __('label.SELECT_COMPANY_OPT')) + Company::where('company.center_id', '1')
                                                                     ->pluck('company.name', 'company.id')->toArray();                

        $dropStatusList = array('0' => __('label.SELECT_DROPSTATUS_OPT')) + DropStatus::pluck('name', 'id')->toArray();    

        $nameArr = Recruit::select('full_name')->where('recruit.drop_status', '1')->where('recruit.center_id', 1)->orderBy('id', 'asc')->get();

        //passing param for custom function

        $qpArr = $request->all();

        $chestNo = '';   
        if (!empty($request->chest_no)) {
            $chestNo = explode(',', $request->chest_no);
        }

        

        // $targetArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
        //                     ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
        //                     ->leftJoin('drop_status', 'drop_status.id', '=', 'recruit.drop_sts_id')
        //                     ->select('arms_service.code as arms_service_code', 'recruit_batch.name as batch_name'
        //                             , 'drop_status.name as drop_status_name'
        //                             , 'recruit.*')
        //                     ->where('recruit.drop_status', '1')
        //                     ->orderBy('recruit.id', 'asc');

        // //begin filtering
        // $searchText = $request->fil_search;

        // if (!empty($searchText)) {
        //     $targetArr->where(function ($query) use ($searchText) {
        //         $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
        //     });
        // }

        // if (!empty($request->fil_batch_id)) {
        //     $targetArr = $targetArr->where('recruit.batch_id', '=', $request->fil_batch_id);
        // }

        // if (!empty($request->fil_arms_svc_id)) {
        //     $targetArr = $targetArr->where('recruit.arms_svc_id', '=', $request->fil_arms_svc_id);
        // }

        // if (!empty($request->fil_drop_sts_id)) {
        //     $targetArr = $targetArr->where('recruit.drop_sts_id', '=', $request->fil_drop_sts_id);
        // }
        // //end filtering





        $targetArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->leftJoin('drop_status', 'drop_status.id', '=', 'recruit.drop_sts_id')
                            ->leftJoin('recruit_to_platoon',function($join){
                                $join->on('recruit_to_platoon.recruit_id','recruit.id')
                                ->join('platoon','platoon.id','recruit_to_platoon.platoon_id');
                            })
                            ->leftJoin('company_to_platoon', function ($join) {
                                $join->on('company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                ->join('company','company.id','company_to_platoon.company_id');
                                
                            })
                            ->where('recruit.drop_status', '1')
                            ->distinct('recruit_to_platoon.recruit_id')
                            ->select('arms_service.code as arms_service_code','drop_status.name as drop_status_name', 'recruit_batch.name as batch_name','recruit.*','company.name AS company','platoon.name As platoon')
                            ->orderBy('recruit.army_no', 'asc')
                            ->when($request->fil_search, function($query, $searchText ){
                                return $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
                            })->when($request->fil_batch_id, function($query, $batchId){
                                return $query->where('recruit.batch_id', '=', $batchId);
                            })->when($request->company_id, function($query, $companyId){
                                return $query->where('company.id', $companyId);
                            })->when($chestNo,function($query,$chestNo){
                                return $query->whereIn('recruit.army_no', $chestNo);
                            });
                  
             if(isset($request->view)){
                $targetArr = $targetArr->get();
             }else{
                $targetArr = $targetArr->paginate(Session::get('paginatorCount'));   
             }              
                                  
                 

        if (!$targetArr->isEmpty()) {
            foreach ($targetArr as $target) {

                if (!empty($target->drop_category_id)) {
                    //calling recursive function findParentCategory
                    $this->findParentCategory($target->drop_category_id);
                }
            }
        }
        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/user?page=' . $page);
        }
        $parentArr = $this->parentArr;

        if ($request->view == 'print') {
            return view('report.dropRecruitList.print.index')->with(compact('qpArr', 'request', 'targetArr', 'batchList'
                                    , 'nameArr', 'dropStatusList', 'parentArr','companyList'));
        } elseif ($request->view == 'pdf') {

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.dropRecruitList.print.index', compact('qpArr', 'request', 'targetArr', 'batchList','companyList'
            , 'nameArr', 'dropStatusList'))->render();
            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('drop_recruit_list.pdf');

            // $pdf = Pdf::loadView('report.dropRecruitList.print.index', compact('qpArr', 'request', 'targetArr', 'batchList'
            //                         , 'armsServiceList', 'nameArr', 'dropStatusList'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('drop_recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.dropRecruitList.print.index';
            $downLoadFileName = 'Drop_Recruit_List.xlsx';
            $data['request'] = $request;
            $data['targetArr'] = $targetArr;
            $data['batchList'] = $batchList;
            $data['dropStatusList'] = $dropStatusList;
            $data['companyList'] = $companyList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        } else {
            return view('report.dropRecruitList.index')->with(compact('qpArr', 'request', 'targetArr', 'batchList'
                                    , 'nameArr', 'dropStatusList', 'parentArr','companyList'));
        }
    }

    public function findParentCategory($id = null) {
        $dataArr = DropCategory::find($id);
        $cateGoryArr = DropCategory::find($dataArr->parent_id);
        $this->parentArr[$id] = isset($this->parentArr[$id]) ? $this->parentArr[$id] : '';
        // $this->parentArr[$id] = $cateGoryArr['name'] . ' &raquo; ' . $dataArr['name'];
        $this->parentArr[$id] = isset($this->$cateGoryArr) ? $cateGoryArr['name'] . ' &raquo; ' . $dataArr['name'] : '';
        return true;
    }

    public function filter(Request $request) {
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        $url = 'fil_search=' . $request->fil_search . '&fil_batch_id=' . $request->fil_batch_id .'&company_id='.$request->company_id.'&chest_no='.$chestNo. '&fil_drop_sts_id=' . $request->fil_drop_sts_id;
        return Redirect::to('dropRecruitList?' . $url);
    }
}
