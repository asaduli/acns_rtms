<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Event;
use App\Models\EventWtDistr;
use App\Models\Marking;
use Session;
use Redirect;
use Helper;
use App;
use Auth;
use Input;
use Illuminate\Http\Request;

class EventController extends Controller {

    private $controller = 'Event';

    public function __construct() {

        Validator::extend('duplicateEvent', function($attribute, $value, $parameters) {

            $eventInfo = Event::where('trade', '1');
            if (!empty($parameters[1])) {
                $eventInfo = $eventInfo->where('id', '!=', $parameters[1]);
            }

            $eventInfo = $eventInfo->first();
            if (empty($eventInfo)) {
                return true;
            }
            return false;
        });
    }

    public function index(Request $request) {

        $nameArr = Event::select('name')->orderBy('order', 'asc')->get();
        //passing param for custom function
        $qpArr = $request->all();

        $targetArr = Event::select('event.id', 'event.name as event_name'
                        , 'event.code', 'event.trade', 'event.order'
                        , 'event.status', 'event.course_parameter_id')
                ->orderBy('event.order', 'asc');

                $serviceList=null;
        //begin filtering
        $searchText = $request->fil_search;
        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('event.name', 'LIKE', '%' . $searchText . '%');
            });
        }
        //end filtering

        if ($request->download == 'pdf') {
            $targetArr = $targetArr->get();
        } else {
            $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        }


        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/event?page=' . $page);
        }

        return view('event.index')->with(compact('targetArr', 'qpArr', 'serviceList', 'nameArr'));
    }

    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $serviceList=[];
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        // Course Report Parameter Arr
        $courseParameterArr = [
            '0' => __('label.SELECT_COURSE_PARAMETER_OPT'),
            '1' => '1. Physical Fitness',
            '2' => '2. Drill',
            '3' => '3. A. Firing (Small Arms)',
            '4' => '3. B. Firing (Grenade)',
            '5' => '4. Assault Course',
            '6' => '5. Bayonet Fighting',
            '7' => '6. A. Map Reading Written (BMR-Written)',
            '8' => '6. B. Map Reading Practical (BMR-Practical)',
            '9' => '7. Boxing/Taekwondo/Karate',
            '10' => '8. A. GMT Written',
            '11' => '8. B. GMT Practical',
        ];



        return view('event.create')->with(compact('serviceList', 'qpArr', 'orderList', 'lastOrderNumber', 'courseParameterArr'));
    }

    public function store(Request $request) {
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '';
        //end back same page after update


        $rules = [
            'name' => 'required',
            'code' => 'required',
            'order' => 'required|not_in:0',
            'trade' => 'duplicate_event',
        ];


        $messages = array(
            'trade.duplicate_event' => __('label.TRADE_EVENT_ALREADY_EXISTS'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect('event/create' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }

        $target = new Event;
        $target->name = $request->name;
        $target->code = $request->code;
        $target->trade = !empty($request->trade) ? $request->trade : '0';

        $target->order = 0;
        $target->course_parameter_id = !empty($request->course_parameter_id) ? $request->course_parameter_id : null;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', __('label.EVENT_CREATED_SUCCESSFULLY'));
            return redirect('event');
        } else {
            Session::flash('error', __('label.EVENT_COULD_NOT_BE_CREATED'));
            return redirect('event/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        $target = Event::find($id);

        $orderList = array('0' => __('label.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('event');
        }

        //passing param for custom function
        $qpArr = $request->all();
        // Course Report Parameter Arr

            $courseParameterArr = [
                '0' => __('label.SELECT_COURSE_PARAMETER_OPT'),
                '1' => '1. Physical Fitness',
                '2' => '2. Drill',
                '3' => '3. A. Firing (Small Arms)',
                '4' => '3. B. Firing (Grenade)',
                '5' => '4. Assault Course',
                '6' => '5. Bayonet Fighting',
                '7' => '6. A. Map Reading Written (BMR-Written)',
                '8' => '6. B. Map Reading Practical (BMR-Practical)',
                '9' => '7. Boxing/Taekwondo/Karate',
                '10' => '8. A. GMT Written',
                '11' => '8. B. GMT Practical',
        ];

        // disable course parameter if any action marking table / marking assigned
        $disableCourseParameter = Marking::where('event_id', $id)
                        ->select('mark', 'event_id')->get();

        $disableCrsParArr = [];
        if (!$disableCourseParameter->isEmpty()) {
            foreach ($disableCourseParameter as $item) {
                if (!empty($item->mark)) {
                    $disableCrsParArr[$item->event_id] = $item->mark;
                }
            }
        }

        $coursePraDisabled = '';
        $coursePraTitle = '';
        if (!empty($disableCrsParArr)) {
            $coursePraDisabled = 'disabled';
            $coursePraTitle = __('label.ASSIGNED_IN_MARK_THIS_EVENT');
        }
        //End of disable course parameter
        //disable particular and trade if assign event to subject
        $disableEvent = EventWtDistr::where('event_id', $id)->first();
        $disabled = '';
        $title = '';
        if (!empty($disableEvent)) {
            $disabled = 'disabled';
            $title = __('label.ASSIGNED_IN_EVENT_TO_SUBJECT');
        }

        return view('event.edit')->with(compact('target', 'qpArr', 'orderList', 'courseParameterArr'
                                , 'disabled', 'title', 'coursePraDisabled', 'coursePraTitle'));
    }

    public function update(Request $request, $id) {
        $target = Event::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update


        $rules = [
            'name' => 'required',
            'code' => 'required',
            'order' => 'required|not_in:0',
            'trade' => 'duplicate_event:, ' . $id
        ];


        $messages = array(
            'trade.duplicate_event' => __('label.TRADE_EVENT_ALREADY_EXISTS'),
        );
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect('event/' . $id . '/edit' . $pageNumber)
                            ->withInput()
                            ->withErrors($validator);
        }


        $target->name = $request->name;
        $target->code = $request->code;
        $target->trade = !empty($request->trade) ? $request->trade : '0';

        $target->order = $request->order;
        $target->course_parameter_id = !empty($request->course_parameter_id) ? $request->course_parameter_id : null;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', __('label.EVENT_UPDATED_SUCCESSFULLY'));
            return redirect('event' . $pageNumber);
        } else {
            Session::flash('error', __('label.EVENT_COULD_NOT_BE_UPDATED'));
            return redirect('event/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = Event::find($id);

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page = ' . $qpArr['page'] : '?page = ';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }

        //Check Dependency before deletion
        $dependencyArr = ['EventWtDistr' => 'event_id', 'EventMarkingLock' => 'event_id'
            , 'Marking' => 'event_id', 'ParticularMarkingLock' => 'event_id', 'ParticularWtDistr' => 'event_id'
            , 'TermToEvent' => 'event_id', 'TermToParticular' => 'event_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('event' . $pageNumber);
            }
        }
        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', __('label.EVENT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.EVENT_COULD_NOT_BE_DELETED'));
        }
        return redirect('event' . $pageNumber);
    }

    public function filter(Request $request) {
        $url = 'fil_search= ' . $request->fil_search;
        return Redirect::to('event?' . $url);
    }

}
