<?php

use App\Http\Controllers\AbsentRecordController;
use App\Http\Controllers\AcademicReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DashboardSetupController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ArmsServiceController;
use App\Http\Controllers\ArmsSvcAnalysisController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\BestInCulturalOrReligiousCompetitionController;
use App\Http\Controllers\BestPlayerInCompetitionBonusController;
use App\Http\Controllers\BnComdObservationMksController;
use App\Http\Controllers\BonusPenaltyConfigurationController;
use App\Http\Controllers\BonusPenaltyMksController;
use App\Http\Controllers\BonusPenaltyWtDistrController;
use App\Http\Controllers\BonusWtDistrController;
use App\Http\Controllers\BorderDistanceReportController;
use App\Http\Controllers\BranchToSubjectController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\CenterToBatchController;
use App\Http\Controllers\CharacterAssessmentController;
use App\Http\Controllers\CharacterAssmtWtDistrController;
use App\Http\Controllers\CharacterWarningController;
use App\Http\Controllers\CiToBatchController;
use App\Http\Controllers\CivilCaseCategoryController;
use App\Http\Controllers\ComdtObservationMksController;
use App\Http\Controllers\BatteryAnalysisController;
use App\Http\Controllers\BatteryController;
use App\Http\Controllers\BatteryInstAssessmentController;
use App\Http\Controllers\BatteryToSquadController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\CourseDetailsResultReportController;
use App\Http\Controllers\CourseReportController;
use App\Http\Controllers\CourseResultReportController;
use App\Http\Controllers\CoyWiseResultReportController;
use App\Http\Controllers\DetailEventWiseResultComController;
use App\Http\Controllers\DistrictSummaryController;
use App\Http\Controllers\DocumentCategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DropCategoryController;
use App\Http\Controllers\DropRecruitController;
use App\Http\Controllers\DropRecruitListController;
use App\Http\Controllers\DyComdtObservationMksController;
use App\Http\Controllers\DynamicSearchController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventToSubjectController;
use App\Http\Controllers\EventWiseResultComController;
use App\Http\Controllers\EventWiseResultReportController;
use App\Http\Controllers\EventWtDistrController;
use App\Http\Controllers\ExecutorToBranchController;
use App\Http\Controllers\ExtraDrillController;
use App\Http\Controllers\FamilyStatusReportController;
use App\Http\Controllers\FirstInAnyTestController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GradingSystemController;
use App\Http\Controllers\ImprisonmentController;
use App\Http\Controllers\InstructorAssessmentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\instructorGradeAnalysisController;
use App\Http\Controllers\InstructorGradeController;
use App\Http\Controllers\InstructorParameterConfigurationController;
use App\Http\Controllers\InstructorParametersController;
use App\Http\Controllers\InstructorToBatchController;
use App\Http\Controllers\InstructorTraitController;
use App\Http\Controllers\InstructorTraitReportController;
use App\Http\Controllers\InstructorTraitWtSetupController;
use App\Http\Controllers\InstructorWtDistrController;
use App\Http\Controllers\JobExperiencedListController;
use App\Http\Controllers\MajorEventController;
use App\Http\Controllers\ManualController;
use App\Http\Controllers\MaritalStatusReportController;
use App\Http\Controllers\MarkWtDistrReportController;
use App\Http\Controllers\ModifyRctPositionController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ModuleToBatchController;
use App\Http\Controllers\ModuleWtDistrController;
use App\Http\Controllers\MutualAssessmentController;
use App\Http\Controllers\MutualAssmtWtDistrController;
use App\Http\Controllers\NominalRollReportController;
use App\Http\Controllers\NoOfParticularController;
use App\Http\Controllers\ObservationWtDistrController;
use App\Http\Controllers\OicDonationMksController;
use App\Http\Controllers\OicToBatchController;
use App\Http\Controllers\OutdoorExerciseAndOthersBonusController;
use App\Http\Controllers\ParadeStateController;
use App\Http\Controllers\ParticipationInCompetitionController;
use App\Http\Controllers\ParticularController;
use App\Http\Controllers\ParticularToEventController;
use App\Http\Controllers\ParticularWtDistrController;
use App\Http\Controllers\PenaltyWtDistrController;
use App\Http\Controllers\PhotoAlbumController;
use App\Http\Controllers\SquadAnalysisController;
use App\Http\Controllers\SquadController;
use App\Http\Controllers\SquadInstAssessmentController;
use App\Http\Controllers\SquadListReportController;
use App\Http\Controllers\SquadToBatchController;
use App\Http\Controllers\SquadWiseGradingSystemController;
use App\Http\Controllers\SquadWiseResultReportController;
use App\Http\Controllers\SquadWiseTierController;
use App\Http\Controllers\PlCmdrToSquadController;
use App\Http\Controllers\PoliticallyInvolvedListController;
use App\Http\Controllers\PostCodeController;
use App\Http\Controllers\ProfessionController;
use App\Http\Controllers\QueryBuilderReportController;
use App\Http\Controllers\RankController;
use App\Http\Controllers\RctStateController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\RecruitBioDataReportController;
use App\Http\Controllers\RecruitController;
use App\Http\Controllers\RecruitDetailsController;
use App\Http\Controllers\RecruitHealthProfileReportController;
use App\Http\Controllers\RecruitListReportController;
use App\Http\Controllers\RecruitPerformanceController;
use App\Http\Controllers\RecruitProfileReportController;
use App\Http\Controllers\RecruitToSquadController;
use App\Http\Controllers\RecruitToTradeController;
use App\Http\Controllers\RecruitToUnitController;
use App\Http\Controllers\RectSkillSetReportController;
use App\Http\Controllers\ReligionWiseSummaryReportController;
use App\Http\Controllers\ReportAnalysisController;
use App\Http\Controllers\ResultAnalysisController;
use App\Http\Controllers\RevisedEventController;
use App\Http\Controllers\RevisedNoOfParticularController;
use App\Http\Controllers\RevisedParticularToEventController;
use App\Http\Controllers\RevisedParticularWtDistrController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SscHscComReportController;
use App\Http\Controllers\StateWiseDetailsReportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectStateController;
use App\Http\Controllers\SubjectToModuleController;
use App\Http\Controllers\SubjectWtDistrController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\TermToBatchController;
use App\Http\Controllers\TermToEventController;
use App\Http\Controllers\TermToParticularController;
use App\Http\Controllers\TermWiseResultReportController;
use App\Http\Controllers\TotalBonusPenaltyCountController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\TradeEventMksDistrController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ParadeParameterConfigurationController;
use App\Http\Controllers\ParadeStateParameterController;
use App\Http\Controllers\PunishmentController;
use App\Http\Controllers\RecruitPunishmentController;
use App\Http\Controllers\TrainingYearController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UnlockDonationMarkController;
use App\Http\Controllers\UnlockInstructorRequestController;
use App\Http\Controllers\UnlockMutualAssessmentRequestController;
use App\Http\Controllers\UnlockObsnMarkController;
use App\Http\Controllers\UnlockRctPositionRequestController;
use App\Http\Controllers\UnlockRequestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ZonalStateController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('dashboard');
    } else {
        return view('auth.login');
    }
});
Auth::routes();

Route::group(['middleware' => 'auth'], function () {
    //Dashboard
    // Route::get('/dashboard', 'Admin\DashboardController@index')->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/dashboard', view('auth.login');
    Route::post('dashboard/getRecruitData', [DashboardController::class, 'getRecruitData']);
    Route::post('dashboard/getBatchActiveYear', [DashboardController::class, 'getBatchActiveYear']);
    Route::post('dashboard/getAttendanceSummary', [DashboardController::class, 'getAttendanceSummary']);
    Route::post('dashboard/getRecruitSummary', [DashboardController::class, 'getRecruitSummary']);
    Route::get('dashboard/getRectPrint', [DashboardController::class, 'getRectPrint']);
    Route::get('dashboard/recruitSummaryPrint', [DashboardController::class, 'recruitSummaryPrint']);

    //setRecordPerPage
    Route::post('setRecordPerPage', [UserController::class, 'setRecordPerPage']);

    Route::get('myProfile', [UserController::class, 'myProfile']);
    Route::get('accountSetting', [UserController::class, 'accountSetting']);
    Route::get('changePassword', [UserController::class, 'changePassword']);
    Route::post('getProfileCenter', [UserController::class, 'getProfileCenter']);
    Route::post('updateProfile', [UserController::class, 'updateProfile']);
    Route::post('changePassword', [UserController::class, 'updatePassword']);

    Route::post('user/filter/', [UserController::class, 'filter']);
    Route::post('user/getInstitue', [UserController::class, 'getInstitue']);
    Route::post('user/getDteBr', [UserController::class, 'getDteBr']);
    Route::post('user/getCenter', [UserController::class, 'getCenter']);
    Route::post('user/getServiceWiseRankAppPnp', [UserController::class, 'getServiceWiseRankAppPnp']);
    Route::resource('user', UserController::class);


    //------------------------- End Unlock Request assessment ------------------------
    //----------------------------------------- report Squad Wise Result to Course Details Result and State Wise Details ----------------------------
    Route::get('squadWiseResult', [SquadWiseResultReportController::class, 'index']);
    Route::post('squadWiseResult/filter', [SquadWiseResultReportController::class, 'filter']);
    Route::post('squadWiseResult/getBatch', [SquadWiseResultReportController::class, 'getBatch']);
    Route::post('squadWiseResult/getCenterTerm', [SquadWiseResultReportController::class, 'getCenterTerm']);
    Route::post('squadWiseResult/getEvent', [SquadWiseResultReportController::class, 'getEvent']);
    Route::post('squadWiseResult/getBatteryParticular', [SquadWiseResultReportController::class, 'getBatteryParticular']);
    Route::post('squadWiseResult/getSquad', [SquadWiseResultReportController::class, 'getSquad']);

    Route::get('eventWiseResult', [EventWiseResultReportController::class, 'index']);
    Route::post('eventWiseResult/filter', [EventWiseResultReportController::class, 'filter']);
    Route::post('eventWiseResult/getBatch', [EventWiseResultReportController::class, 'getBatch']);
    Route::post('eventWiseResult/getCenterSubject', [EventWiseResultReportController::class, 'getCenterSubject']);
    Route::post('eventWiseResult/getEvent', [EventWiseResultReportController::class, 'getEvent']);
    Route::post('eventWiseResult/getBattery', [EventWiseResultReportController::class, 'getBattery']);

    //term wise result report
    Route::get('termWiseResult', [TermWiseResultReportController::class, 'index']);
    Route::post('termWiseResult/filter', [TermWiseResultReportController::class, 'filter']);
    Route::post('termWiseResult/getBatch', [TermWiseResultReportController::class, 'getBatch']);
    Route::post('termWiseResult/getTerm', [TermWiseResultReportController::class, 'getTerm']);
    Route::post('termWiseResult/getSquad', [TermWiseResultReportController::class, 'getSquad']);
    Route::post('termWiseResult/getBattery', [TermWiseResultReportController::class, 'getBattery']);
    //end: term wise result report

    //coy wise result report
    Route::get('coyWiseResult', [CoyWiseResultReportController::class, 'index']);
    Route::post('coyWiseResult/filter', [CoyWiseResultReportController::class, 'filter']);
    Route::post('coyWiseResult/getBatch', [CoyWiseResultReportController::class, 'getBatch']);
    Route::post('coyWiseResult/getTerm', [CoyWiseResultReportController::class, 'getTerm']);
    Route::post('coyWiseResult/getBattery', [CoyWiseResultReportController::class, 'getBattery']);
    Route::post('coyWiseResult/getSquad', [CoyWiseResultReportController::class, 'getSquad']);
    //end: coy wise result report

    Route::get('courseResult', [CourseResultReportController::class, 'index']);
    Route::post('courseResult/filter', [CourseResultReportController::class, 'filter']);
    Route::post('courseResult/getBatch', [CourseResultReportController::class, 'getBatch']);
    Route::post('courseResult/getBattery', [CourseResultReportController::class, 'getBattery']);


    Route::get('courseDetailsResult', [CourseDetailsResultReportController::class, 'index']);
    Route::post('courseDetailsResult/filter', [CourseDetailsResultReportController::class, 'filter']);
    Route::post('courseDetailsResult/getBatch', [CourseDetailsResultReportController::class, 'getBatch']);
    Route::post('courseDetailsResult/getBattery', [CourseDetailsResultReportController::class, 'getBattery']);


    Route::get('stateWiseDetails', [StateWiseDetailsReportController::class, 'index']);
    Route::post('stateWiseDetails/filter', [StateWiseDetailsReportController::class, 'filter']);
    Route::post('stateWiseDetails/getBatch', [StateWiseDetailsReportController::class, 'getBatch']);
    Route::post('stateWiseDetails/getCenterTerm', [StateWiseDetailsReportController::class, 'getCenterTerm']);
    Route::post('stateWiseDetails/getSquad', [StateWiseDetailsReportController::class, 'getSquad']);

    //--------------------------------------------------------end report routes-----------------------------
    Route::get('userManual', [ManualController::class, 'softwareManual']);
});

