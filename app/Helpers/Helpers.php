<?php

use App\Models\PostCode;
use App\Models\RecDivision;
use Illuminate\Support\Facades\DB;

class Helper
{

    //function for back same page after update,delete,cancel
    public static function queryPageStr($qpArr)
    {
        //link for same page after query
        $qpStr = '';
        if (!empty($qpArr)) {
            $qpStr .= '?';
            foreach ($qpArr as $key => $value) {
                if ($value != '') {
                    $qpStr .= $key . '=' . $value . '&';
                }
            }
            $qpStr = trim($qpStr, '&');
            return $qpStr;
        }
    }

    public static function printDate($date = '0000-00-00')
    {
        return date('d/m/Y', strtotime($date));
    }

    public static function printDateTime($date = '0000-00-00 00:00:00')
    {
        return date('d/m/y H:i', strtotime($date));
    }

    public static function getCourseTypeArr()
    {
        $courseTypeArr = ['1' => __('label.ARMY_COURSE'), '2' => __('label.CADET_COURSE'), '3' => __('label.RECRUIT_COURSE'), '4' => __('label.OTHER_COURSE')];
        return $courseTypeArr;
    }

    public static function getEventTypeArr()
    {
        $eventTypeArr = ['1' => __('label.EVENT'), '2' => __('label.CONSIDERATION')];
        return $eventTypeArr;
    }

    public static function getColor()
    {
        $colorArr = ['#ED7D31', '#4B77BE', '#689F38', '#F3C200', '#9A12B3', '#26C281', '#2F353B', '#C8D046', '#C49F47'];
        $holidayColorArr = ['#D91E18'];
        return $colorArr;
    }

    public static function getHolidayColor()
    {
        $holidayColorArr = ['#D91E18'];
        return $holidayColorArr;
    }

    //function for getOrderList
    public static function getOrderList($model = null, $operation = null, $parentId = null, $parentName = null)
    {

        /*
         * Operation :: 1 = Create, 2= Edit
         */
        $namespacedModel = '\\App\\Models\\' . $model;
        $targetArr = $namespacedModel::select(array(DB::raw('COUNT(id) as total')));
        if (!empty($parentId)) {
            $targetArr = $targetArr->where($parentName, $parentId);
        }
        $targetArr = $targetArr->first();
        $count = $targetArr->total;

        //in case of Create, always Increment the number of element in order
        //to accomodate new Data
        if ($operation == '1') {
            $count++;
        }
        return array_combine(range(1, $count), range(1, $count));
    }

    //function for Insert order
    public static function insertOrder($model = null, $order = null, $id = null, $parentId = null, $parentName = null)
    {
        $namespacedModel = '\\App\\Models\\' . $model;
        $namespacedModel::where('id', $id)->update(['order' => $order]);
        $target = $namespacedModel::where('id', '!=', $id)->where('order', '>=', $order);
        if (!empty($parentId)) {
            $target = $target->where($parentName, $parentId);
        }
        $target = $target->update(['order' => DB::raw('`order`+ 1')]);
    }

    // function for Update Order
    public static function updateOrder($model = null, $newOrder = null, $id = null, $presentOrder = null, $parentId = null, $parentName = null)
    {
        $namespacedModel = '\\App\\Models\\' . $model;
        $namespacedModel::where('id', $id)->update(['order' => $newOrder]);

        //condition for order range
        $target = $namespacedModel::where('id', '!=', $id);
        if (!empty($parentId)) {
            $target = $target->where($parentName, $parentId);
        }

        if ($presentOrder < $newOrder) {
            //$namespacedModel::where('id', '!=', $id)->where('order', '>=', $presentOrder)->where('order', '<=', $newOrder)->update(['order' => DB::raw('`order`- 1')]);
            $target = $target->where('order', '>=', $presentOrder)->where('order', '<=', $newOrder)->update(['order' => DB::raw('`order`- 1')]);
        } else {
            $target = $target->where('order', '>=', $newOrder)->where('order', '<=', $presentOrder)->update(['order' => DB::raw('`order`+ 1')]);
        }
    }

