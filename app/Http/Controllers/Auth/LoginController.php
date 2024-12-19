<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller {
    /*
      |--------------------------------------------------------------------------
      | Login Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles authenticating users for the application and
      | redirecting them to your home screen. The controller uses a trait
      | to conveniently provide its functionality to your applications.
      |
     */

use AuthenticatesUsers;

    //only override this function for adding condition status wise user can login 
    //directory main file where implements this credentials function LARAVEL 5.6 default : atms\vendor\laravel\framework\src\Illuminate\Foundation\Auth\AuthenticatesUsers.php
    protected function credentials(Request $request) {
        $data = $request->only($this->username(), 'password');
        $data['status'] = '1';
        return $data;
    }

    
    //user mail cange for username
    //directory main file where implements this credentials function LARAVEL 5.6 default : atms\vendor\laravel\framework\src\Illuminate\Foundation\Auth\AuthenticatesUsers.php
    public function username() {
        return 'username';
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    //protected $redirectTo = '/home';

    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('guest')->except('logout');
    }

    public function authenticated(Request $request) {

        $request->session()->put('paginatorCount', __('label.PAGINATION_COUNT'));
        $browser_ip = $request->ip();

        $logInfo = [];

        $uniqueId = uniqid();
        $request->session()->put('log_id', $uniqueId);
        $logInfo[$uniqueId]['browser_ip'] = $browser_ip;
        $logInfo[$uniqueId]['login_datetime'] = date('Y-m-d H:i:s');
        $logInfo[$uniqueId]['logout_datetime'] = '';

        $userLogInfo = ActivityLog::where(['causer_id' => Auth::user()->id,'log_date' => date('Y-m-d')]) ->where('log_type_id',1)->first();

        $preLogInfo=[];

        if (!empty($userLogInfo->info)) {
            $preLogInfo = json_decode($userLogInfo->info, true);
        }

        $mergedArray = array_merge($preLogInfo, $logInfo);

        $logInfoJson = json_encode($mergedArray);

       $updateOrInsert= ActivityLog::updateOrCreate(['causer_id' => Auth::user()->id,'causer_type_id'=>Auth::user()->group_id, 'log_date' => date('Y-m-d'),'log_type_id'=>1],['info' => $logInfoJson] );


    }

    public function logout(Request $request)
    {
        $userLogInfo = ActivityLog::where(['causer_id' => Auth::user()->id,'log_date' => date('Y-m-d')]) ->where('log_type_id',1)->first();

        $preLogInfo = !empty($userLogInfo->info) ? $userLogInfo->info : '';
        $preLogInfoArr = json_decode($preLogInfo, true);


        $logOutArr = [];

        if (!empty($preLogInfoArr)) {
            foreach ($preLogInfoArr as $key => $preLogInfo) {
                $logOutArr[$key]['browser_ip'] = $preLogInfo['browser_ip'];
                $logOutArr[$key]['login_datetime'] = $preLogInfo['login_datetime'];
                $logOutArr[$key]['logout_datetime']= $key == Session::get('log_id') ?date('Y-m-d H:i:s'):  $preLogInfo['logout_datetime'];
             
            }
        }
        if (!empty($logOutArr)) {
            $finalData = json_encode($logOutArr);
            $userLogInfo->log_date = date('Y-m-d');
            $userLogInfo->info = $finalData;
            $userLogInfo->save();
        }

        $this->guard()->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/');
    }

}
