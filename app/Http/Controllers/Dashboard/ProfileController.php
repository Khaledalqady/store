<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Languages;
use Symfony\Component\Intl\Locales;

class ProfileController extends Controller
{
    public function edit(){

        $user = Auth::user();
        return view('dashboard.profile.edit', [
            'user' => $user,
            'countries' => Countries::getNames(),
            'locales' => Languages::getNames(),
        ]);
    }

    public function update(Request $request){

        $request->validate([
            'first_name' => ['required','string', 'max:255'],
            'last_name' => ['required','string', 'max:255'],
            'birthday' =>['nullable','date', 'before:today'],
            'gender' => ['in:male,female'],
            'country' => ['required','string','size:2']
        ]);

         if (!empty($request['birthday'])) {
        $request['birthday'] = \Carbon\Carbon::parse($request['birthday'])->format('Y-m-d');
    }
        $user = $request->user();

        $user->profile->fill($request->all())->save();

        return redirect()->route('dashboard.profile.edit')
        ->with('success','profile updated');

        // $profile = $user->profile;
        // if( $profile->user_id){
        //     $user->profile->update($request->all());
        // }else{
        //     // $request->merge([
        //     //     'user_id' =>$user->id,
        //     // ]);
        //     // Profile::create($request->all());

        //     $user->profile()->create($request->all());
        // }
        
    }
}