    public static function deleteOrder($model = null, $order = null, $parentId = null, $parentName = null)
    {
        $namespacedModel = '\\App\\Models\\' . $model;
        $target = $namespacedModel::where('order', '>=', $order);
        if (!empty($parentId)) {
            $target = $target->where($parentName, $parentId);
        }

        $target = $target->update(['order' => DB::raw('`order`- 1')]);
    }

    public static function getLastOrder($model = null, $operation = null, $parentId = null, $parentName = null)
    {

        /*
         * Operation :: 1 = Create, 2= Edit
         */
        $namespacedModel = 'App\\Models\\' . $model;
        $targetArr = $namespacedModel::select(array(DB::raw('COUNT(id) as total')));
        if (!empty($parentId)) {
            $targetArr = $targetArr->where($parentName, $parentId);
        }
        $targetArr = $targetArr->first();

        $count = $targetArr->total;

        //in case of Create, always Increment the number of element in order
        //to accomodate new Data
        if ($operation == '1') {
            $count++;
        }

        return $count;
    }

    // public static function generateCourseCode($genericNameId = null, $armsServiceNameId = null, $specificNameId = null, $serial = null)
    // {

    //     $courseCode = $genericName = $armsServiceName = $specificName = $courseInfo = '';

    //     if (!empty($genericNameId)) {
    //         // $genericInfo = GenericName::select('code', 'name')->where('id', $genericNameId)->first();
    //         //$courseCode = $genericInfo->code . '-'.$serial;
    //     }

    //     if (!empty($armsServiceNameId)) {
    //         $armsServiceInfo = ArmsService::select('code', 'name')->where('id', $armsServiceNameId)->first();
    //         //$courseCode = $armsServiceInfo->code;
    //     }

    //     if (!empty($specificNameId)) {
    //         // $specificInfo = Specificname::select('code', 'name')->where('id', $specificNameId)->first();
    //         //$courseCode = $specificNameCode->code;
    //     }

    //     if (!empty($genericNameId) && !empty($armsServiceNameId) && !empty($specificNameId)) {
    //         $courseCode = $genericInfo->code . '-' . $armsServiceInfo->code . '(' . $specificInfo->code . ')';
    //         $courseInfo = $genericInfo->name . '-' . $armsServiceInfo->name . '(' . $specificInfo->name . ')';
    //     } else if (!empty($genericNameId) && !empty($armsServiceNameId) && empty($specificNameId)) {
    //         $courseCode = $genericInfo->code . '-' . $armsServiceInfo->code;
    //         $courseInfo = $genericInfo->name . '-' . $armsServiceInfo->name;
    //     } else if (!empty($genericNameId) && empty($armsServiceNameId) && empty($specificNameId)) {
    //         $courseCode = $genericInfo->code;
    //         $courseInfo = $genericInfo->name;
    //     } else if (!empty($genericNameId) && empty($armsServiceNameId) && !empty($specificNameId)) {
    //         $courseCode = $genericInfo->code . '-(' . $specificInfo->code . ')';
    //         $courseInfo = $genericInfo->name . '-(' . $specificInfo->name . ')';
    //     } else if (empty($genericNameId) && !empty($armsServiceNameId) && !empty($specificNameId)) {
    //         $courseCode = $armsServiceInfo->code . '(' . $specificInfo->code . ')';
    //         $courseInfo = $armsServiceInfo->name . '(' . $specificInfo->name . ')';
    //     } else if (empty($genericNameId) && empty($armsServiceNameId) && !empty($specificNameId)) {
    //         $courseCode = $specificInfo->code;
    //         $courseInfo = $specificInfo->name;
    //     } else if (empty($genericNameId) && !empty($armsServiceNameId) && empty($specificNameId)) {
    //         $courseCode = $armsServiceInfo->code;
    //         $courseInfo = $armsServiceInfo->name;
    //     }

    //     $courseCode .= '-' . $serial;

    //     return $courseCode .= '_' . $courseInfo . '-' . $serial;
    // }

    // public static function generateCadetTrainingCode($genericNameId = null, $serial = null, $suffixPrefixId = null)
    // {
    //     $trainingCode = $genericName = '';

    //     if (!empty($genericNameId)) {
    //         $genericInfo = GenericName::select('code', 'name')->where('id', $genericNameId)->first();
    //     }

