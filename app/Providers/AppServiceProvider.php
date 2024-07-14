<?php

namespace App\Providers;

use App\Models\BonusPenaltyConfiguration;
use App\Models\TrainingCell;
use Illuminate\Support\ServiceProvider;
use App\Models\TrainingYear;
use App\Models\Slider;
use App\Models\RecruitBatch;
use App\Models\PlCmdrToPlatoon;
use App\Models\Recruit;
use App\Models\RctState;
use Illuminate\Pagination\Paginator;
use DB;
use Auth;
use Route;

class AppServiceProvider extends ServiceProvider {

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot() {

        Paginator::useBootstrap();

        view()->composer('*', function ($view) {

            if (Auth::check()) {

                // $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

                $query = TrainingCell::join('executor_to_cell', 'executor_to_cell.cell_id', 'training_cell.id');
                if (Auth::user()->group_id == '8') {
                    $query =  $query->where('executor_to_cell.cell_oic_id', Auth::user()->id);
                } else if ( Auth::user()->group_id == '11') {
                    $query =  $query->where('executor_to_cell.cell_clk_id', Auth::user()->id);
                }
                $assignedCellClkOicInfo = $query->select('training_cell.name', 'training_cell.id')->first();

                $assignedCmdrInfo = Auth::user()->id;


                // dd($assignedCmdrInfo);
                $sliderArr = Slider::where('status', '1')
                        ->orderBy('order', 'asc')
                        ->select('*')
                        ->get();
                // Get Slider :: END
                $currentControllerFunction = Route::currentRouteAction();
                $controllerName = $currentCont = '';
                if (!empty($currentControllerFunction[1])) {
                    $currentCont = preg_match('/([a-z]*)@/i', request()->route()->getActionName(), $currentControllerFunction);
                    $controllerName = str_replace('controller', '', strtolower($currentControllerFunction[1]));
                }


                //************************** top nav bar circle Total Planned Strength DATA *********
                //*******Total recruit & today absent on parade Recruit data *******  User Wise *****
                //****** active training year wise batch wise all center *******
                $activeTrainingYear = TrainingYear::where('status', '1')
                                ->select('id')->first();
                $recruitPlanned = 0;
                if (!empty($activeTrainingYear)) {
                    //all batch recruit planned active training year wise
                    $recruitPlanned = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id');
                    if (!empty(Auth::user()->center_id)) {
                        $recruitPlanned = $recruitPlanned->where('center_to_batch.center_id', Auth::user()->center_id);
                    }
                    $recruitPlanned = $recruitPlanned->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                            ->sum('planned_rect');

                    // Total Recruit Count
                    $recruitJoint = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id');
                    if (!empty(Auth::user()->center_id)) {
                        $recruitJoint = $recruitJoint->where('recruit.center_id', Auth::user()->center_id);
                    }
                    $recruitJoint = $recruitJoint->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                            ->count();


                    $recruitCurrent = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id');
                    if (!empty(Auth::user()->center_id)) {
                        $recruitCurrent = $recruitCurrent->where('recruit.center_id', Auth::user()->center_id);
                    }
                    $recruitCurrent = $recruitCurrent->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                            ->where('recruit.drop_status', '0')
                            ->count();
                }
                // all center & all batches on-parade & absent :: Today Date
                $today = date('Y-m-d');
                $getRctStateDetails = RctState::where('state_date', $today);
                if (!empty(Auth::user()->center_id)) {
                    $getRctStateDetails = $getRctStateDetails->where('center_id', Auth::user()->center_id);
                }
                $getRctStateDetails = $getRctStateDetails->select('rct_state.*')->get();



                $RctStateinfoArr = [];
                foreach ($getRctStateDetails as $value) {
                    $RctStateinfoArr[] = json_decode($value->info, true);
                }

                // dd($RctStateinfoArr);


                $onParadeArr =  $ppgfArr= $absentArr = $otherAbsentArr = [];
                $onParadeCount =$ppgfCount= $absentcount = 0;
                foreach ($RctStateinfoArr as $val) {

                    // dump($val);
                    foreach ($val as $recruitId => $paradeState) {
                        // dump($paradeState);
                        foreach ($paradeState as $state => $item) {

                            if ($item == 1) {
                                $onParadeArr[] = $item;
                                $onParadeCount = count($onParadeArr);
                            }else if($item == 3){
                                $ppgfArr[] = $item;
                                $ppgfCount = count($ppgfArr);
                            } else {
                                // $otherAbsentArr[$item] = $recruitId;
                                $absentArr[] = $item;
                                // array_filter($absentArr, fn($value)=> isset($value));
                                $absentcount = count(array_filter($absentArr, fn($value)=> isset($value)));
                            }
                        }
                    }
                }

                // dd($RctStateinfoArr, $onParadeArr, $absentArr, $otherAbsentArr);

                if (empty($recruitPlanned)) {
                    $recruitJoint = 0;
                    $recruitCurrent = 0;
                    $onParadeCount = 0;
                    $ppgfCount = 0;
                    $absentcount = 0;
                }

                //**************Endof Top nav bar data **********

                // for side bar menu

                $bonusPenaltyConfigurationOpt = BonusPenaltyConfiguration::where('status',1)->pluck('id')->first();

                //end of side bar menu data

                $view->with(['assignedCmdrInfo' => $assignedCmdrInfo, 'sliderArr' => $sliderArr
                    , 'controllerName' => $controllerName, 'recruitPlanned' => $recruitPlanned
                    , 'recruitJoint' => $recruitJoint,'recruitCurrent'=>$recruitCurrent,
                     'onParadeCount' => $onParadeCount,'ppgfCount'=>$ppgfCount, 'absentcount' => $absentcount,
                     'bonusPenaltyConfigurationOpt'=>$bonusPenaltyConfigurationOpt, 'assignedCellClkOicInfo'=> $assignedCellClkOicInfo]);
            }
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {
        //
    }

}
