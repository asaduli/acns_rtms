<?php
namespace App\Http\Controllers;

use Auth;

use Response;
use PDF;

use Illuminate\Http\Request;

class ManualController extends Controller
{
    public function softwareManual(Request $request)
    {
        $manualArr = [
            '1' => 'Comdt',
            '3' => 'SuperAdmin',
            '4' => 'TrgCellOic',
            '6' => 'BnComdt',
            '7' => 'RecordObserver',
            '8' => 'CellOic',
            '10'=> 'TrgClerk',
            '11'=>'CellClerk',
            '12'=>'DyComdt',
            '13'=>'RecordObserver'
            ];

        $file = 'public/manual/' .$manualArr[Auth::user()->group_id].'-Manual-for-RTMS-Software-Version-V.1.1.pdf';

        if (file_exists($file)) {
            $content = file_get_contents($file);
            return Response::make($content, 200, array('content-type' => 'application/pdf'));
        } else {
            echo 'No PDF found';
        }
    }
}