    //     if (!empty($genericNameId) && ($suffixPrefixId == '1')) {
    //         $trainingCode = $genericInfo->code . '-' . $serial;
    //         $genericName = $genericInfo->name . '-' . $serial;
    //     } else if (!empty($genericNameId) && ($suffixPrefixId == '2')) {
    //         $trainingCode = $serial . '-' . $genericInfo->code;
    //         $genericName = $serial . '-' . $genericInfo->name;
    //     } else {
    //         $trainingCode = $genericInfo->code . '-' . $serial;
    //         $genericName = $genericInfo->name . '-' . $serial;
    //     }

    //     return $trainingCode . '_' . $genericName;
    // }

    // public static function generateOtherTrainingCode($genericNameId = null, $serial = null)
    // {
    //     $trainingCode = $genericName = '';

    //     if (!empty($genericNameId)) {
    //         $genericInfo = GenericName::select('code', 'name')->where('id', $genericNameId)->first();
    //     }

    //     if (!empty($genericNameId)) {
    //         $trainingCode = $genericInfo->code . '-' . $serial;
    //     } else {
    //         $trainingCode = $serial;
    //     }

    //     if (!empty($genericNameId)) {
    //         $genericName = $genericInfo->name . '-' . $serial;
    //     }

    //     return $trainingCode . '_' . $genericName;
    // }

    public static function prettyPosition($position = null)
    {

        $strArr = ['1' => 'st', '2' => 'nd', '3' => 'rd'];

        if (!array_key_exists($position, $strArr)) {
            $str = 'th';
        } else {
            $str = $strArr[$position];
        }
        return $position . '<sup>' . $str . '</sup>';
    }

    public static function noOfWeeks($startDate = null, $endDate = null)
    {
        if (strtotime($startDate) > strtotime($endDate)) {
            return false;
        }
        $first = DateTime::createFromFormat('Y-m-d', $startDate);
        $second = DateTime::createFromFormat('Y-m-d', $endDate);
        return (floor($first->diff($second)->days / 7) + 1);
    }

    public static function getDays($startDate = null, $endDate = null)
    {
        $startDate = strtotime($startDate);
        $endDate = strtotime($endDate);

        if ($startDate >= $endDate) {
            return false;
        }
        $datediff = $endDate - $startDate;
        return floor($datediff / (60 * 60 * 24));
    }

    public static function numberformat($num = 0)
    {
        if (empty($num)) {
            $num = 0;
        }
        return number_format($num, 2, '.', ',');
    }

    public static function numberformatThreeDigit($num = 0)
    {
        if (empty($num)) {
            $num = 0;
        }
        return number_format($num, 3, '.', ',');
    }

    public static function numberformatThreeDigit2($num = 0)
    {
        if (!empty($num)) {
            return number_format($num, 3, '.', ',');
        } else {
            return $num = '';
        }
    }

    public static function numberformatSpecial($num = 0, $digits = 2)
    {
        if (empty($num)) {
            $num = 0;
        } //EOF-IF

        //This block will check whether the Third digit after decimal is 5 or not
        //If its 5 then cut the number up to Two Digit after decimal
        //Otherwise Proceed with as usual functionalities
        //This is required to match with JavaScript Round function as
        //JS round up from 5 through 9 after decimal, but
        //PHP round up from 5 through 9 after decimal
        //Exception occurs when the last digit is excactly "5"
        /*
        $numArr = explode(".", $num);
        if(sizeof($numArr) > 1){ //If decimal exists
        $afterDecimalPart = $numArr[1]; //Work with second part (After Decimal)
        $lenOfAfterDecimalPart = strlen($afterDecimalPart); //Since we consider 2 Digits, need to check Third digit for round up
        if($lenOfAfterDecimalPart >= ($digits+1)){
        $lastDigit = substr($afterDecimalPart, $digits, 1); //Find Third Digit to check whether its 5 or not
        if($lastDigit == 5){
        $prevDigits = substr($afterDecimalPart, 0, $digits); //e.g. 557 => 55
        $numberAfterDecimalAcceptedPart = ($prevDigits/pow(10,$digits)); //e.g. 55 => 0.55
        $fullNumber = ($numArr[0] + $numberAfterDecimalAcceptedPart); //e.g. 29 + 0.55 = 29.55
        $num = $fullNumber; //Re-assign the converted number
        }//EOF-IF
        }//EOF-IF
        }//EOF-IF
         */
        return number_format($num, $digits, '.', ',');
    }

