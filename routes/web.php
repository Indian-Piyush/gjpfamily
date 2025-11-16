<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\APIController\ApiController;

use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\RegisterController;
use App\Http\Controllers\Admin\AdminDashboard;
use App\Http\Controllers\Admin\AdminFamilyMembers;
use App\Http\Controllers\Admin\News\NewsController;
use App\Http\Controllers\Admin\User\UserRoles;
use App\Http\Controllers\Admin\Reports\AdminReports;
use App\Http\Controllers\Admin\Master\CountryController;
use App\Http\Controllers\Admin\Master\StateController;
use App\Http\Controllers\Admin\Master\CityController;

use App\Http\Controllers\User\UserDashboard;
use App\Http\Controllers\User\FamilyDetails;
use App\Http\Controllers\User\News\NewsAnnouncements;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('Login');

Route::GET('/Register',[RegisterController::class,'index'])->name('Register');
Route::POST('/RegisterUser',[RegisterController::class,'RegisterUser'])->name('RegisterUser');
Route::POST('/VerifyLogin',[LoginController::class,'VerifyLogin'])->name('VerifyLogin');




Route::group(['middleware'=>['AuthCheck']],function(){
    Route::GET('/Logout',[LoginController::class,'logout'])->name('Admin.Logout');
    Route::GET('/Admin/Dashboard',[AdminDashboard::class,'index'])->name('Admin.Dashboard');

    Route::GET('/Admin/FamilyMembers',[AdminFamilyMembers::class,'index'])->name('Admin.FamilyMembers');
    Route::GET('Admin/EditFamilyMembers/{id}',[AdminFamilyMembers::class,'edit'])->name('Admin.EditFamilyMembers');
    Route::POST('Admin/UpdateFamilyMembers/{id}',[AdminFamilyMembers::class,'update'])->name('Admin.UpdateFamilyMembers');
    Route::GET('Admin/DeleteFamilyMembers/{id}',[AdminFamilyMembers::class,'destroy'])->name('Admin.DeleteFamilyMembers');

    Route::GET('Admin/Reports/FamilyMembers',[AdminReports::class,'FamilyMembersReport'])->name('Admin.Reports.FamilyMembers');

    Route::GET('Admin/ViewFamilyData/{id}',[AdminFamilyMembers::class,'ViewFamilyData'])->name('Admin.ViewFamilyData');

    Route::GET('Admin/News/NewsAnnouncements',[NewsController::class,'index'])->name('Admin.News');

    Route::POST('Admin/News/AddNews',[NewsController::class,'create'])->name('Admin.AddNews');
    Route::GET('Admin/News/EditNews/{id}',[NewsController::class,'edit'])->name('Admin.EditNews');
    Route::POST('Admin/News/UpdateNews/{id}',[NewsController::class,'update'])->name('Admin.UpdateNews');
    Route::GET('Admin/News/DeleteNews/{id}',[NewsController::class,'destroy'])->name('Admin.DeleteNews');

    Route::GET('Admin/Master/Country',[CountryController::class,'index'])->name('Admin.Country');
    Route::POST('Admin/Master/SaveCountry',[CountryController::class,'create'])->name('Admin.SaveCountry');
    Route::GET('Admin/Master/EditCountry/{id}',[CountryController::class,'edit'])->name('Admin.EditCountry');
    Route::POST('Admin/Master/UpdateCountry/{id}',[CountryController::class,'update'])->name('Admin.UpdateCountry');
    Route::GET('Admin/Master/DeleteCountry/{id}',[CountryController::class,'destroy'])->name('Admin.DeleteCountry');

    Route::GET('Admin/Master/State',[StateController::class,'index'])->name('Admin.State');
    Route::POST('Admin/Master/SaveState',[StateController::class,'create'])->name('Admin.SaveState');
    Route::GET('Admin/Master/EditState/{id}',[StateController::class,'edit'])->name('Admin.EditState');
    Route::POST('Admin/Master/UpdateState/{id}',[StateController::class,'update'])->name('Admin.UpdateState');
    Route::GET('Admin/Master/DeleteState/{id}',[StateController::class,'destroy'])->name('Admin.DeleteState');

    Route::GET('Admin/Master/City',[CityController::class,'index'])->name('Admin.City');
    Route::POST('Admin/Master/SaveCity',[CityController::class,'create'])->name('Admin.SaveCity');
    Route::GET('Admin/Master/EditCity/{id}',[CityController::class,'edit'])->name('Admin.EditCity');
    Route::POST('Admin/Master/UpdateCity/{id}',[CityController::class,'update'])->name('Admin.UpdateCity');
    Route::GET('Admin/Master/DeleteCity/{id}',[CityController::class,'destroy'])->name('Admin.DeleteCity');


    Route::GET('/Admin/Master/UserRoles',[UserRoles::class,'index'])->name('Admin.User.UserRoles');
    Route::POST('/Admin/Master/SaveUserRoles',[UserRoles::class,'create'])->name('Admin.User.SaveUserRoles');
    Route::GET('/Admin/Master/EditUserRoles/{id}',[UserRoles::class,'edit'])->name('Admin.User.EditUserRoles');
    Route::POST('/Admin/Master/UpdateUserRoles/{id}',[UserRoles::class,'update'])->name('Admin.User.UpdateUserRoles');
    Route::GET('/Admin/Master/DeleteUserRoles/{id}',[UserRoles::class,'destroy'])->name('Admin.User.DeleteUserRoles');

    Route::GET('/User/Dashboard',[UserDashboard::class,'index'])->name('User.Dashboard');

    Route::GET('/User/FamilyDetails',[FamilyDetails::class,'index'])->name('User.FamilyDetails');
    Route::POST('/User/SaveFamilyDetails',[FamilyDetails::class,'create'])->name('User.SaveFamily');
    Route::GET('/User/EditFamilyDetails/{id}',[FamilyDetails::class,'edit'])->name('User.EditFamilyDetails');
    Route::POST('/User/UpdateFamilyDetails/{id}',[FamilyDetails::class,'update'])->name('User.UpdateFamilyDetails');
    Route::GET('/User/DeleteFamilyDetails/{id}',[FamilyDetails::class,'destroy'])->name('User.DeleteFamilyDetails');



    Route::GET('/User/News/NewsAnnouncements',[NewsAnnouncements::class,'index'])->name('User.NewsAnnouncement');
});



