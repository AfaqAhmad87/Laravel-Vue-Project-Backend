<?php
use App\Http\Controllers\api\GetProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;



Route::get('getProfiles',[GetProfileController::class,'index']);
Route::post('addProfiles',[GetProfileController::class,'store']);
Route::put('updateProfile/{id}',[GetProfileController::class,'update']);
Route::delete('deleteProfile/{id}',[GetProfileController::class,'delete']);
Route::get('populateProfile/{id}',[GetProfileController::class,'edit']);
?>