    // public static function generateRecruitTrainingCode($genericNameId = null, $serial = null)
    // {

    //     $genericCode = GenericName::select('code')->where('id', $genericNameId)->first();
    //     if (!empty($genericCode)) {
    //         $trainingCode = $genericCode->code . ' - ' . $serial;
    //     } else {
    //         $trainingCode = $serial;
    //     }

    //     return $trainingCode;
    // }

    public static function noOfWeeksForAtg($startDate = null, $endDate = null, $yrStartDate = null, $yrEndDate = null)
    {

        if (strtotime($startDate) > strtotime($endDate)) {
            return false;
        }

        if (strtotime($startDate) < strtotime($yrStartDate)) {
            $startDate = $yrStartDate;
        }

        if (strtotime($endDate) > strtotime($yrEndDate)) {
            $endDate = $yrEndDate;
        }

        $first = DateTime::createFromFormat('Y-m-d', $startDate);
        $second = DateTime::createFromFormat('Y-m-d', $endDate);
        return (floor($first->diff($second)->days / 7) + 1);
    }

    public static function getDaysForAtg($startDate = null, $endDate = null, $yrStartDate = null, $yrEndDate = null)
    {
        $startDate = strtotime($startDate);
        $endDate = strtotime($endDate);
        $yrStartDate = strtotime($yrStartDate);
        $yrEndDate = strtotime($yrEndDate);

        if ($startDate >= $endDate) {
            return false;
        }

        if ($startDate < $yrStartDate) {
            $startDate = $yrStartDate;
        }

        if ($endDate > $yrEndDate) {
            $endDate = $yrEndDate;
        }

        $datediff = $endDate - $startDate;
        return floor($datediff / (60 * 60 * 24));
    }

    public static function moneyFormat($num = 0)
    {

        $tmp = explode(".", $num); // for float or double values
        if ($num == '' && $num !== 0) {
            $strMoney = "0.00";
        } elseif ($num == '0') {
            $strMoney = "0.0";
        } else {
            $strMoney = "";
        }

        $num = $tmp[0];
        $float = '00';
        if (isset($tmp[1])) {
            // if float and double add the decimal digits here.
            $float = substr($tmp[1], 0, 2);
            $floatNum = substr($tmp[1], 2, 1);
            if (!empty($floatNum)) {
                if ($floatNum > 4) {
                    $float = $float + 1;
                }
            }
            if ($float == 100) {
                $float = '00';
                $num = $num + 1;
            }
        }

        $strMoney .= substr($num, -3, 3);
        $num = substr($num, 0, -3);
        while (strlen($num) > 0) {
            $strMoney = substr($num, -2, 2) . "," . $strMoney;
            $num = substr($num, 0, -2);
        }
        if ($strMoney != "0.") {
            return $strMoney . "." . $float;
        } else {
            return $strMoney;
        }
    }

    public static function eduDivision($division = null)
    {
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        if (!empty($division)) {
            return $divisionArr[$division];
        }
    }

    public static function formatDate($dateTime = '0000-00-00 00:00:00')
    {
        return date(' jS  F Y ', strtotime($dateTime));
    }

    public static function formatDate2($dateTime = '0000-00-00 00:00:00')
    {
        return date(' d F Y ', strtotime($dateTime));
    }

    public static function formatTime($dateTime = '0000-00-00 00:00:00')
    {
        return date(' h:i:s A', strtotime($dateTime));
    }

    public static function courseParameter($courseParameterid = null)
    {
        $courseParameterArr = [
            '1' => 'Physical Fitness',
            '2' => 'Drill',
            '3' => 'Firing (Small Arms)',
            '4' => 'Firing (Grenade)',
            '5' => 'Assault Course',
            '6' => 'Bayonet Fighting',
            '7' => 'Map Reading Written(BMR Written)',
            '8' => 'Map Reading Practical(BMR Practical)',
            '9' => 'Boxing/Taekwondo/Karate',
            '10' => 'GMT Written',
            '11' => 'GMT Practical',
        ];
        if (!empty($courseParameterid)) {
            return $courseParameterArr[$courseParameterid];
        }
    }

