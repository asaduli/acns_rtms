<?php

namespace App\Http\Controllers;

use App\Models\DropStatus; //model class
use App\Models\DropCategory; //model class
use App\Models\Recruit; //model class
use App\Models\Batch; //model class
use Auth; //model class
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Models\Battery;
use App\Models\EduLevel;
use Helper;
use Illuminate\Support\Facades\DB;
use Redirect;
use Session;

class DropRecruitListController extends Controller
{

    public function __construct()
    {
        //
    }

    private $parentArr = [];

    public function index(Request $request)
    {



        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + Batch::where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();


        $batteryList =  array('0' => __('label.SELECT_BATTERY_OPT')) + Battery::where('battery.center_id', '1')
            ->pluck('battery.name', 'battery.id')->toArray();

        $dropCategoryList = array('0' => __('label.SELECT_DROPSTATUS_OPT')) + DropCategory::pluck('name', 'id')->toArray();

        $nameArr = Recruit::select('full_name')->orderBy('id', 'asc')->get();

        //passing param for custom function

        $qpArr = $request->all();

        $chestNo = '';
        if (!empty($request->chest_no)) {
            $chestNo = explode(',', $request->chest_no);
        }



        // $targetArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
        //                     ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
        //                     ->leftJoin('drop_status', 'drop_status.id', '=', 'recruit.drop_sts_id')
        //                     ->select('arms_service.code as arms_service_code', 'batches.name as batch_name'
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


        $rctEduLEvel = EduLevel::join('rec_division', 'rec_division.id', 'rec_edu_level.division')
            ->select('rec_edu_level.recruit_id', 'rec_edu_level.academic_level_id', 'rec_edu_level.result', 'rec_division.name')->get()
            ->groupBy(['recruit_id', 'academic_level_id'])
            ->map(function ($item) {
                return $item->map(function ($value, $educationLevelId) {
                    return $value->first()->only('result', 'name');
                });
            });

        $targetArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
            ->leftJoin('drop_logs', function ($join) {
                $join->on('drop_logs.recruit_id', '=', 'recruit.id')
                    ->join('drop_category', 'drop_category.id', 'drop_logs.drop_category_id');
            })
            ->leftJoin('recruit_to_squad', function ($join) {
                $join->on('recruit_to_squad.recruit_id', 'recruit.id')
                    ->join('squad', 'squad.id', 'recruit_to_squad.squad_id');
            })
            ->leftJoin('battery_to_squad', function ($join) {
                $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                    ->join('battery', 'battery.id', 'battery_to_squad.battery_id');
            })
            ->leftJoin('trades', 'trades.id', '=', 'recruit.trade_id')

            ->leftJoin('rec_fm_member', function ($join) {
                $join->on('rec_fm_member.recruit_id', 'recruit.id')
                    ->join('rec_relations_family', 'rec_relations_family.id', 'rec_fm_member.relation_family_id');
            })
            ->leftJoin('rec_address', function ($join) {
                $join->on('rec_address.recruit_id', 'recruit.id')
                    ->join('districts', 'districts.id', 'rec_address.permanent_district_id');
            })
            ->where('drop_logs.status', '2')
            ->distinct('recruit_to_squad.recruit_id')
            ->select(
                'recruit.recruit_no',
                'trades.name as trade_name',
                'squad.name as squad_name',
                'recruit.full_name',
                'rec_fm_member.name as fathers_name',
                'districts.name as district_name',
                DB::raw('CONCAT(recruit.height_feet, ".", recruit.height_inch, "\"") as height'),
                'drop_logs.remarks as remarks',
            )
            ->orderBy('recruit.army_no', 'asc')
            ->when($request->fil_search, function ($query, $searchText) {
                return $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
            })->when($request->fil_batch_id, function ($query, $batchId) {
                return $query->where('recruit.batch_id', '=', $batchId);
            })->when($request->battery_id, function ($query, $batteryId) {
                return $query->where('battery.id', $batteryId);
            })->when($request->category_id, function ($query, $categoryId) {
                return $query->where('drop_category.id', $categoryId);
            });

        if (isset($request->view)) {
            $targetArr = $targetArr->get();
        } else {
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
            return view('report.dropRecruitList.print.index')->with(compact(
                'qpArr',
                'request',
                'targetArr',
                'batchList',
                'nameArr',
                'dropCategoryList',
                'parentArr',
                'batteryList',
                'rctEduLEvel'
            ));
        } elseif ($request->view == 'pdf') {

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.dropRecruitList.print.index', compact(
                'qpArr',
                'request',
                'targetArr',
                'batchList',
                'batteryList',
                'nameArr',
                'dropCategoryList',
                'rctEduLEvel'
            ))->render();
            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('drop_recruit_list.pdf');

            // $pdf = Pdf::loadView('report.dropRecruitList.print.index', compact('qpArr', 'request', 'targetArr', 'batchList'
            //                         , 'armsServiceList', 'nameArr', 'dropCategoryList'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('drop_recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.dropRecruitList.print.index';
            $downLoadFileName = 'Drop_Recruit_List.xlsx';
            $data['request'] = $request;
            $data['targetArr'] = $targetArr;
            $data['batchList'] = $batchList;
            $data['dropCategoryList'] = $dropCategoryList;
            $data['batteryList'] = $batteryList;
            $data['rctEduLEvel'] = $rctEduLEvel;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        } else {
            return view('report.dropRecruitList.index')->with(compact(
                'qpArr',
                'request',
                'targetArr',
                'batchList',
                'nameArr',
                'dropCategoryList',
                'parentArr',
                'batteryList',
                'rctEduLEvel'
            ));
        }
    }

    public function findParentCategory($id = null)
    {
        $dataArr = DropCategory::find($id);
        $cateGoryArr = DropCategory::find($dataArr->parent_id);
        $this->parentArr[$id] = isset($this->parentArr[$id]) ? $this->parentArr[$id] : '';
        // $this->parentArr[$id] = $cateGoryArr['name'] . ' &raquo; ' . $dataArr['name'];
        $this->parentArr[$id] = isset($this->$cateGoryArr) ? $cateGoryArr['name'] . ' &raquo; ' . $dataArr['name'] : '';
        return true;
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search . '&fil_batch_id=' . $request->fil_batch_id . '&battery_id=' . $request->battery_id . '&category_id=' . $request->category_id;
        return Redirect::to('dropRecruitList?' . $url);
    }
}
