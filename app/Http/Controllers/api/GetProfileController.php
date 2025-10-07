<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class GetProfileController extends Controller
{
    public function index(){
    return Profile::all();
    }

    public function store(Request $request){

        $store=$request->validate([
         'name'=>'required',
         'description'=>'required',
         'age'=>'required|numeric'
        ]);
        return Profile::create($store);
    }

public function update(Request $request,$id){
    $profiles=Profile::findOrFail($id);

    $validated=$request->validate([
        'name'=>'required',
        'description'=>'required',
        'age'=>'required|numeric'

    ]);
    $profiles->update($validated);

    return response()->json([
        'Message'=>'Updated Succesfully !',
        'date'=>$profiles
    ],200);
}
public function edit($id){
   $profile=Profile::find($id);
   return response()->json([
    'data'=>$profile
   ],200);
}

public function delete($id){
$delete=Profile::find($id);
$delete->delete();
return response()->json([
    'Message'=>"Deleted Succesfully"
],200);
}
}