// *********** Dependency * Security * Check ************
//***** SuperAdmin Access This Url
Route::group(['middleware' => ['auth', 'superadmin']], function () {

    //******* Admin Setup ********

    Route::post('rank/filter/', [RankController::class, 'filter']);
    Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    Route::resource('rank', RankController::class);


    Route::post('appointment/filter/', [AppointmentController::class, 'filter']);
    Route::post('appointment/getOrder/', [AppointmentController::class, 'getOrder']);
    Route::resource('appointment', AppointmentController::class);

    Route::post('armsService/filter/', [ArmsServiceController::class, 'filter']);
    Route::resource('armsService', ArmsServiceController::class);

    Route::post('trainingYear/changeStatus/', [TrainingYearController::class, 'changeStatus']);
    Route::post('trainingYear/filter/', [TrainingYearController::class, 'filter']);
    Route::resource('trainingYear', TrainingYearController::class);

    // Route::post('center/filter/', [CenterController::class, 'filter']);
    Route::resource('center', CenterController::class)->except(['create', 'destroy']);

    Route::post('term/filter/', [TermController::class, 'filter']);
    Route::resource('term', TermController::class);

    //instructor Grade Management
    Route::post('instructorGrade/filter/', [InstructorGradeController::class, 'filter']);
    Route::resource('instructorGrade', InstructorGradeController::class);

    //instructor Trait Management
    Route::post('instructorTrait/filter/', [InstructorTraitController::class, 'filter']);
    Route::resource('instructorTrait', InstructorTraitController::class);

    Route::post('trade/filter/', [TradeController::class, 'filter']);
    Route::resource('trade', TradeController::class);

    Route::post('unit/filter', [UnitController::class, 'filter']);
    Route::post('unit/getOrder', [UnitController::class, 'getOrder']);
    Route::resource('unit', UnitController::class);


    Route::post('module/filter/', [ModuleController::class, 'filter']);
    Route::resource('module', ModuleController::class);

    Route::post('subject/filter/', [SubjectController::class, 'filter']);
    Route::resource('subject', SubjectController::class);



    Route::post('event/filter/', [EventController::class, 'filter']);
    Route::resource('event', EventController::class);

    Route::post('majorEvent/filter/', [MajorEventController::class, 'filter']);
    Route::resource('majorEvent', MajorEventController::class);

    Route::post('batch/close', [BatchController::class, 'close']);
    Route::post('batch/filter', [BatchController::class, 'filter']);
    Route::resource('batch', BatchController::class);

    Route::post('dropCategory/filter/', [DropCategoryController::class, 'filter']);
    Route::resource('dropCategory', DropCategoryController::class);

    // Route::post('characterAssessment/filter/', [CharacterAssessmentController::class, 'filter']);
    Route::resource('characterAssessment', CharacterAssessmentController::class)->except(['create', 'destroy']);

    Route::post('postCode/filter/', [PostCodeController::class, 'filter']);
    Route::post('postCode/getDivisionWiseDistrict', [PostCodeController::class, 'getDivisionWiseDistrict']);
    Route::post('postCode/getDistrictWiseThana', [PostCodeController::class, 'getDistrictWiseThana']);
    Route::resource('postCode', PostCodeController::class);



    //Start: Instructor Management

    Route::post('instructor/filter/', [InstructorController::class, 'filter']);
    Route::get('instructorProfile/{id}', [InstructorController::class, 'instructorProfile']);

    Route::post('instructor/assessmentModal',[InstructorController::class,'instrAssmt']);
    Route::resource('instructor', InstructorController::class);



    //Instructor's Assessment

    Route::post('instructorAssmt/saveGradeMks',[InstructorAssessmentController::class,'saveGradeMks']);
    Route::post('instructorAssmt/saveTraitMks',[InstructorAssessmentController::class,'saveTraitMks']);


    //start Instructor Parameter Management
    Route::post('instructorParameter/filter/', [InstructorParametersController::class, 'filter']);
    Route::resource('instructorParameter', InstructorParametersController::class)->except(['create', 'show']);


    //Battery Wise Tier System Management
    Route::post('batteryWiseTier/filter/', [GradingSystemController::class, 'filter']);
    Route::get('batteryWiseTier', [GradingSystemController::class, 'index']);
    Route::get('batteryWiseTier/create', [GradingSystemController::class, 'create']);
    Route::post('batteryWiseTier', [GradingSystemController::class, 'store']);
    Route::get('batteryWiseTier/{id}/edit', [GradingSystemController::class, 'edit']);
    Route::patch('batteryWiseTier/{id}', [GradingSystemController::class, 'update'])->name('batteryWiseTier.update');
    Route::delete('batteryWiseTier/{id}', [GradingSystemController::class, 'destroy'])->name('batteryWiseTier.destroy');
    Route::post('batteryWiseTier/getCheckEntrance', [GradingSystemController::class, 'getCheckEntrance']);


    //Squad Wise Tier System Management
    Route::post('squadWiseTier/filter/', [SquadWiseGradingSystemController::class, 'filter']);
    Route::get('squadWiseTier', [SquadWiseGradingSystemController::class, 'index']);
    Route::get('squadWiseTier/create', [SquadWiseGradingSystemController::class, 'create']);
    Route::post('squadWiseTier', [SquadWiseGradingSystemController::class, 'store']);
    Route::get('squadWiseTier/{id}/edit', [SquadWiseGradingSystemController::class, 'edit']);
    Route::patch('squadWiseTier/{id}', [SquadWiseGradingSystemController::class, 'update'])->name('squadWiseTier.update');
    Route::delete('squadWiseTier/{id}', [SquadWiseGradingSystemController::class, 'destroy'])->name('SquadWiseGradingSystemController.destroy');
    Route::post('squadWiseTier/getCheckEntrance', [SquadWiseGradingSystemController::class, 'getCheckEntrance']);


    // //Squad Wise Tier System Management
    // Route::post('batteryWiseTier/filter/', [GradingSystemController::class, 'filter']);
    // Route::get('batteryWiseTier', [GradingSystemController::class, 'index']);
    // Route::get('batteryWiseTier/create', [GradingSystemController::class, 'create']);
    // Route::post('batteryWiseTier', [GradingSystemController::class, 'store']);
    // Route::get('batteryWiseTier/{id}/edit', [GradingSystemController::class, 'edit']);
    // Route::patch('batteryWiseTier/{id}', [GradingSystemController::class, 'update'])->name('batteryWiseTier.update');
    // Route::delete('batteryWiseTier/{id}', [GradingSystemController::class, 'destroy'])->name('batteryWiseTier.destroy');
    // Route::post('batteryWiseTier/getCheckEntrance', [GradingSystemController::class, 'getCheckEntrance']);

    //Battery Wise Tier System Management
    // Route::post('squadWiseTier/filter/', [SquadWiseTierController::class, 'filter']);
    // Route::get('squadWiseTier', [SquadWiseTierController::class, 'index']);
    // Route::get('squadWiseTier/create', [SquadWiseTierController::class, 'create']);
    // Route::post('squadWiseTier', [SquadWiseTierController::class, 'store']);
    // Route::get('squadWiseTier/{id}/edit', [SquadWiseTierController::class, 'edit']);
    // Route::patch('squadWiseTier/{id}', [SquadWiseTierController::class, 'update'])->name('squadWiseTier.update');
    // Route::delete('squadWiseTier/{id}', [SquadWiseTierController::class, 'destroy'])->name('squadWiseTier.destroy');
    // Route::post('squadWiseTier/getCheckEntrance', [SquadWiseTierController::class, 'getCheckEntrance']);



    //*----------End Admin Setup ---------*
    //*----------RelationShip Setup ---------*
    Route::post('/centerToBatch/getBatch', [CenterToBatchController::class, 'getBatch']);
    Route::post('/centerToBatch/getCenter', [CenterToBatchController::class, 'getCenter']);
    Route::post('/centerToBatch/saveCenter', [CenterToBatchController::class, 'saveCenter']);
    Route::get('centerToBatch', [CenterToBatchController::class, 'index']);

    Route::post('/moduleToBatch/getBatch', [ModuleToBatchController::class, 'getBatch']);
    Route::post('/moduleToBatch/getModule', [ModuleToBatchController::class, 'getModule']);
    Route::post('/moduleToBatch/saveModule', [ModuleToBatchController::class, 'saveModule']);
    Route::resource('moduleToBatch', ModuleToBatchController::class);

    Route::get('instructorToBatch',[InstructorToBatchController::class,'index']);
    Route::post('instructorToBatch/getBatch', [InstructorToBatchController::class, 'getBatch']);
    Route::post('instructorToBatch/getInstructor', [InstructorToBatchController::class, 'getInstructor']);
    Route::post('instructorToBatch/saveInstructor', [InstructorToBatchController::class, 'saveInstructor']);


    Route::post('subjectToModule/getBatch', [SubjectToModuleController::class, 'getBatch']);
    Route::post('subjectToModule/getModule', [SubjectToModuleController::class, 'getModule']);
    Route::post('subjectToModule/getSubject', [SubjectToModuleController::class, 'getSubject']);
    Route::post('subjectToModule/saveSubject', [SubjectToModuleController::class, 'saveSubject']);
    Route::get('subjectToModule', [SubjectToModuleController::class, 'index']);

    Route::post('eventToSubject/getBatch', [EventToSubjectController::class, 'getBatch']);
    Route::post('eventToSubject/getModule', [EventToSubjectController::class, 'getModule']);
    Route::post('eventToSubject/getSubject', [EventToSubjectController::class, 'getSubject']);
    Route::post('eventToSubject/getEvent', [EventToSubjectController::class, 'getEvent']);
    Route::post('eventToSubject/saveEvent', [EventToSubjectController::class, 'saveEvent']);
    Route::get('eventToSubject', [EventToSubjectController::class, 'index']);

    //*------------- End Relationship Setup -------------*
    //*------------- Wt & Distri Setup-------------*
    Route::post('moduleWtDistr/removeWt', [ModuleWtDistrController::class, 'removeWt']);
    Route::post('moduleWtDistr/getBatch', [ModuleWtDistrController::class, 'getBatch']);
    Route::post('moduleWtDistr/getModule', [ModuleWtDistrController::class, 'getModule']);
    Route::post('moduleWtDistr/saveModule', [ModuleWtDistrController::class, 'saveModule']);
    Route::get('moduleWtDistr', [ModuleWtDistrController::class, 'index']);


    Route::post('subjectWtDistr/removeWt', [SubjectWtDistrController::class, 'removeWt']);
    Route::post('subjectWtDistr/getBatch', [SubjectWtDistrController::class, 'getBatch']);
    Route::post('subjectWtDistr/getModule', [SubjectWtDistrController::class, 'getModule']);
    Route::post('subjectWtDistr/getSubject', [SubjectWtDistrController::class, 'getSubject']);
    Route::post('subjectWtDistr/saveSubject', [SubjectWtDistrController::class, 'saveSubject']);
    Route::get('subjectWtDistr', [SubjectWtDistrController::class, 'index']);

    Route::post('eventWtDistr/removeWt', [EventWtDistrController::class, 'removeWt']);
    Route::post('eventWtDistr/getBatch', [EventWtDistrController::class, 'getBatch']);
    Route::post('eventWtDistr/getModule', [EventWtDistrController::class, 'getModule']);
    Route::post('eventWtDistr/getSubject', [EventWtDistrController::class, 'getSubject']);
    Route::post('eventWtDistr/getEvent', [EventWtDistrController::class, 'getEvent']);
    Route::post('eventWtDistr/saveEvent', [EventWtDistrController::class, 'saveEvent']);
    Route::get('eventWtDistr', [EventWtDistrController::class, 'index']);

    Route::post('observationWtDistr/remove', [ObservationWtDistrController::class, 'remove']);
    Route::post('observationWtDistr/getBatch', [ObservationWtDistrController::class, 'getBatch']);
    Route::post('observationWtDistr/getData', [ObservationWtDistrController::class, 'getData']);
    Route::post('observationWtDistr/save', [ObservationWtDistrController::class, 'save']);
    Route::get('observationWtDistr', [ObservationWtDistrController::class, 'index']);

    Route::post('characterAssmtWtDistr/remove', [CharacterAssmtWtDistrController::class, 'remove']);
    Route::post('characterAssmtWtDistr/getBatch', [CharacterAssmtWtDistrController::class, 'getBatch']);
    Route::post('characterAssmtWtDistr/getCharacter', [CharacterAssmtWtDistrController::class, 'getCharacter']);
    Route::post('characterAssmtWtDistr/save', [CharacterAssmtWtDistrController::class, 'save']);
    Route::get('characterAssmtWtDistr', [CharacterAssmtWtDistrController::class, 'index']);

    Route::post('instructorWtDistr/remove', [InstructorWtDistrController::class, 'remove']);
    Route::post('instructorWtDistr/getBatch', [InstructorWtDistrController::class, 'getBatch']);
    Route::post('instructorWtDistr/getInstructor', [InstructorWtDistrController::class, 'getInstructor']);
    Route::post('instructorWtDistr/save', [InstructorWtDistrController::class, 'save']);
    Route::get('instructorWtDistr', [InstructorWtDistrController::class, 'index']);


    Route::post('mutualAssmtWtDistr/remove', [MutualAssmtWtDistrController::class, 'remove']);
    Route::post('mutualAssmtWtDistr/getBatch', [MutualAssmtWtDistrController::class, 'getBatch']);
    Route::post('mutualAssmtWtDistr/getData', [MutualAssmtWtDistrController::class, 'getData']);
    Route::post('mutualAssmtWtDistr/save', [MutualAssmtWtDistrController::class, 'save']);
    Route::get('mutualAssmtWtDistr', [MutualAssmtWtDistrController::class, 'index']);


    Route::post('instructorTraitWtSetup/getBatch', [InstructorTraitWtSetupController::class, 'getBatch']);
    Route::post('instructorTraitWtSetup/getData', [InstructorTraitWtSetupController::class, 'getData']);
    Route::post('instructorTraitWtSetup/save', [InstructorTraitWtSetupController::class, 'save']);
    Route::get('instructorTraitWtSetup', [InstructorTraitWtSetupController::class, 'index']);


    Route::post('bonusPenaltyWtDistr/remove', [BonusPenaltyWtDistrController::class, 'remove']);
    Route::post('bonusPenaltyWtDistr/save', [BonusPenaltyWtDistrController::class, 'save']);
    Route::get('bonusPenaltyWtDistr', [BonusPenaltyWtDistrController::class, 'index']);

    Route::post('bonusWtDistr/remove', [BonusWtDistrController ::class, 'remove']);
    Route::post('bonusWtDistr/save', [BonusWtDistrController::class, 'save']);
    Route::get('bonusWtDistr', [BonusWtDistrController::class, 'index']);


    Route::post('penaltyWtDistr/remove', [PenaltyWtDistrController ::class, 'remove']);
    Route::post('penaltyWtDistr/save', [penaltyWtDistrController::class, 'save']);
    Route::get('penaltyWtDistr', [penaltyWtDistrController::class, 'index']);




    Route::post('revisedParticularToEvent/getEvent', [RevisedParticularToEventController::class, 'getEvent']);
    Route::post('revisedParticularToEvent/getParticular', [RevisedParticularToEventController::class, 'getParticular']);
    Route::post('revisedParticularToEvent/getTradeParticular', [RevisedParticularToEventController::class, 'getTradeParticular']);
    Route::post('revisedParticularToEvent/saveParticular', [RevisedParticularToEventController::class, 'saveParticular']);
    Route::get('revisedParticularToEvent', [RevisedParticularToEventController::class, 'index']);



    Route::post('revisedParticularWtDistr/getEvent', [RevisedParticularWtDistrController::class, 'getEvent']);
    Route::post('revisedParticularWtDistr/getParticular', [RevisedParticularWtDistrController::class, 'getParticular']);
    Route::post('revisedParticularWtDistr/getTradeParticular', [RevisedParticularWtDistrController::class, 'getTradeParticular']);
    Route::post('revisedParticularWtDistr/saveParticular', [RevisedParticularWtDistrController::class, 'saveParticular']);
    Route::post('revisedParticularWtDistr/removeMksAndWt', [RevisedParticularWtDistrController::class, 'removeMksAndWt']);
    Route::get('revisedParticularWtDistr', [RevisedParticularWtDistrController::class, 'index']);


    //-------------- Center Admin Setup ----------------
    Route::post('particular/filter/', [ParticularController::class, 'filter']);
    Route::resource('particular', ParticularController::class);

    Route::post('battery/filter/', [BatteryController::class, 'filter']);
    Route::post('battery/getOrder/', [BatteryController::class, 'getOrder']);
    Route::resource('battery', BatteryController::class);

    Route::post('squad/filter/', [SquadController::class, 'filter']);
    Route::resource('squad', SquadController::class);

    Route::post('termToBatch/batchSchedule', [TermToBatchController::class, 'batchSchedule']);
    Route::post('termToBatch/getActiveOrClose', [TermToBatchController::class, 'getActiveOrClose']);
    Route::get('termToBatch/activationOrClosing', [TermToBatchController::class, 'activationOrClosing']);
    Route::post('termToBatch/activeInactive', [TermToBatchController::class, 'activeInactive']);
    Route::post('termToBatch/redioAcIn', [TermToBatchController::class, 'redioAcIn']);
    Route::post('termToBatch/getTerm', [TermToBatchController::class, 'getTerm']);
    Route::post('termToBatch/saveBatch', [TermToBatchController::class, 'saveBatch']);
    Route::get('termToBatch', [TermToBatchController::class, 'index']);

    //bonus penalty configuration

    Route::get('bonusPenaltyConfiguration', [BonusPenaltyConfigurationController::class, 'index']);
    Route::post('bonusPenaltyConfiguration/radioActive', [BonusPenaltyConfigurationController::class, 'radioActive']);
    //end : Bonus penalty configuration


    //instructor Parameter configuration

    Route::get('instructor-parameter-configuration', [InstructorParameterConfigurationController::class, 'index']);
    Route::post('instructor-parameter-configuration/getParameterType', [InstructorParameterConfigurationController::class, 'getParameterType']);
    Route::post('instructor-parameter-configuration/getParameters', [InstructorParameterConfigurationController::class, 'getParameters']);
    Route::post('instructor-parameter-configuration/saveParameters', [InstructorParameterConfigurationController::class, 'saveParameters']);



    //-------------- Center RelatinShip Setup ----------------
    Route::post('particularToEvent/getEvent', [ParticularToEventController::class, 'getEvent']);
    Route::post('particularToEvent/getParticular', [ParticularToEventController::class, 'getParticular']);
    Route::post('particularToEvent/getTradeParticular', [ParticularToEventController::class, 'getTradeParticular']);
    Route::post('particularToEvent/saveParticular', [ParticularToEventController::class, 'saveParticular']);
    Route::get('particularToEvent', [ParticularToEventController::class, 'index']);



    Route::post('squadToBatch/getSquad', [SquadToBatchController::class, 'getSquad']);
    Route::post('squadToBatch/saveSquad', [SquadToBatchController::class, 'saveSquad']);
    Route::get('squadToBatch', [SquadToBatchController::class, 'index']);

    Route::post('batteryToSquad/getSquad', [BatteryToSquadController::class, 'getSquad']);
    Route::post('batteryToSquad/saveSquad', [BatteryToSquadController::class, 'saveSquad']);
    Route::get('batteryToSquad', [BatteryToSquadController::class, 'index']);

    Route::get('bnComdToBatch', [CiToBatchController::class, 'index']);
    Route::post('bnComdToBatch/saveBnComdToBatch', [CiToBatchController::class, 'saveCiToBatch']);

    // Route::get('oicToBatch', [OicToBatchController::class, 'index']);
    // Route::post('oicToBatch/saveOicToBatch', [OicToBatchController::class, 'saveOicToBatch']);

    // Route::get('pLCmdrToSquad', [PlCmdrToSquadController::class, 'index']);
    // Route::post('pLCmdrToSquad/getTerm', [PlCmdrToSquadController::class, 'getTerm']);
    // Route::post('pLCmdrToSquad/getSquad', [PlCmdrToSquadController::class, 'getSquad']);
    // Route::post('pLCmdrToSquad/savePlCmdrToSquad', [PlCmdrToSquadController::class, 'savePlCmdrToSquad']);

    Route::get('termToEvent', [TermToEventController::class, 'index']);
    Route::post('termToEvent/getTerm', [TermToEventController::class, 'getTerm']);
    Route::post('termToEvent/getEvent', [TermToEventController::class, 'getEvent']);
    Route::post('termToEvent/saveTermToEvent', [TermToEventController::class, 'saveTermToEvent']);

    Route::get('termToParticular', [TermToParticularController::class, 'index']);
    Route::post('termToParticular/getTerm', [TermToParticularController::class, 'getTerm']);
    Route::post('termToParticular/getEvent', [TermToParticularController::class, 'getEvent']);
    Route::post('termToParticular/getParticular', [TermToParticularController::class, 'getParticular']);
    Route::post('termToParticular/saveTermToParticular', [TermToParticularController::class, 'saveTermToParticular']);
    // --------------- End Relationship ---------------

    // Cell To Subject
    Route::post('branchToSubject/getBatch', [BranchToSubjectController::class, 'getBatch']);
    Route::post('branchToSubject/getCenter', [BranchToSubjectController::class, 'getCenter']);

    //for superAdmin Relationship Setup
    Route::post('branchToSubject/saveSubject', [BranchToSubjectController::class, 'saveSubject']);
    Route::get('branchToSubject', [BranchToSubjectController::class, 'index']);

    // Executor To Cell
    Route::post('executorToBranch/getCellOic', [ExecutorToBranchController::class, 'getCellOic']);
    Route::post('executorToBranch/getCellClk', [ExecutorToBranchController::class, 'getCellClk']);
    Route::post('executorToBranch/saveExecutor', [ExecutorToBranchController::class, 'saveExecutor']);
    Route::get('executorToBranch', [ExecutorToBranchController::class, 'index']);



    //--------------- Mks & Wt Distr ------------------
    Route::post('particularWtDistr/getEvent', [ParticularWtDistrController::class, 'getEvent']);
    Route::post('particularWtDistr/getParticular', [ParticularWtDistrController::class, 'getParticular']);
    Route::post('particularWtDistr/getTradeParticular', [ParticularWtDistrController::class, 'getTradeParticular']);
    Route::post('particularWtDistr/saveParticular', [ParticularWtDistrController::class, 'saveParticular']);
    Route::post('particularWtDistr/removeMksAndWt', [ParticularWtDistrController::class, 'removeMksAndWt']);
    Route::get('particularWtDistr', [ParticularWtDistrController::class, 'index']);

    Route::post('tradeEventMksDistr/remove', [TradeEventMksDistrController::class, 'remove']);
    Route::post('tradeEventMksDistr/getBatch', [TradeEventMksDistrController::class, 'getBatch']);
    Route::post('tradeEventMksDistr/getData', [TradeEventMksDistrController::class, 'getData']);
    Route::post('tradeEventMksDistr/save', [TradeEventMksDistrController::class, 'save']);
    Route::get('tradeEventMksDistr', [TradeEventMksDistrController::class, 'index']);
    //---------------End Mks & Wt Distr ------------------


    //--------------- Unlock Request Rect Management ------------------
    Route::get('rctState/unlockReqList', [RctStateController::class, 'unlockReqList']);
    Route::post('rctState/unlock', [RctStateController::class, 'unlock']);
    Route::post('rctState/deny', [RctStateController::class, 'deny']);
    //--------------- End Unlock Request Rect Management ------------------


    //-------------------------Unlock Request assessment --------------
    //----- Access admin ---
    Route::get('unlockDonationMark/ciUnlockReq', [UnlockDonationMarkController::class, 'ciUnlockReq']);
    Route::post('unlockDonationMark/getUnlockReq', [UnlockDonationMarkController::class, 'getUnlockReq']);
    Route::post('unlockDonationMark/ciUnlock/', [UnlockDonationMarkController::class, 'ciUnloc']);
    Route::post('unlockDonationMark/ciDeny', [UnlockDonationMarkController::class, 'ciDeny']);
    // End

    Route::prefix('unlockObsnMark')->group(function () {
        //Super Admin Unlock feature
        Route::get('/bonusPenaltyUnlockReq', [UnlockObsnMarkController::class, 'bonusPenaltyUnlockReq']);
        Route::post('/getBonusPenaltyUnlockReq', [UnlockObsnMarkController::class, 'getBonusPenaltyUnlockReq']);
        Route::post('/bonusPenaltyUnlock', [UnlockObsnMarkController::class, 'bonusPenaltyUnlock']);
        Route::post('/bonusPenaltyDeny', [UnlockObsnMarkController::class, 'bonusPenaltyDeny']);

        Route::get('/comdtUnlockReq', [UnlockObsnMarkController::class, 'comdtUnlockReq']);
        Route::post('/getComdtUnlockReq', [UnlockObsnMarkController::class, 'getComdtUnlockReq']);
        Route::post('/comdtUnlock', [UnlockObsnMarkController::class, 'comdtUnlock']);
        Route::post('/comdtDeny', [UnlockObsnMarkController::class, 'comdtDeny']);

        Route::get('/dyComdtUnlockReq', [UnlockObsnMarkController::class, 'dyComdtUnlockReq']);
        Route::post('/getDyComdtUnlockReq', [UnlockObsnMarkController::class, 'getDyComdtUnlockReq']);
        Route::post('/dyComdtUnlock', [UnlockObsnMarkController::class, 'dyComdtUnlock']);
        Route::post('/dyComdtDeny', [UnlockObsnMarkController::class, 'dyComdtDeny']);

        Route::get('/bnComdUnlockReq', [UnlockObsnMarkController::class, 'bnComdUnlockReq']);
        Route::post('/getBnComdUnlockReq', [UnlockObsnMarkController::class, 'getBnComdUnlockReq']);
        Route::post('/bnComdUnlock', [UnlockObsnMarkController::class, 'bnComdUnlock']);
        Route::post('/bnComdDeny', [UnlockObsnMarkController::class, 'bnComdDeny']);
    });
    //End Super admin unlock
   // Modify Recruit Position
   Route::get('modify-rct-position', [ModifyRctPositionController::class, 'index']);
   Route::post('modify-rct-position/getRecruit', [ModifyRctPositionController::class, 'getRecruit']);
   Route::post('modify-rct-position/bonusPenaltyDetails', [ModifyRctPositionController::class, 'bonusPenaltyDetails']);
   Route::post('modify-rct-position/save', [ModifyRctPositionController::class, 'save']);
   Route::post('modify-rct-position/unlockRequest', [ModifyRctPositionController::class, 'unlockRequest']);


    Route::post('documentCategory/filter/', [DocumentCategoryController::class, 'filter']);
    Route::resource('documentCategory', DocumentCategoryController::class);
    // Route::get('document/{id}/edit', [DocumentCategoryController::class, 'edit']);

    // Route::post('document/filter/', [DocumentController::class, 'filter']);
    // Route::get('document/download/{id}', [DocumentController::class, 'download']);
    Route::resource('document', DocumentController::class);


    Route::post('photoAlbum/getSubject', [PhotoAlbumController::class, 'getSubject']);
    Route::get('photoAlbum', [PhotoAlbumController::class, 'index'])->name('photoAlbum.index');
    Route::get('photoAlbum/create', [PhotoAlbumController::class, 'create'])->name('photoAlbum.create');
    Route::post('photoAlbum', [PhotoAlbumController::class, 'store'])->name('photoAlbum.store');
    Route::get('photoAlbum/{id}/edit', [PhotoAlbumController::class, 'edit'])->name('photoAlbum.edit');
    Route::patch('photoAlbum/{id}', [PhotoAlbumController::class, 'update'])->name('photoAlbum.update');
    Route::delete('photoAlbum/{id}', [PhotoAlbumController::class, 'destroy'])->name('photoAlbum.destroy');


    Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
    Route::post('gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::get('gallery/{id}/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
    Route::patch('gallery/{id}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');


    Route::post('dropRecruitList/filter/', [DropRecruitListController::class, 'filter']);
    Route::get('dropRecruitList', [DropRecruitListController::class, 'index']);


    Route::post('branch/filter/', [BranchController::class, 'filter']);
    Route::resource('branch', BranchController::class);

    Route::post('paradeState/filter/', [ParadeStateParameterController::class, 'filter']);
    Route::resource('paradeState', ParadeStateParameterController::class);

    Route::get('paradeParameterConfiguration', [ParadeParameterConfigurationController::class, 'index']);
    Route::get('paradeParameterConfiguration/getConfiguration', [ParadeParameterConfigurationController::class, 'getConfiguration']);
    Route::post('paradeParameterConfiguration/saveConfiguration', [ParadeParameterConfigurationController::class, 'saveConfiguration']);


    Route::get('recruitToSquad', [RecruitToSquadController::class, 'index']);
    Route::post('recruitToSquad/getTerm', [RecruitToSquadController::class, 'getTerm']);
    Route::post('recruitToSquad/getSquad', [RecruitToSquadController::class, 'getSquad']);
    Route::post('recruitToSquad/getRecruit', [RecruitToSquadController::class, 'getRecruit']);
    Route::post('recruitToSquad/saveRecruitToSquad', [RecruitToSquadController::class, 'saveRecruitToSquad']);
    Route::post('recruitToSquad/assignedRecruit', [RecruitToSquadController::class, 'assignedRecruitDetails']);



    //------------- End Wt & distr ---------------
});


Route::group(['middleware'=>['auth','canAny:super_admin,rmo']],function(){
        //---------------Recruit Management Setup ------------------
        Route::post('recruit/filter/', [RecruitController::class, 'filter']);
        Route::resource('recruit', RecruitController::class);


});
//************** End Of Function SupperAdmin **************
//********************* Center Admin ********************

// Route::group(['middleware' => ['auth', 'centeradmin']], function() {
Route::group(['middleware' => ['auth']], function () {

    //-------------- End Admin Setup ------------------------


    //---------------Recruit Management Setup ------------------

    //------------------- Recruit Details ---------------------------*
    Route::get('recruitDetails/{id}', [RecruitDetailsController::class, 'index']);
    Route::post('recruitDetails/getAddress', [RecruitDetailsController::class, 'getAddress']);
    Route::post('recruitDetails/saveAddress', [RecruitDetailsController::class, 'saveAddress']);
    Route::delete('recruitDetails/deleteAddress', [RecruitDetailsController::class, 'deleteAddress']);

    Route::post('recruitDetails/gettSkill', [RecruitDetailsController::class, 'gettSkill']);
    Route::post('recruitDetails/saveSkill', [RecruitDetailsController::class, 'saveSkill']);
    Route::delete('recruitDetails/deleteSkill', [RecruitDetailsController::class, 'deleteSkill']);

    Route::post('recruitDetails/getJobExperience', [RecruitDetailsController::class, 'getJobExperience']);
    Route::post('recruitDetails/saveJobExperience', [RecruitDetailsController::class, 'saveJobExperience']);
    Route::delete('recruitDetails/deleteGovJobEx', [RecruitDetailsController::class, 'deleteGovJobEx']);

    Route::post('recruitDetails/getEduLevel', [RecruitDetailsController::class, 'getEduLevel']);
    Route::post('recruitDetails/saveEduLevel', [RecruitDetailsController::class, 'saveEduLevel']);
    Route::delete('recruitDetails/deleteEduLevel', [RecruitDetailsController::class, 'deleteEduLevel']);

    Route::post('recruitDetails/getAcademicStudent', [RecruitDetailsController::class, 'getAcademicStudent']);
    Route::post('recruitDetails/saveAcademicInformation', [RecruitDetailsController::class, 'saveAcademicInformation']);
    Route::delete('recruitDetails/deleteAcademicActivity', [RecruitDetailsController::class, 'deleteAcademicActivity']);

    Route::post('recruitDetails/getPoliticalActivity', [RecruitDetailsController::class, 'getPoliticalActivity']);
    Route::post('recruitDetails/savePoliticalInformation', [RecruitDetailsController::class, 'savePoliticalInformation']);
    Route::delete('recruitDetails/deletePoliticalActivity', [RecruitDetailsController::class, 'deletePoliticalActivity']);

    Route::post('recruitDetails/getGenralInfo', [RecruitDetailsController::class, 'getGenralInfo']);
    Route::post('recruitDetails/saveGeneralInfo', [RecruitDetailsController::class, 'saveGeneralInfo']);
    Route::delete('recruitDetails/deleteGeneralInfo', [RecruitDetailsController::class, 'deleteGeneralInfo']);


    Route::post('recruitDetails/getEarningInfo', [RecruitDetailsController::class, 'getEarningInfo']);
    Route::post('recruitDetails/saveMainInfo', [RecruitDetailsController::class, 'saveMainInfo']);
    Route::delete('recruitDetails/deleteEarningInfo', [RecruitDetailsController::class, 'deleteEarningInfo']);

    Route::post('recruitDetails/getMember', [RecruitDetailsController::class, 'getMember']);
    Route::post('recruitDetails/saveMember', [RecruitDetailsController::class, 'saveMember']);
    Route::delete('recruitDetails/deleteMember', [RecruitDetailsController::class, 'deleteMember']);

    Route::post('recruitDetails/getRelative', [RecruitDetailsController::class, 'getRelative']);
    Route::post('recruitDetails/saveRelative', [RecruitDetailsController::class, 'saveRelative']);
    Route::delete('recruitDetails/deleteRelative', [RecruitDetailsController::class, 'deleteRelative']);

    Route::post('recruitDetails/getOverseasRelative', [RecruitDetailsController::class, 'getOverseasRelative']);
    Route::post('recruitDetails/saveOverseasRelative', [RecruitDetailsController::class, 'saveOverseasRelative']);
    Route::delete('recruitDetails/deleteOverseasRelative', [RecruitDetailsController::class, 'deleteOverseasRelative']);

    Route::post('recruitDetails/getServingRelative', [RecruitDetailsController::class, 'getServingRelative']);
    Route::post('recruitDetails/saveServingRelative', [RecruitDetailsController::class, 'saveServingRelative']);
    Route::delete('recruitDetails/deleteServingRelative', [RecruitDetailsController::class, 'deleteServingRelative']);

    Route::get('recruitDetails/{recruit:id}/healthHistory', [RecruitDetailsController::class, 'getHealthHistory']);
    Route::post('recruitDetails/{recruit:id}/healthHistory/save', [RecruitDetailsController::class, 'saveHealthHistory']);
    Route::post('recruitDetails/{recruit:id}/trainingTimeHealthIssue/save', [RecruitDetailsController::class, 'storeTrainingTimeHealthIssue']);
    //------------------- End Recruit Details ---------------------------*


    Route::get('recruitToTrade', [RecruitToTradeController::class, 'index']);
    Route::post('recruitToTrade/getRecruit', [RecruitToTradeController::class, 'getRecruit']);
    Route::post('recruitToTrade/saveRecruitToTrade', [RecruitToTradeController::class, 'saveRecruitToTrade']);
    Route::post('recruitToTrade/assignedRecruit', [RecruitToTradeController::class, 'assignedRecruitDetails']);


    Route::get('recruitToUnit', [RecruitToUnitController::class, 'index']);
    Route::post('recruitToUnit/getRecruit', [RecruitToUnitController::class, 'getRecruit']);
    Route::post('recruitToUnit/saveRecruitToUnit', [RecruitToUnitController::class, 'saveRecruitToUnit']);
    Route::post('recruitToUnit/assignedRecruit', [RecruitToUnitController::class, 'assignedRecruitDetails']);

    Route::post('dropRecruit/getDropRecruit', [DropRecruitController::class, 'getDropRecruit']);
    Route::post('dropRecruit/savevDropRecruit', [DropRecruitController::class, 'savevDropRecruit']);
    Route::post('dropRecruit/filter/', [DropRecruitController::class, 'filter']);
    Route::get('dropRecruit', [DropRecruitController::class, 'index']);
    //---------------End Recruit Management Setup ------------------



});

// ***************** Center CI ***************
Route::group(['middleware' => ['auth', 'centerci']], function () {

    Route::get('unlockRequest', [UnlockRequestController::class, 'index']);
    Route::post('unlockRequest/unlock', [UnlockRequestController::class, 'unlock']);
    Route::post('unlockRequest/deny', [UnlockRequestController::class, 'deny']);

    // Unlock Mutual Assmt Req
    Route::get('unlockMutualAssmtRequest', [UnlockMutualAssessmentRequestController::class, 'index']);
    Route::post('unlockMutualAssmtRequest/unlock', [UnlockMutualAssessmentRequestController::class, 'unlock']);
    Route::post('unlockMutualAssmtRequest/deny', [UnlockMutualAssessmentRequestController::class, 'deny']);
    //End: Unlock Mutual Assmt Req
        // Unlock Unlock Rct Position Req
    Route::get('unlock-rct-position-request', [UnlockRctPositionRequestController::class, 'index']);
    Route::post('unlock-rct-position-request/unlock', [UnlockRctPositionRequestController::class, 'unlock']);
    Route::post('unlock-rct-position-request/deny', [UnlockRctPositionRequestController::class, 'deny']);
        //End: Unlock Unlock Rct Position Req
    // Unlock Coy Instr  Req
    Route::get('unlockCoyInstrRequest', [UnlockInstructorRequestController::class, 'getCoyInstrReq']);
    Route::post('unlockCoyInstrRequest/unlock', [UnlockInstructorRequestController::class, 'unlockCoyInstrReq']);
    Route::post('unlockCoyInstrRequest/deny', [UnlockInstructorRequestController::class, 'denyCoyInstrReq']);
    //End: Unlock coy Instr Req

    // Unlock Squad Instr Req
    Route::get('unlockPlInstrRequest', [UnlockInstructorRequestController::class, 'getPlInstrReq']);
    Route::post('unlockPlInstrRequest/unlock', [UnlockInstructorRequestController::class, 'unlockPlInstrReq']);
    Route::post('unlockPlInstrRequest/deny', [UnlockInstructorRequestController::class, 'denyPlInstrReq']);

    //End: Unlock Squad Instr Req
});


// ***************** Center PL CMDR ***************
Route::group(['middleware' => ['auth', 'canAny:cell_oic,branch_oic,trg_nco_clerk,cell_smi_clerk,super_admin']], function () {

    // ----------------- State  Management ----------------
    Route::get('rctState', [RctStateController::class, 'index']);
    Route::post('rctState/stateSave', [RctStateController::class, 'stateSave']);
    Route::post('rctState/getRecruitState', [RctStateController::class, 'getRecruitState']);
    Route::post('rctState/unlockRequest', [RctStateController::class, 'unlockRequest']);

    Route::resource('punishments', PunishmentController::class);
    Route::post('punishments/filter', [PunishmentController::class, 'filter']);
    Route::get('recruitPunishment', [RecruitPunishmentController::class, 'index']);
    Route::post('recruitPunishment/filter', [RecruitPunishmentController::class, 'filter']);

    Route::post('recruitPunishment/getPunishmentModal', [RecruitPunishmentController::class, 'getPunishmentModal']);
    // Route::post('dropRecruit/savevDropRecruit', [DropRecruitController::class, 'savevDropRecruit']);
    // Route::get('dropRecruit', [DropRecruitController::class, 'index']);
    // -----------------End State  Management ----------------


    Route::get('assessment', [AssessmentController::class, 'index']);
    Route::post('assessment/getEvent', [AssessmentController::class, 'getEvent']);
    Route::post('assessment/getTerm', [AssessmentController::class, 'getTerm']);
    Route::post('assessment/getData', [AssessmentController::class, 'getData']);
    Route::post('assessment/getRecruit', [AssessmentController::class, 'getRecruitInfo']);
    Route::post('assessment/markSave', [AssessmentController::class, 'markSave']);
    Route::post('assessment/removeAllMarks', [AssessmentController::class, 'removeAllMarks']);
    Route::post('assessment/unlockRequest', [AssessmentController::class, 'unlockRequest']);
    Route::post('assessment/convertWtUI', [AssessmentController::class, 'convertWeightforUI']);
    Route::post('assessment/getRectId', [AssessmentController::class, 'getRectId']);


    Route::get('coyInstAssessment', [BatteryInstAssessmentController::class, 'index']);
    Route::post('coyInstAssessment/getEvent', [BatteryInstAssessmentController::class, 'getEvent']);
    Route::post('coyInstAssessment/getTerm', [BatteryInstAssessmentController::class, 'getTerm']);
    Route::post('coyInstAssessment/getCoyRole', [BatteryInstAssessmentController::class, 'getCoyRole']);
    Route::post('coyInstAssessment/getBattery', [BatteryInstAssessmentController::class, 'getBattery']);
    Route::post('coyInstAssessment/getData', [BatteryInstAssessmentController::class, 'getData']);
    Route::post('coyInstAssessment/getRecruit', [BatteryInstAssessmentController::class, 'getRecruit']);
    Route::post('coyInstAssessment/markSave', [BatteryInstAssessmentController::class, 'markSave']);
    Route::post('coyInstAssessment/removeAllMarks', [BatteryInstAssessmentController::class, 'removeAllMarks']);
    Route::post('coyInstAssessment/unlockRequest', [BatteryInstAssessmentController::class, 'unlockRequest']);
    Route::post('coyInstAssessment/calculateWeight', [BatteryInstAssessmentController::class, 'calculateWeight']);
    Route::post('coyInstAssessment/forwrdedStatus', [BatteryInstAssessmentController::class, 'forwrdedStatus']);




    Route::get('squadInstAssessment', [SquadInstAssessmentController::class, 'index']);
    Route::post('squadInstAssessment/getEvent', [SquadInstAssessmentController::class, 'getEvent']);
    Route::post('squadInstAssessment/getTerm', [SquadInstAssessmentController::class, 'getTerm']);
    Route::post('squadInstAssessment/getCoyRole', [SquadInstAssessmentController::class, 'getCoyRole']);
    Route::post('squadInstAssessment/getSquad', [SquadInstAssessmentController::class, 'getSquadList']);
    Route::post('squadInstAssessment/getData', [SquadInstAssessmentController::class, 'getData']);
    Route::post('squadInstAssessment/getRecruit', [SquadInstAssessmentController::class, 'getRecruit']);
    Route::post('squadInstAssessment/markSave', [SquadInstAssessmentController::class, 'markSave']);
    Route::post('squadInstAssessment/removeAllMarks', [SquadInstAssessmentController::class, 'removeAllMarks']);
    Route::post('squadInstAssessment/unlockRequest', [SquadInstAssessmentController::class, 'unlockRequest']);
    Route::post('squadInstAssessment/calculateWeight', [SquadInstAssessmentController::class, 'calculateWeight']);
    Route::post('allInstAssessment/forwrdedStatus', [SquadInstAssessmentController::class, 'forwrdedStatus']);


    //bonus Management

    //first in any test
    Route::post('firstInAnyTest/filter/', [FirstInAnyTestController ::class, 'filter']);
    Route::get('firstInAnyTest', [FirstInAnyTestController::class, 'index']);
    Route::get('firstInAnyTest/create', [FirstInAnyTestController::class, 'create']);
    Route::post('firstInAnyTest/save', [FirstInAnyTestController::class, 'save']);
    Route::get('firstInAnyTest/{id}/edit', [FirstInAnyTestController::class, 'edit']);
    Route::post('firstInAnyTest/update', [FirstInAnyTestController::class, 'update']);
    Route::delete('firstInAnyTest/{id}', [FirstInAnyTestController::class, 'destroy'])->name('firstInAnyTest.destroy');


    //Best Player In Competition bonus

    Route::post('bestPlayerInCompetition/filter/', [BestPlayerInCompetitionBonusController  ::class, 'filter']);
    Route::get('bestPlayerInCompetition', [BestPlayerInCompetitionBonusController::class, 'index']);
    Route::get('bestPlayerInCompetition/create', [BestPlayerInCompetitionBonusController::class, 'create']);
    Route::post('bestPlayerInCompetition/save', [BestPlayerInCompetitionBonusController::class, 'save']);
    Route::get('bestPlayerInCompetition/{id}/edit', [BestPlayerInCompetitionBonusController::class, 'edit']);
    Route::post('bestPlayerInCompetition/update', [BestPlayerInCompetitionBonusController::class, 'update']);
    Route::delete('bestPlayerInCompetition/{id}', [BestPlayerInCompetitionBonusController::class, 'destroy'])->name('bestPlayerInCompetition.destroy');

    //participation in any competition bonus
    Route::post('participationInCompetition/filter/', [ParticipationInCompetitionController  ::class, 'filter']);
    Route::get('participationInCompetition', [ParticipationInCompetitionController::class, 'index']);
    Route::get('participationInCompetition/create', [ParticipationInCompetitionController::class, 'create']);
    Route::post('participationInCompetition/save', [ParticipationInCompetitionController::class, 'save']);
    Route::get('participationInCompetition/{id}/edit', [ParticipationInCompetitionController::class, 'edit']);
    Route::post('participationInCompetition/update', [ParticipationInCompetitionController::class, 'update']);
    Route::delete('participationInCompetition/{id}', [ParticipationInCompetitionController::class, 'destroy'])->name('participationInCompetition.destroy');


    //Best In Cultural Competition bonus
    Route::post('bestInCulturalOrReligiousCompetition/filter/', [BestInCulturalOrReligiousCompetitionController::class, 'filter']);
    Route::get('bestInCulturalOrReligiousCompetition', [BestInCulturalOrReligiousCompetitionController::class, 'index']);
    Route::get('bestInCulturalOrReligiousCompetition/create', [BestInCulturalOrReligiousCompetitionController::class, 'create']);
    Route::post('bestInCulturalOrReligiousCompetition/save', [BestInCulturalOrReligiousCompetitionController::class, 'save']);
    Route::get('bestInCulturalOrReligiousCompetition/{id}/edit', [BestInCulturalOrReligiousCompetitionController::class, 'edit']);
    Route::post('bestInCulturalOrReligiousCompetition/update', [BestInCulturalOrReligiousCompetitionController::class, 'update']);
    Route::delete('bestInCulturalOrReligiousCompetition/{id}', [BestInCulturalOrReligiousCompetitionController::class, 'destroy'])->name('bestInCulturalOrReligiousCompetition.destroy');

    //Outdoor Exercise ,Drill etc bonus
    Route::post('outdoorExerciseAndOthers/filter/', [OutdoorExerciseAndOthersBonusController::class, 'filter']);
    Route::get('outdoorExerciseAndOthers', [OutdoorExerciseAndOthersBonusController::class, 'index']);
    Route::get('outdoorExerciseAndOthers/create', [OutdoorExerciseAndOthersBonusController::class, 'create']);
    Route::post('outdoorExerciseAndOthers/save', [OutdoorExerciseAndOthersBonusController::class, 'save']);
    Route::get('outdoorExerciseAndOthers/{id}/edit', [OutdoorExerciseAndOthersBonusController::class, 'edit']);
    Route::post('outdoorExerciseAndOthers/update', [OutdoorExerciseAndOthersBonusController::class, 'update']);
    Route::delete('outdoorExerciseAndOthers/{id}', [OutdoorExerciseAndOthersBonusController::class, 'destroy'])->name('outdoorExerciseAndOthers.destroy');




     //Penalty Management
    //Imprisonment System Management

    Route::post('imprisonment/filter/', [ImprisonmentController::class, 'filter']);
    Route::get('imprisonment', [ImprisonmentController::class, 'index']);
    Route::get('imprisonment/create', [ImprisonmentController::class, 'create']);
    Route::get('imprisonment/{id}/edit', [ImprisonmentController::class, 'edit']);
    Route::delete('imprisonment/{id}', [ImprisonmentController::class, 'destroy'])->name('imprisonment.destroy');
    Route::post('imprisonment/recruitSave', [ImprisonmentController::class, 'recruitSave']);
    Route::post('imprisonment/recruitUpdate', [ImprisonmentController::class, 'recruitUpdate']);
    Route::post('imprisonment/create', [ImprisonmentController::class, 'create']);


    //Character Warning System Management

    Route::post('characterWarning/filter/', [CharacterWarningController::class, 'filter']);
    Route::get('characterWarning', [CharacterWarningController::class, 'index']);
    Route::get('characterWarning/create', [CharacterWarningController::class, 'create']);
    Route::get('characterWarning/{id}/edit', [CharacterWarningController::class, 'edit']);
    Route::delete('characterWarning/{id}', [CharacterWarningController::class, 'destroy'])->name('characterWarning.destroy');
    Route::post('characterWarning/recruitSave', [CharacterWarningController::class, 'recruitSave']);
    Route::post('characterWarning/recruitUpdate', [CharacterWarningController::class, 'recruitUpdate']);
    Route::post('characterWarning/create', [CharacterWarningController::class, 'create']);


    //Extra Drill System Management

    Route::post('extraDrill/filter/', [ExtraDrillController::class, 'filter']);
    Route::get('extraDrill', [ExtraDrillController::class, 'index']);
    Route::get('extraDrill/create', [ExtraDrillController::class, 'create']);
    Route::get('extraDrill/{id}/edit', [ExtraDrillController::class, 'edit']);
    Route::delete('extraDrill/{id}', [ExtraDrillController::class, 'destroy'])->name('extraDrill.destroy');
    Route::post('extraDrill/recruitSave', [ExtraDrillController::class, 'recruitSave']);
    Route::post('extraDrill/recruitUpdate', [ExtraDrillController::class, 'recruitUpdate']);
    Route::post('extraDrill/create', [ExtraDrillController::class, 'create']);



    //Absent Record Management

    Route::post('absentRecord/filter/', [AbsentRecordController::class, 'filter']);
    Route::get('absentRecord', [AbsentRecordController::class, 'index']);
    Route::post('absentRecord/getRecruit', [AbsentRecordController::class, 'getRecruit']);
    Route::get('absentRecord/create', [AbsentRecordController::class, 'create']);
    Route::get('absentRecord/{id}/edit', [AbsentRecordController::class, 'edit']);
    Route::delete('absentRecord/{id}', [AbsentRecordController::class, 'destroy'])->name('absentRecord.destroy');
    Route::post('absentRecord/savePenalty', [AbsentRecordController::class, 'savePenalty']);
    Route::post('absentRecord/recruitUpdate', [AbsentRecordController::class, 'recruitUpdate']);
    Route::post('absentRecord/create', [AbsentRecordController::class, 'create']);



    //Start: Bonus Penalty Mks

    Route::get('bonusPenaltyMks', [BonusPenaltyMksController::class, 'index']);
    Route::post('bonusPenaltyMks/getRecruit', [BonusPenaltyMksController::class, 'getRecruit']);
    Route::post('bonusPenaltyMks/save', [BonusPenaltyMksController::class, 'save']);
    Route::post('bonusPenaltyMks/unlockRequest', [BonusPenaltyMksController::class, 'unlockRequest']);
    Route::post('bonusPenaltyMks/forwrdedStatus', [BonusPenaltyMksController::class, 'forwrdedStatus']);
    Route::post('bonusPenaltyMks/bonusPenaltyDetails', [BonusPenaltyMksController::class, 'bonusPenaltyDetails']);
    //End: Bonus Penalty Mks


});


Route::group(['middleware' => ['auth', 'canAny:bn_comd,branch_oic,trg_nco_clerk']], function () {
    //Bn Comd Observation

    Route::get('bnComdObservationMks', [BnComdObservationMksController::class, 'index']);
    Route::post('bnComdObservationMks/getRecruit', [BnComdObservationMksController::class, 'getRecruit']);
    Route::post('bnComdObservationMks/save', [BnComdObservationMksController::class, 'save']);
    Route::post('bnComdObservationMks/unlockRequest', [BnComdObservationMksController::class, 'unlockRequest']);
    Route::post('bnComdObservationMks/forwrdedStatus', [BnComdObservationMksController::class, 'forwrdedStatus']);
});



Route::group(['middleware' => ['auth', 'canAny:dy_comdt,branch_oic,trg_nco_clerk']], function () {

    //Dy Comdt Observation

    Route::get('dyComdtObservationMks', [DyComdtObservationMksController::class, 'index']);
    Route::post('dyComdtObservationMks/getRecruit', [DyComdtObservationMksController::class, 'getRecruit']);
    Route::post('dyComdtObservationMks/save', [DyComdtObservationMksController::class, 'save']);
    Route::post('dyComdtObservationMks/unlockRequest', [DyComdtObservationMksController::class, 'unlockRequest']);
    Route::post('dyComdtObservationMks/forwrdedStatus', [DyComdtObservationMksController::class, 'forwrdedStatus']);
});

Route::group(['middleware' => ['auth', 'canAny:comdt,branch_oic,trg_nco_clerk']], function () {

    Route::get('comdtObservationMks', [ComdtObservationMksController::class, 'index']);
    Route::post('comdtObservationMks/getRecruit', [ComdtObservationMksController::class, 'getRecruit']);
    Route::post('comdtObservationMks/save', [ComdtObservationMksController::class, 'save']);
    Route::post('comdtObservationMks/unlockRequest', [ComdtObservationMksController::class, 'unlockRequest']);
    Route::post('comdtObservationMks/forwrdedStatus', [ComdtObservationMksController::class, 'forwrdedStatus']);
});

//add this routes after assessment routes .....
Route::group(['middleware' => ['auth', 'canAny:branch_oic,trg_nco_clerk']], function () {
    Route::get('mutualAssessment', [MutualAssessmentController::class, 'index']);
    Route::post('mutualAssessment/getRecruit', [MutualAssessmentController::class, 'getRecruit']);
    Route::post('mutualAssessment/save', [MutualAssessmentController::class, 'save']);
    Route::post('mutualAssessment/unlockRequest', [MutualAssessmentController::class, 'unlockRequest']);
    Route::post('mutualAssessment/forwrdedStatus', [MutualAssessmentController::class, 'forwrdedStatus']);


});

// ***************** Report Marks & Wt Distribution to Course Report ***************
Route::group(['middleware' => ['auth', 'allusersreport']], function () {
    // -------------- Report ----------------


    //--------------- Drop Recruit List ----------------------
    Route::post('dropRecruitList/filter/', [DropRecruitListController::class, 'filter']);
    Route::get('dropRecruitList', [DropRecruitListController::class, 'index']);

    Route::post('markWtDistr/getCenter/', [MarkWtDistrReportController::class, 'getCenter']);
    Route::post('markWtDistr/getBatch/', [MarkWtDistrReportController::class, 'getBatch']);
    Route::post('markWtDistr/filter/', [MarkWtDistrReportController::class, 'filter']);
    Route::get('markWtDistr', [MarkWtDistrReportController::class, 'index']);

    Route::get('recruitList', [RecruitListReportController::class, 'index']);
    Route::post('recruitList/filter', [RecruitListReportController::class, 'filter']);
    Route::post('recruitList/getBatch', [RecruitListReportController::class, 'getBatch']);
    Route::post('recruitList/getCenter', [RecruitListReportController::class, 'getCenter']);
    Route::post('recruitList/getTerm', [RecruitListReportController::class, 'getTerm']);
    Route::post('recruitList/getSquad', [RecruitListReportController::class, 'getSquad']);
    Route::post('recruitList/getBattery', [RecruitListReportController::class, 'getBattery']);

    Route::get('squadList', [SquadListReportController::class, 'index']);
    Route::post('squadList/filter', [SquadListReportController::class, 'filter']);
    Route::post('squadList/getBatch', [SquadListReportController::class, 'getBatch']);
    Route::post('squadList/getCenter', [SquadListReportController::class, 'getCenter']);
    Route::post('squadList/getTerm', [SquadListReportController::class, 'getTerm']);
    Route::post('squadList/getBattery', [SquadListReportController::class, 'getBattery']);

    Route::post('recruitBioData/loadRecruitName', [RecruitBioDataReportController::class, 'loadRecruitName']);
    Route::get('recruitBioData/viewReport', [RecruitBioDataReportController::class, 'viewReport']);
    Route::get('recruitBioData', [RecruitBioDataReportController::class, 'index']);
    Route::post('recruitBioData/filter', [RecruitBioDataReportController::class, 'filter']);
    Route::post('recruitBioData/getBatch', [RecruitBioDataReportController::class, 'getBatch']);
    Route::post('recruitBioData/getCenter', [RecruitBioDataReportController::class, 'getCenter']);
    Route::post('recruitBioData/getBattery', [RecruitBioDataReportController::class, 'getBattery']);
    Route::post('recruitBioData/getRecruit', [RecruitBioDataReportController::class, 'getRecruit']);
    Route::get('recruitBioData/docxDownload', [RecruitBioDataReportController::class, 'docxDownload']);


    Route::post('recruitProfile/loadRecruitName', [RecruitProfileReportController::class, 'loadRecruitName']);
    Route::get('recruitProfile/viewReport', [RecruitProfileReportController::class, 'viewReport']);
    Route::get('recruitProfile', [RecruitProfileReportController::class, 'index']);
    Route::post('recruitProfile/filter', [RecruitProfileReportController::class, 'filter']);
    Route::post('recruitProfile/getBatch', [RecruitProfileReportController::class, 'getBatch']);
    Route::post('recruitProfile/getCenter', [RecruitProfileReportController::class, 'getCenter']);
    Route::post('recruitProfile/getRecruit', [RecruitProfileReportController::class, 'getRecruit']);
    Route::post('recruitProfile/getBattery', [RecruitProfileReportController::class, 'getBattery']);

    Route::get('recuitHealthProfile', [RecruitHealthProfileReportController::class, 'index']);
    Route::post('recuitHealthProfile/filter', [RecruitHealthProfileReportController::class, 'filter']);
    Route::get('recuitHealthProfile/viewReport', [RecruitHealthProfileReportController::class, 'viewReport']);


    //course report::
    Route::post('courseReport/loadRecruitName', [CourseReportController::class, 'loadRecruitName']);
    Route::get('courseReport', [CourseReportController::class, 'index']);
    Route::post('courseReport/filter', [courseReportController::class, 'filter']);
    Route::post('courseReport/getBatch', [CourseReportController::class, 'getBatch']);
    Route::post('courseReport/getCenter', [CourseReportController::class, 'getCenter']);
    Route::get('courseReport/reportGenerate/{id}', [CourseReportController::class, 'reportGenerate']);
    Route::post('courseReport/reportGenerate/save', [CourseReportController::class, 'reportGenerateSave']);
    Route::get('courseReport/reportEdit/{id}', [CourseReportController::class, 'reportEdit']);
    Route::post('courseReport/reportEdit/save', [CourseReportController::class, 'reportEditSave']);
    Route::get('courseReport/reportView/{id}', [CourseReportController::class, 'reportView']);
    Route::delete('courseReport/deleteReport/{id}', [CourseReportController::class, 'reportDelete']);
    Route::post('courseReport/getBattery', [CourseReportController::class, 'getBattery']);
    Route::get('courseReport/docxDownload/{id}', [CourseReportController::class, 'docxDownload']);
});


Route::group(['middleware'=>['auth','canAny:rmo,super_admin,branch_oic,trg_nco_clerk,comdt,dy_comdt,bn_comd']],function(){
    Route::get('recuitHealthProfile', [RecruitHealthProfileReportController::class, 'index']);
    Route::post('recuitHealthProfile/filter', [RecruitHealthProfileReportController::class, 'filter']);
    Route::get('recuitHealthProfile/viewReport', [RecruitHealthProfileReportController::class, 'viewReport']);

});


Route::group(['middleware' => ['auth']], function () {
    //---------------- START:: Document Mgt ------------//
    Route::post('document/filter/', [DocumentController::class, 'filter']);
    Route::get('document/download/{id}', [DocumentController::class, 'download']);
    Route::get('document', [DocumentController::class, 'index']);

    //---------------- End:: Document Mgt -----//

    Route::get('/gallery/{id}', [AlbumController::class, 'galleriesList']);
    Route::get('album', [AlbumController::class, 'albumList']);
});




Route::group(['middleware' => ['auth']], function () {

    Route::post('noOfParticular/saveEvent', [NoOfParticularController::class, 'saveEvent']);
    Route::post('noOfParticular/getEvent', [NoOfParticularController::class, 'getEvent']);
    Route::resource('noOfParticular', NoOfParticularController::class);

    Route::post('revisedEvent/saveEvent', [RevisedEventController::class, 'saveEvent']);
    Route::post('revisedEvent/getEvent', [RevisedEventController::class, 'getEvent']);
    Route::resource('revisedEvent', RevisedEventController::class);

    Route::post('revisedNoOfParticular/saveNoOfParticular', [RevisedNoOfParticularController::class, 'saveNoOfParticular']);
    Route::post('revisedNoOfParticular/showNoOfPaticular', [RevisedNoOfParticularController::class, 'showNoOfPaticular']);
    Route::post('revisedNoOfParticular/getEvent', [RevisedNoOfParticularController::class, 'getEvent']);
    Route::resource('revisedNoOfParticular', RevisedNoOfParticularController::class);

    Route::post('revisedParticularToEvent/getEvent', [RevisedParticularToEventController::class, 'getEvent']);
    Route::post('revisedParticularToEvent/getParticular', [RevisedParticularToEventController::class, 'getParticular']);
    Route::post('revisedParticularToEvent/getTradeParticular', [RevisedParticularToEventController::class, 'getTradeParticular']);
    Route::post('revisedParticularToEvent/saveParticular', [RevisedParticularToEventController::class, 'saveParticular']);
    Route::get('revisedParticularToEvent', [RevisedParticularToEventController::class, 'index']);

    Route::post('revisedParticularWtDistr/getEvent', [RevisedParticularWtDistrController::class, 'getEvent']);
    Route::post('revisedParticularWtDistr/getParticular', [RevisedParticularWtDistrController::class, 'getParticular']);
    Route::post('revisedParticularWtDistr/getTradeParticular', [RevisedParticularWtDistrController::class, 'getTradeParticular']);
    Route::post('revisedParticularWtDistr/saveParticular', [RevisedParticularWtDistrController::class, 'saveParticular']);
    Route::post('revisedParticularWtDistr/removeMksAndWt', [RevisedParticularWtDistrController::class, 'removeMksAndWt']);
    Route::get('revisedParticularWtDistr', [RevisedParticularWtDistrController::class, 'index']);

    Route::get('religionWiseSummaryReport', [ReligionWiseSummaryReportController::class, 'index']);
    Route::get('religionWiseSummaryReport/getRectPrint', [ReligionWiseSummaryReportController::class, 'getRectPrint']);
    Route::post('religionWiseSummaryReport/getRect', [ReligionWiseSummaryReportController::class, 'getRect']);
    Route::post('religionWiseSummaryReport/filter', [ReligionWiseSummaryReportController::class, 'filter']);
    Route::post('religionWiseSummaryReport/getBatch', [ReligionWiseSummaryReportController::class, 'getBatch']);
    Route::post('religionWiseSummaryReport/getCenter', [ReligionWiseSummaryReportController::class, 'getCenter']);

    Route::get('maritalStatusReport', [MaritalStatusReportController::class, 'index']);
    Route::get('maritalStatusReport/getRectPrint', [MaritalStatusReportController::class, 'getRectPrint']);
    Route::post('maritalStatusReport/getRect', [MaritalStatusReportController::class, 'getRect']);
    Route::post('maritalStatusReport/filter', [MaritalStatusReportController::class, 'filter']);
    Route::post('maritalStatusReport/getBatch', [MaritalStatusReportController::class, 'getBatch']);
    Route::post('maritalStatusReport/getCenter', [MaritalStatusReportController::class, 'getCenter']);

    Route::get('jobExperiencedList', [JobExperiencedListController::class, 'index']);
    Route::get('jobExperiencedList/getRectPrint', [JobExperiencedListController::class, 'getRectPrint']);
    Route::post('jobExperiencedList/getRect', [JobExperiencedListController::class, 'getRect']);
    Route::post('jobExperiencedList/filter', [JobExperiencedListController::class, 'filter']);
    Route::post('jobExperiencedList/getBatch', [JobExperiencedListController::class, 'getBatch']);
    Route::post('jobExperiencedList/getCenter', [JobExperiencedListController::class, 'getCenter']);

    Route::get('politicallyInvolvedList', [PoliticallyInvolvedListController::class, 'index']);
    Route::get('politicallyInvolvedList/getRectPrint', [PoliticallyInvolvedListController::class, 'getRectPrint']);
    Route::post('politicallyInvolvedList/getRect', [PoliticallyInvolvedListController::class, 'getRect']);
    Route::post('politicallyInvolvedList/filter', [PoliticallyInvolvedListController::class, 'filter']);
    Route::post('politicallyInvolvedList/getBatch', [PoliticallyInvolvedListController::class, 'getBatch']);
    Route::post('politicallyInvolvedList/getCenter', [PoliticallyInvolvedListController::class, 'getCenter']);

    Route::get('rectSkillSetReport', [RectSkillSetReportController::class, 'index']);
    Route::get('rectSkillSetReport/getRectPrint', [RectSkillSetReportController::class, 'getRectPrint']);
    Route::post('rectSkillSetReport/getRect', [RectSkillSetReportController::class, 'getRect']);
    Route::post('rectSkillSetReport/filter', [RectSkillSetReportController::class, 'filter']);
    Route::post('rectSkillSetReport/getBatch', [RectSkillSetReportController::class, 'getBatch']);
    Route::post('rectSkillSetReport/getCenter', [RectSkillSetReportController::class, 'getCenter']);

    Route::get('academicReport', [AcademicReportController::class, 'index']);
    Route::get('academicReport/getRectPrint', [AcademicReportController::class, 'getRectPrint']);
    Route::post('academicReport/getRect', [AcademicReportController::class, 'getRect']);
    Route::post('academicReport/filter', [AcademicReportController::class, 'filter']);
    Route::post('academicReport/getBatch', [AcademicReportController::class, 'getBatch']);
    Route::post('academicReport/getCenter', [AcademicReportController::class, 'getCenter']);

    Route::get('familyStatusReport', [FamilyStatusReportController::class, 'index']);
    Route::get('familyStatusReport/getRectPrint', [FamilyStatusReportController::class, 'getRectPrint']);
    Route::post('familyStatusReport/getRect', [FamilyStatusReportController::class, 'getRect']);
    Route::post('familyStatusReport/filter', [FamilyStatusReportController::class, 'filter']);
    Route::post('familyStatusReport/getBatch', [FamilyStatusReportController::class, 'getBatch']);
    Route::post('familyStatusReport/getCenter', [FamilyStatusReportController::class, 'getCenter']);

    Route::get('dynamicSearch', [DynamicSearchController::class, 'index']);
    Route::post('dynamicSearch/filter', [DynamicSearchController::class, 'filter']);
    Route::post('dynamicSearch/getBatch', [DynamicSearchController::class, 'getBatch']);
    Route::post('dynamicSearch/getCenter', [DynamicSearchController::class, 'getCenter']);
    Route::post('dynamicSearch/getDivisionWiseDistrict', [DynamicSearchController::class, 'getDivisionWiseDistrict']);
    Route::post('dynamicSearch/getDistrictWiseThana', [DynamicSearchController::class, 'getDistrictWiseThana']);

    Route::post('skill/filter/', [SkillController::class, 'filter']);
    Route::resource('skill', SkillController::class);

    Route::post('profession/filter/', [ProfessionController::class, 'filter']);
    Route::resource('profession', ProfessionController::class);

    Route::post('civilCaseCategory/filter/', [CivilCaseCategoryController::class, 'filter']);
    Route::resource('civilCaseCategory', CivilCaseCategoryController::class);

    Route::post('recruitDetails/getDivisionWiseDistrict', [RecruitDetailsController::class, 'getDivisionWiseDistrict']);
    Route::post('recruitDetails/getCountryWiseDivision', [RecruitDetailsController::class, 'getCountryWiseDivision']);
    Route::post('recruitDetails/getDistrictWiseThana', [RecruitDetailsController::class, 'getDistrictWiseThana']);
    Route::post('recruitDetails/getMemberName', [RecruitDetailsController::class, 'getMemberNameById']);

    Route::get('zonalState', [ZonalStateController::class, 'index']);
    Route::get('zonalState/getRectPrint', [ZonalStateController::class, 'getRectPrint']);
    Route::post('zonalState/getRect', [ZonalStateController::class, 'getRect']);
    Route::post('zonalState/filter', [ZonalStateController::class, 'filter']);
    Route::post('zonalState/getBatch', [ZonalStateController::class, 'getBatch']);
    Route::post('zonalState/getCenter', [ZonalStateController::class, 'getCenter']);
    Route::post('zonalState/getDivisionWiseDistrict', [ZonalStateController::class, 'getDivisionWiseDistrict']);
    Route::post('zonalState/getDistrictWiseThana', [ZonalStateController::class, 'getDistrictWiseThana']);


    Route::get('borderDistanceReport', [BorderDistanceReportController::class, 'index']);
    Route::get('borderDistanceReport/getRectPrint', [BorderDistanceReportController::class, 'getRectPrint']);
    Route::post('borderDistanceReport/getRect', [BorderDistanceReportController::class, 'getRect']);
    Route::post('borderDistanceReport/filter', [BorderDistanceReportController::class, 'filter']);
    Route::post('borderDistanceReport/getBatch', [BorderDistanceReportController::class, 'getBatch']);
    Route::post('borderDistanceReport/getCenter', [BorderDistanceReportController::class, 'getCenter']);
    Route::post('borderDistanceReport/getDivisionWiseDistrict', [BorderDistanceReportController::class, 'getDivisionWiseDistrict']);
    Route::post('borderDistanceReport/getDistrictWiseThana', [BorderDistanceReportController::class, 'getDistrictWiseThana']);

    Route::delete('recruitDetails/deleteVerificationInfo', [RecruitDetailsController::class, 'deleteVerificationInfo']);
    Route::post('recruitDetails/getVerificationInfo', [RecruitDetailsController::class, 'getVerificationInfo']);
    Route::post('recruitDetails/saveVerificationInfo', [RecruitDetailsController::class, 'saveVerificationInfo']);

    /*     * * START::Slider Block **** */
    Route::post('slider/filter/', [SliderController::class, 'filter']);
    Route::resource('slider', SliderController::class);
    /*     * * END::Slider Block **** */
    Route::get('eventWiseResultCom', [EventWiseResultComController::class, 'index']);
    Route::post('eventWiseResultCom/filter', [EventWiseResultComController::class, 'filter']);
    Route::post('eventWiseResultCom/getBatch', [EventWiseResultComController::class, 'getBatch']);
    Route::post('eventWiseResultCom/getCenter', [EventWiseResultComController::class, 'getCenter']);
    Route::post('eventWiseResultCom/getEvent', [EventWiseResultComController::class, 'getEvent']);
    Route::post('eventWiseResultCom/getBattery', [EventWiseResultComController::class, 'getBattery']);

      /* Detail event result combined */
      Route::prefix('detailEventWiseResultCom')->group(function () {
        Route::get('/', [DetailEventWiseResultComController::class, 'index']);
        Route::post('/filter', [DetailEventWiseResultComController::class, 'filter']);
        Route::post('/getBatch', [DetailEventWiseResultComController::class, 'getBatch']);
        Route::post('/getEvent', [DetailEventWiseResultComController::class, 'getEvent']);
        Route::post('/getBatteryParticular', [DetailEventWiseResultComController::class, 'getBatteryParticular']);
    });

    Route::get('districtSummary', [DistrictSummaryController::class, 'index']);
    Route::post('districtSummary/filter', [DistrictSummaryController::class, 'filter']);
    Route::post('districtSummary/getRect', [DistrictSummaryController::class, 'getRect']);
    Route::get('districtSummary/getRectPrint', [DistrictSummaryController::class, 'getRectPrint']);
    Route::post('districtSummary/getBatch', [DistrictSummaryController::class, 'getBatch']);
    Route::post('districtSummary/getCenter', [DistrictSummaryController::class, 'getCenter']);

    Route::get('sscHscCom', [SscHscComReportController::class, 'index']);
    Route::post('sscHscCom/filter', [SscHscComReportController::class, 'filter']);
    Route::post('sscHscCom/getBatch', [SscHscComReportController::class, 'getBatch']);
    Route::post('sscHscCom/getCenter', [SscHscComReportController::class, 'getCenter']);

    Route::get('squadAnalysis', [SquadAnalysisController::class, 'index']);
    Route::post('squadAnalysis/filter', [SquadAnalysisController::class, 'filter']);
    Route::post('squadAnalysis/getBatch', [SquadAnalysisController::class, 'getBatch']);
    Route::post('squadAnalysis/getCenterTermSubject', [SquadAnalysisController::class, 'getCenterTermSubject']);
    Route::post('squadAnalysis/getEvent', [SquadAnalysisController::class, 'getEvent']);
    Route::post('squadAnalysis/getSquad', [SquadAnalysisController::class, 'getSquad']);


    Route::get('batteryAnalysis', [BatteryAnalysisController::class, 'index']);
    Route::post('batteryAnalysis/filter', [BatteryAnalysisController::class, 'filter']);
    Route::post('batteryAnalysis/getBatch', [BatteryAnalysisController::class, 'getBatch']);
    Route::post('batteryAnalysis/getTermSubject', [BatteryAnalysisController::class, 'getTermSubject']);
    Route::post('batteryAnalysis/getEvent', [BatteryAnalysisController::class, 'getEvent']);
    Route::post('batteryAnalysis/getBattery', [BatteryAnalysisController::class, 'getBattery']);


    Route::get('armsSvcAnalysis', [ArmsSvcAnalysisController::class, 'index']);
    Route::post('armsSvcAnalysis/filter', [ArmsSvcAnalysisController::class, 'filter']);
    Route::post('armsSvcAnalysis/getBatch', [ArmsSvcAnalysisController::class, 'getBatch']);
    Route::post('armsSvcAnalysis/getCenterEvent', [ArmsSvcAnalysisController::class, 'getCenterEvent']);

    Route::get('reportAnalysis', [ReportAnalysisController::class, 'index']);
    Route::post('reportAnalysis/filter', [ReportAnalysisController::class, 'filter']);
    Route::post('reportAnalysis/getSubject', [ReportAnalysisController::class, 'getSubject']);
    Route::post('reportAnalysis/getBatch', [ReportAnalysisController::class, 'getBatch']);
    Route::post('reportAnalysis/getCenter', [ReportAnalysisController::class, 'getCenter']);
    Route::post('reportAnalysis/getEvent', [ReportAnalysisController::class, 'getEvent']);

    Route::get('recruitPerformance', [RecruitPerformanceController::class, 'index']);
    Route::post('recruitPerformance/filter', [RecruitPerformanceController::class, 'filter']);
    Route::post('recruitPerformance/getEvent', [RecruitPerformanceController::class, 'getEvent']);
    Route::post('recruitPerformance/getSubject', [RecruitPerformanceController::class, 'getSubject']);

    //new report
    Route::get('resultAnalysis', [ResultAnalysisController::class, 'index']);
    Route::post('resultAnalysis/filter', [ResultAnalysisController::class, 'filter']);
    Route::post('resultAnalysis/getBatch', [ResultAnalysisController::class, 'getBatch']);
    Route::post('resultAnalysis/getCenterSubject', [ResultAnalysisController::class, 'getCenterSubject']);
    Route::post('resultAnalysis/getTermBattery', [ResultAnalysisController::class, 'getTermBattery']);
    Route::post('resultAnalysis/getSquad', [ResultAnalysisController::class, 'getSquad']);
    Route::post('resultAnalysis/getEvent', [ResultAnalysisController::class, 'getEvent']);

    Route::get('queryBuilder', [QueryBuilderReportController::class, 'index']);
    Route::post('queryBuilder/filter', [QueryBuilderReportController::class, 'filter']);
    Route::post('queryBuilder/getBatch', [QueryBuilderReportController::class, 'getBatch']);
    Route::post('queryBuilder/getTerm', [QueryBuilderReportController::class, 'getTerm']);
    Route::post('queryBuilder/getEvent', [QueryBuilderReportController::class, 'getEvent']);
    Route::post('queryBuilder/getSquadParticular', [QueryBuilderReportController::class, 'getSquadParticular']);

    Route::post('configuration/getBatch', [ConfigurationController::class, 'getBatch']);
    Route::post('configuration/getCenterSubject', [ConfigurationController::class, 'getCenterSubject']);
    Route::post('configuration/getEvent', [ConfigurationController::class, 'getEvent']);
    Route::post('configuration/saveSubject', [ConfigurationController::class, 'saveSubject']);
    Route::get('configuration', [ConfigurationController::class, 'index']);

    Route::get('subjectState', [SubjectStateController::class, 'index']);
    Route::post('subjectState/filter', [SubjectStateController::class, 'filter']);
    Route::post('subjectState/getBatch', [SubjectStateController::class, 'getBatch']);
    Route::post('subjectState/getCenter', [SubjectStateController::class, 'getCenter']);
    Route::post('subjectState/getEvent', [SubjectStateController::class, 'getEvent']);

    //nominal roll
    Route::get('nominalRoll', [NominalRollReportController::class, 'index']);
    Route::post('nominalRoll/filter', [NominalRollReportController::class, 'filter']);
    Route::post('nominalRoll/getBatch', [NominalRollReportController::class, 'getBatch']);
    Route::post('nominalRoll/getCenter', [NominalRollReportController::class, 'getCenter']);
    Route::post('nominalRoll/getTerm', [NominalRollReportController::class, 'getTerm']);
    Route::post('nominalRoll/getSquad', [NominalRollReportController::class, 'getSquad']);
    Route::post('nominalRoll/getBattery', [NominalRollReportController::class, 'getBattery']);


    //instructor Grade

    Route::get('instructor-grade-report', [instructorGradeAnalysisController::class, 'index']);
    Route::post('instructor-grade-report/filter', [instructorGradeAnalysisController::class, 'filter']);
    Route::post('instructor-grade-report/getBatch', [instructorGradeAnalysisController::class, 'getBatch']);


    Route::get('instructor-trait-report', [InstructorTraitReportController::class, 'index']);
    Route::post('instructor-trait-report/getBatch', [InstructorTraitReportController ::class, 'getBatch']);
    Route::post('instructor-trait-report/filter', [InstructorTraitReportController::class, 'filter']);


    //dashboard setup
    Route::get('dashboardSetup', [DashboardSetupController::class, 'index']);
    Route::post('dashboardSetup/setDashboardLayout', [DashboardSetupController::class, 'setDashboardLayout']);



    // Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // totalBonusPenaltyCount

    Route::get('totalBonusPenaltyCount', [TotalBonusPenaltyCountController::class, 'index']);
});





Route::group(['middleware' => ['auth', 'branchoic']], function () {

    // Route::post('rank/filter/', [RankController::class, 'filter']);
    // Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    // Route::resource('rank', RankController::class);



});

Route::group(['middleware' => ['auth', 'coyClerk']], function () {

    // Route::post('rank/filter/', [RankController::class, 'filter']);
    // Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    // Route::resource('rank', RankController::class);

});


Route::group(['middleware' => ['auth', 'trgNcoClerk']], function () {

    // Route::post('rank/filter/', [RankController::class, 'filter']);
    // Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    // Route::resource('rank', RankController::class);

});


Route::group(['middleware' => ['auth', 'trgCellClerk']], function () {

    // Route::post('rank/filter/', [RankController::class, 'filter']);
    // Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    // Route::resource('rank', RankController::class);

});

Route::group(['middleware' => ['auth', 'comdt']], function () {

    // Route::post('rank/filter/', [RankController::class, 'filter']);
    // Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    // Route::resource('rank', RankController::class);

});

Route::group(['middleware' => ['auth', 'dyComdt']], function () {

    // Route::post('rank/filter/', [RankController::class, 'filter']);
    // Route::post('rank/getOrder/', [RankController::class, 'getOrder']);
    // Route::resource('rank', RankController::class);

});
