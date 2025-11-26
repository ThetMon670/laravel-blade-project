<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
// use Doctrine\Inflector\Rules\English\Rules;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $customers = Customer::with('user')->get();
        return view('admin.customers.index',compact('customers'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function find(Request $request)
    {
        $search = $request->search;
        $customers = Customer::where(function($query) use ($search){
            $query->where('name','like',"%$search%")
            ->orwhere('phone_number','like',"%$search%")
            ->orwhere('date_of_birth','like',"%$search%");
        })
        ->orWhereHas('user',function($query) use ($search)
        {
             $query->where('email','like',"%$search%");
        })
        ->get();
        return view('admin.customers.index',compact('customers'));

    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $customers = Customer::find($id);
        $users = User::find($customers->user_id);
        return view('admin.customers.edit', compact('customers','users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $validated=$request->validate([
            'name'=>['required','string','max:255'],
            'email'=>['required','string','email','max:255',
                    Rule::unique('users','email')->ignore($customer->user->id)],
            'password'=>['nullable','string',Password::defaults()],
            'date_of_birth'=>['required','date','before:2008-01-01'],
            'phone_number'=>['required','string',
                             Rule::unique('customers','phone_number')->ignore($customer->id)],
        ]); 
        $customer->update([
            'name'=>$validated['name'],
            'date_of_birth'=>$validated['date_of_birth'],
            'phone_number'=>$validated['phone_number'],
        ]);
        $user = $customer->user;
        $user->email = $validated['email'];
        if(!empty($validated['password']))
        {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();
        return redirect()->route('admin.customers.index')
        ->with('info','The customer updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($customerId, $userId)
    {
        $users=User::find($userId);
        if($users)
        {
            $users->delete();
        }
        $customers=Customer::find($customerId);
        if ($customers) {
            $customers->delete();
        }
        return redirect()->route('admin.customers.index')
        ->with('error','The customer deleted successfully');

    }
}