<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class BonusPenaltyConfigurationController extends Controller
{
    //

    public function index(Request $request){

        $activeBonusPenaltyOption = BonusPenaltyConfiguration::where('status',1)->pluck('id')->first();

        return view('bonusPenaltyConfiguration.index')->with(compact('activeBonusPenaltyOption'));
    }
    public function radioActive (Request $request) {

        $BonusPenaltyInfo = BonusPenaltyConfiguration::where('id',$request->id)->first();

        if(!empty($BonusPenaltyInfo)){
            $update = BonusPenaltyConfiguration::where('id', $request->id)->update(['status' => '1']);

            $update1 = BonusPenaltyConfiguration::where('id', '!=', $request->id)
            ->update(['status' => '2']);

        }

        if ($update) {
            return Response::json(['success' => true, 'message' => $BonusPenaltyInfo->type . ' ' . __('label.HAS_BEEN_ACTIVATED')], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.TERM_COULD_NOT_BE_ACTIVATED')), 401);
        }
    }
}
