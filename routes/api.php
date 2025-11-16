<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\v1\ApiController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:api')->get('/user', function(Request $request) {
    return $request->user()->user_id;
});

//OPEN ROUTES
Route::post('/v1/Register',[ApiController::class,'Register']);
Route::post('/v1/Login',[ApiController::class,'Login']);

//PROTECTED ROUTES
/* Route::middleware('auth:api')->group( function () {
    Route::get('/v1/GetUser/{id}',[ApiController::class,'GetUser']);

}); */

Route::group([
    "middleware" => ["auth:api"]
],function(){
    Route::get('v1/GetUser/{id}',[ApiController::class,'GetUser']);
    Route::get('v1/GetNews',[ApiController::class,'GetNews']);
    Route::get('v1/GetMemberList',[ApiController::class,'GetMemberList']);
    Route::DELETE('v1/DeleteMember/{id}',[ApiController::class,'DeleteMember']);
    Route::post('/v1/AddMember',[ApiController::class,'AddMember']);
    Route::get('v1/Logout',[ApiController::class,'Logout']);
});















/* Route::post('v1/Register', [RegisterController::class, 'Register']);
Route::post('v1/Login', [RegisterController::class, 'Login']);

Route::middleware('auth:api')->group( function () {
    //Route::resource('products', ProductController::class);
}); */


/* Route::middleware('auth:api')->get('/user', function(Request $request) {
    return $request->user();
}); */



//Route::GET('v1/CheckUser',[ApiController::class,'CheckUser']);


/* Route::GET('v1/GetNews',[ApiController::class,'GetNews']);
Route::GET('v1/GetUser/{id}',[ApiController::class,'GetUser']);
Route::GET('v1/GetMemberList',[ApiController::class,'GetMemberList']);
Route::GET('v1/DeleteMember/{id}',[ApiController::class,'DeleteMember']); */


/* Route::group(['middleware' => 'auth:api'], function(){
    //Route::post('get-details', 'API\PassportController@getDetails');
    //Route::GET('v1/GetNews',[ApiController::class,'GetNews']);
    Route::GET('v1/GetNews',[ApiController::class,'GetNews']);
    Route::GET('v1/GetUser/{id}',[ApiController::class,'GetUser']);
    Route::GET('v1/GetMemberList',[ApiController::class,'GetMemberList']);
    Route::GET('v1/DeleteMember/{id}',[ApiController::class,'DeleteMember']);
}); */


//-------------------------------------------------------------------------------------

/* Route::group(['namespace' => 'Api', 'prefix' => 'v1'], function () {
    Route::POST('Register', [ApiController::class,'Register']);
    Route::POST('CheckUser',[ApiController::class,'CheckUser']);
    Route::GET('GetNews',[ApiController::class,'GetNews']);
    Route::GET('GetUser/{id}',[ApiController::class,'GetUser']);
    Route::GET('GetMemberList',[ApiController::class,'GetMemberList']);
    Route::GET('DeleteMember/{id}',[ApiController::class,'DeleteMember']);
    //Route::post('logout', [AuthenticationController::class, 'destroy'])->middleware('auth:api');
}); */

//--------------------------------------------------------------------------------------

/* Route::POST('v1/Register', [ApiController::class,'Register']);
Route::GET('v1/CheckUser',[ApiController::class,'CheckUser']);

Route::middleware('auth:api')->group( function () {
    Route::GET('v1/GetNews',[ApiController::class,'GetNews']);
    Route::GET('v1/GetUser/{id}',[ApiController::class,'GetUser']);
    Route::GET('v1/GetMemberList',[ApiController::class,'GetMemberList']);
    Route::GET('v1/DeleteMember/{id}',[ApiController::class,'DeleteMember']);
});
 */
//--------------------------------------------------------------------------------------


/* Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
}); */





/* Route::controller(UserController::class)->group(function(){
    Route::post('Api/Register', 'Register');
    Route::post('Api/Login', 'Login');
}); */

/* Route::middleware('auth:sanctum')->group( function () {
    Route::resource('Api/products', ProductController::class);
}); */
