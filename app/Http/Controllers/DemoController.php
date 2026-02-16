<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\DemoController;
use App\Models\Profiles;
use Pest\Plugins\Profile;

class DemoController extends Controller
{
    function index(Request $request){
       //$users=User::all();
       //return $users;
       //return response()->json($users);
       // $users=User::find(3);
        //$users->name="sharif";
       //$users->email="shariful8254@gmail.com";
       // $users->save();
        //return $users;

        //$user =User::where('name','=','sharif')->get();
        //$users=User::whereName('sharif')->get();
       // return $users;

       // $user =User::where('name','like','%doe%')->get();
      // $users=User:: where('email','like','%example.net')->get();
      //return response($users);
     //$users = User::whereIn('id', [3,6,9])->get();
     //return response()->json($users);
   //$users = User::findOrFail(20);
  //  return $users;
    }

   function profileEntry(Request $request){
   $profile = profiles::create([
       'bio' => 'This is bio',
       'user_Id' => 2
   ]);
  //return $profile;
   }
function update(Request $request)
{
 $profile = profiles:: find(1);
  $profile->bio ='Amazing bio';
  $profile->save();
 // return $profile;
}
function relation(){
   // $user = User::find(1);
   // $profile= $user->profile();
   // return $user;
 //$user = User::with('profile')->find(1);
//return $user;
}




}
