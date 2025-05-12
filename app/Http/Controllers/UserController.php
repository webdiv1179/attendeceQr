<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //

    public function index(Request $request)
    {


        $Users = User::latest()->paginate(10);

        return view('Dashboards.Users.index', compact('Users'));
    }
    public function create()
    {

        $action = route('Users.store');
        $User = new User();
        return view(
            'Dashboards.Users.form',
            compact('action', 'User')
        );
    }
    public function store(UserRequest $request)
    {

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = 'imgs/' . $request->file('image')->store('Users', 'imgs');
        }

        $data['password'] = Hash::make($data['password']);
        $admin = User::create($data);

        // Alert::success('Success', 'Users created successfully');

        return redirect()->route('Users.index');
    }
    public function edit(User $User)
    {

        $action = route('Users.update', $User);
        $method = true;
        return view(
            'Dashboards.Users.form',
            compact('User', 'action', 'method')
        );
    }


    public function update(UserRequest $request, $id)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = 'imgs/' . $request->file('image')->store('Users', 'imgs');
        }



        if (!$request->filled('password')) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $admin = User::findOrFail($id);
        $admin->update($data);


        // Alert::success('Success', 'Users Updated successfully');

        return redirect()->route('Users.index');
    }
    public function destroy($id)
    {

        $Users = User::findOrFail($id);
        $Users->delete();
        //   Alert::success('Success', 'Users Deleted successfully');


        return redirect()->route('Users.index');
    }
}