    public static function physicalDrillGrade($value = 0)
    {

        if ($value >= 70) {
            $standard = '1';
            //            $standard = __('label.GOOD');
        } elseif ($value >= 60 && $value < 70) {
            $standard = '2';
            //            $standard = __('label.SATISFACTORY');
        } else {
            $standard = '3';
            //            $standard = __('label.NEED_DEVELOPMENT');
        }

        return $standard;
    }

    public static function firingGrade($value = 0)
    {

        if ($value >= 80) {
            //            $standard = __('label.GOOD');
            $standard = '1';
        } elseif ($value >= 60 && $value < 80) {
            //            $standard = __('label.SATISFACTORY');
            $standard = '2';
        } else {
            //            $standard = __('label.NEED_DEVELOPMENT');
            $standard = '3';
        }

        return $standard;
    }

    public static function gmtWrittenGrade($value = 0)
    {

        //dd($value);

        if ($value >= 40) {
            $standard = '1';
            //            $standard = __('label.GOOD');
        } else {
            $standard = '2';
            //            $standard = __('label.NEED_DEVELOPMENT');
        }

        return $standard;
    }

    public static function gmtPracticalGrade($value = 0)
    {

        //dd($value);

        if ($value >= 40) {
            $standard = '1';
            //            $standard = __('label.GOOD');
        } else {
            $standard = '2';
            //            $standard = __('label.NEED_DEVELOPMENT');
        }

        return $standard;
    }

    public static function assaultCourseGrade($value = 0)
    {

        if ($value >= 60) {
            //            $standard = __('label.GOOD');
            $standard = '1';
        } elseif ($value >= 50 && $value < 60) {
            //            $standard = __('label.SATISFACTORY');
            $standard = '2';
        } else {
            //            $standard = __('label.NEED_DEVELOPMENT');
            $standard = '3';
        }

        return $standard;
    }

    public static function mapReadingBmrGrade($value = 0)
    {

        if ($value >= 40) {
            $standard = __('label.PASS');
        } else {
            $standard = __('label.FAIL');
        }

        return $standard;
    }

    public static function bmrWrittenGrade($value = 0)
    {

        if ($value >= 40) {
            $standard = '1';
            //            $standard = __('label.GOOD');
        } else {
            $standard = '2';
            //            $standard = __('label.NEED_DEVELOPMENT');
        }

        return $standard;
    }

    public static function bmrPracticalGrade($value = 0)
    {

        if ($value >= 40) {
            $standard = '1';
            //            $standard = __('label.GOOD');
        } else {
            $standard = '2';
            //            $standard = __('label.NEED_DEVELOPMENT');
        }

        return $standard;
    }

    public static function boxingValue($value = null, $state = null)
    {
        if (!empty($state)) {
            $valueArr = ['1' => __('label.WINNER'), '2' => __('label.VANQUISHED')];
        } else {
            $valueArr = ['1' => __('label.GOOD'), '2' => __('label.SATISFACTORY'), '3' => __('label.NEED_DEVELOPMENT')];
        }

        if (!empty($value)) {
            return $valueArr[$value];
        }
    }

