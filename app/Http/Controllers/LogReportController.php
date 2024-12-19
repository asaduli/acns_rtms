<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LogReportController extends Controller
{
    //

    public function index(Request $request){


        if($request->generate=='true'){

            $fromDate = $request->from_date;
            $toDate = $request->to_date;

            //generate report here.
            $preDate=null;
            $logData= ActivityLog::join('users','users.id','activity_log.causer_id')
                                    ->join('user_group','user_group.id','activity_log.causer_type_id')     
                                    -> where('log_type_id',1)
                                    ->whereBetween('log_date',[$fromDate,$toDate])
                                    ->select('users.full_name AS user_name','user_group.name As group_name','activity_log.*')
                                    ->latest('log_date')
                                    ->get()
                                    ->groupBy(['log_date'])
                                    ->transform(function($item, $key){
                                        return $item->keyBy('causer_id')->transform(fn($item1, $key1) => [ ...$item1->toArray(), 'info' => collect(json_decode($item1->info, true))->values() ]);
                                    })
                                    ->transform(function($item, $key){
                                        $GLOBALS['item'] = $item;
                                        return $item->transform(function($item1, $key1){
                                            $item1['info']->transform(function($item2, $key2) use($item1){
                                                if($key2 == 0){
                                                    $item2['user_span_count'] = $item1['info']->count();

                                                    if(is_null($GLOBALS['item']->pluck('info')->collapse()->value('date_span_count'))){
                                                        $item2['date_span_count'] = $GLOBALS['item']->pluck('info')->collapse()->count();
                                                    }
                                                }

                                                $item2['login_datetime']= !empty( $item2['login_datetime'])? Carbon::parse($item2['login_datetime']):'' ;
                                                $item2['logout_datetime']= !empty( $item2['logout_datetime'])? Carbon::parse($item2['logout_datetime']):'' ;

                                                // blank($item2['login_datetime']) ? null : \Carbon\Carbon::parse($item2['login_datetime']);
                                                // blank($item2['logout_datetime']) ? null : \Carbon\Carbon::parse($item2['logout_datetime']);
                                                return $item2;
                                            });

                                            return $item1;
                                        });

                                    });
                             
                                    // ->map(function($item,$date) use(&$preDate){     
                                    //         // $rowSpanCount= $item->sum(function($userData) {
                                    //         //     $infoData = json_decode($userData->info, true);
                                    //         //     return count($infoData);
                                    //         // });

                                    //         return $item;
                                    //         // dump($item, $item->count());
                                    //         // return $item->transform(function($value1,$index) use($rowSpanCount,&$preDate,$date){
                                    //         //     $infoData = collect(json_decode($value1->info, true))
                                    //         //                 ->values()
                                    //         //                 ->pipe(function($collection)use(&$preDate,$rowSpanCount,$date){
                                    //         //                        return $collection->transform(function($valueA,$indexA) use(&$preDate,$rowSpanCount,$collection,$date){
                                    //         //                                                     if($indexA==0){
                                    //         //                                                         $valueA['userRawSpan'] =$collection->count() ;

                                    //         //                                                         if( $preDate!=$date ){
                                    //         //                                                             $valueA['dateRawSpan'] =$rowSpanCount;
                                    //         //                                                             $preDate=$date;
                                    //         //                                                         }
                                    //         //                                                     }
                                    //         //                                                     $valueA['login_datetime']= !empty( $valueA['login_datetime'])? \Carbon\Carbon::parse($valueA['login_datetime']):'' ;
                                    //         //                                                     $valueA['logout_datetime']= !empty( $valueA['logout_datetime'])? \Carbon\Carbon::parse($valueA['logout_datetime']):'' ;
                                    //         //                                                     return $valueA;
                                    //         //                                              });
                                    //         //                 });
                                                
                                    //         //     return['log_type_id'=>$value1->log_type_id,'group_name'=>$value1->causer_type_id,'causer_id'=>$value1->causer_id,'log_date'=>$value1->log_date,'info'=>$infoData];                     
                                    //         // });
                                    // })
                                  
                                    // dd($logData->toArray());

                                    // dd('stopped');

             if($request->view=='print'){
             return view('report.logReport.print.index',compact('logData'));
             }else if($request->view=='pdf'){
                $mpdf = new \Mpdf\Mpdf([
                    'mode' => 'utf-8',
                ]);
                $html = view('report.logReport.print.index',  compact('logData'))->render();
    
                $mpdf->defaultfooterfontsize=7;
                $mpdf->defaultfooterfontstyle='R';
                $mpdf->defaultfooterline = 0;
                $mpdf->setFooter('Page {PAGENO} of {nbpg}');
                $mpdf->AddPage();
    
                $mpdf->WriteHTML($html);
                $mpdf->OutputHttpDownload('Log_Report.pdf');
             }                      
       return view('report.logReport.index',compact('logData'));

                                    
        }

       

      return view('report.logReport.index');  
    }

    public function filter(Request $request)
    {

        $this->validate($request, [
            'from_date' => 'required|date',
             'to_date' => 'required|date|after:from_date'
        ]);

        return redirect('logReport?generate=true&from_date='.$request->from_date."&to_date=".$request->to_date);
    }
}