    public static function colorCodeList($key = 0)
    {
        $colorArr = [
            '1' => '#fac5dd',
            '2' => '#86e6fe',
            '3' => '#d55400',
            '4' => '#ebe6e0',
            '5' => '#1a265a',
            '6' => '#0b4f6c',
            '7' => '#a5b557',
            '8' => '#115a66',
            '9' => '#d2bf4c',
            '10' => '#00aecc',
            '11' => '#00daff',
            '12' => '#ff326f',
            '13' => '#ffff32',
            '14' => '#062d42',
            '15' => '#ceb839',
            '16' => '#400f39',
            '17' => '#006762',
            '18' => '#92c3aa',
            '19' => '#f8c113',
            '20' => '#b0e2ff',
            '21' => '#ffe800',
            '22' => '#1ba1e2',
            '23' => '#a200ff',
            '24' => '#ff0970',
            '25' => '#00aba9',
            '26' => '#006847',
            '27' => '#145061',
            '28' => '#eeebdb',
            '29' => '#e3d6c9',
            '30' => '#f67731',
            '31' => '#1c1cf0',
            '32' => '#b2d9c5',
            '33' => '#d9b2c6',
            '34' => '#d9b2d9',
            '35' => '#ff4162',
            '36' => '#ecf5ec',
            '37' => '#f2e5f2',
            '38' => '#e5f2e5',
            '39' => '#ff7f50',
            '40' => '#ff7373',
            '41' => '#fe6e6f',
            '42' => '#fdf1f1',
            '43' => '#3e95cd',
            '44' => '#8e5ea2',
            '45' => '#3cba9f',
            '46' => '#000000',
            '47' => '#FF0000',
            '48' => '#00FF00',
            '49' => '#0000FF',
            '50' => '#FFFF00',
            '51' => '#00FFFF',
            '51' => '#FF00FF',
            '52' => '#C0C0C0',
            '54' => '#808080',
            '55' => '#808000',
            '56' => '#008000',
            '67' => '#800080',
            '58' => '#008080',
            '59' => '#000080',
            '60' => '#0b4f6c',
            '61' => '#a200ff',
            '62' => '#0b4f6c',
            '63' => '#006762',
            '64' => '#ffe800',
            '65' => '#eeebdb',
            '66' => '#000080',
        ];
        if (!empty($key)) {
            return !empty($colorArr[$key]) ? $colorArr[$key] : 0;
        }
    }

    public static function postOffice($id = null)
    {
        $postOffc = PostCode::where('id', $id)->select('post_office', 'id')->first();
        $postOfficeName = '';
        if (!empty($postOffc)) {
            $postOfficeName = $postOffc->post_office;
        }
        return $postOfficeName;
    }

    public static function arrayToStringUseComma($array = [])
    {
        //this function use for input number and comma(",") :: Exmaple:("23000,23001,2555,222")
        $string = '';
        if (!empty($array)) {
            $stringConver = implode(',', $array);
            $arrayConver = explode(',', $stringConver);
            $trimmed_array = array_map('trim', $arrayConver);

            $string = implode(',', $trimmed_array);
            return $string;
        }

        return $string;
    }

    public static function arrayToString($array = [])
    {
        $string = '';
        if (!empty($array)) {
            $string = implode(',', $array);
        }
        return $string;
    }

    public static function stringToArray($string = null)
    {
        $array = [];
        if (!empty($string)) {
            $array = explode(',', $string);
        }
        return $array;
    }

    public static function dateFormatConvert($date = '0000-00-00')
    {
        return date('Y-m-d', strtotime($date));
    }

    public static function printDateOnly($date = '0000-00-00')
    {
        return date('jS F , Y', strtotime($date));
    }

    public static function getCoyPlInfo($roleId = null)
    {
        $model = "";
        if ($roleId == 3) {
            $model = "App\Models\CoyComdMarking";
        }

        if ($roleId == 4) {

            $model = 'App\Models\CoyAdminJcoMarking';
        }

        if ($roleId == 5) {

            $model = 'App\Models\CoyTrgIncrgMarking';
        }

        if ($roleId == 6) {

            $model = 'App\Models\CoyTrgCoordMarking';
        }
        if ($roleId == 7) {

            $model = 'App\Models\PlPtInstrMarking';
        }
        if ($roleId == 8) {

            $model = 'App\Models\PlDrillInstrMarking';
        }
        if ($roleId == 9) {

            $model = 'App\Models\PlBmrInstrMarking';
        }
        if ($roleId == 10) {

            $model = 'App\Models\PlWpnInstrMarking';
        }
        if ($roleId == 12) {

            $model = 'App\Models\PlTacInstrMarking';
        }
        return $model;
    }

    //this function is for converting Eng number only to Bangla number
    public static function getBanNum($num = null)
    {
        //bangla digit array for replace
        $bn_digits = array('০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯');
        //range() provide an array of Eng Number (0-9)
        $output = str_replace(range(0, 9), $bn_digits, $num);
        return $output;
    }

    public static function bloodGroup($bloodGroupId = null)
    {

        $bloodGroupArr = [
            '1' => 'O+(ve)',
            '2' => 'O-(ve)',
            '3' => 'A+(ve)',
            '4' => 'A-(ve)',
            '5' => 'B+(ve)',
            '6' => 'B-(ve)',
            '7' => 'AB+(ve)',
            '8' => 'AB-(ve)',
        ];
        if (!empty($bloodGroupId)) {
            return $bloodGroupArr[$bloodGroupId];
        } else {
            return $bloodGroupArr;
        }
    }

    public static function paradeStates($category = null)
    {
        $rctState = collect([
            'present' => [
                '1' => __('label.ON_PARADE'),
                '3' => __('label.PPGF'),
            ],
            'absent' => [
                '2' => __('label.CMH'), //name changed from "HOSP" to "CMH"
                '4' => __('label.AWOL/OSL'), //merged into one category
                '6' => __('label.COMD'),
                '7' => __('label.LEAVE'),
                //new added
                '8' => __('label.TMC'),
                '9' => __('label.ATTN_B'),
                '10' => __('label.ATTN_C/LINE_SICK'),
            ],
        ]);

        /* previous state category array */
        // $rctStateArr = ['1' => __('label.ON_PARADE')
        // , '2' => __('label.HOSP')
        // , '3' => __('label.PPGF')
        // , '4' => __('label.AWOL')
        // , '5' => __('label.OSL')
        // , '6' => __('label.COMD')
        // , '7' => __('label.LEAVE')];

        if ($category == 'flatten') {
            $arr = [];
            $rctState->each(function ($value, $category) use (&$arr) {
                collect($value)->each(function ($rctState, $id) use (&$arr) {
                    return $arr[$id] = $rctState;
                });
            });
            return $arr;
        } else if (in_array($category, $rctState->keys()->toArray())) {
            return $rctState->get($category);
        } else if (blank($category)) {
            return $rctState->toArray();
        }
    }

    public static function remarksArray()
    {
        $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED'), '5' => __('label.NOT_ATTEND'), '6' => __('label.TMC'), '7' => __('label.ATTN_C'), '8' => __('label.ATTN_B'), '9' => __('label.PPGF'), '10' => __('label.OSL_AWOL'), '11' => __('label.COMD'), '12' => __('label.LEAVE')];
        return $remarksList;
    }

    public static function skillLevel($levelId = null)
    {
        $skillLevelArr = ['1' => __('label.DISTRICT'),
            '2' => __('label.DIVISION'),
            '3' => __('label.NATIONAL')];

        return $levelId ? $skillLevelArr[$levelId] : $skillLevelArr;
    }

    public static function dateTimeFormat($dateTime = '0000-00-00 00:00:00')
    {
        return date('j F Y h:i A', strtotime($dateTime));
    }

    public static function isMobileDevice()
    {
        $aMobileUA = array(
            '/iphone/i' => 'iPhone',
            '/ipod/i' => 'iPod',
            '/ipad/i' => 'iPad',
            '/android/i' => 'Android',
            '/blackberry/i' => 'BlackBerry',
            '/webos/i' => 'Mobile',
        );

        //Return true if Mobile User Agent is detected
        foreach ($aMobileUA as $sMobileKey => $sMobileOS) {
            if (preg_match($sMobileKey, $_SERVER['HTTP_USER_AGENT'])) {
                return true;
            }
        }
        //Otherwise return false..
        return false;
    }

    public static function bootstrapColorArray($id = null)
    {
        $finalColor = ['1' => "green-steel green-stat",
            '2' => "blue-steel blue-stat",
            '3' => "purple-steel purple-stat",
            '4' => "blue-steel blue-stat",
            '5' => "green-steel green-stat",
            '6' => "blue-steel blue-stat",
            '7' => "purple-steel purple-stat",
            '8' => "orange-steel orange-stat",
            '9' => "green-steel green-stat",
            '10' => "blue-steel blue-stat",
            '11' => "purple-steel purple-stat",
            '12' => "orange-steel orange-stat",
        ];

        return $id ? $finalColor[$id] : $finalColor;
    }
}
