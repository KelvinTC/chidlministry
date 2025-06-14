<?php

namespace App\Http\Controllers;

use App\Filters\UserFilter;
use App\Jobs\WelcomeUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\JsonResponse;

class UserController extends Controller
{
    /**
     * @param UserFilter $filter
     * @return JsonResponse
     */
    public function index(UserFilter $filter)
    {
        $list = User::filter($filter, [
        ])->paginate(
            request()->get('size')
                ? request()->get('size')
                : 30
        );

        return api()
            ->data('list' , $list)
            ->build();
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'phone' => ['required'],
            'last_name' => ['required'],
            'email' => ['required', 'unique:users,email'],
            'password' => ['required'],
        ]);

        /** @var User $model */
        $model = User::query()->create([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
            'two_factor' => $request->get('two_factor'),
            'password' => Hash::make($request->get('password')),
            'password_reset' => now(),
        ]);

        $model->roles()->sync($request->get('roles'));

        dispatch(new WelcomeUser($model , $request->get('password')));

        return api()->data('model', $model)->build('User was created successfully');

    }

    public function update(Request $request , User $model)
    {

        $request->validate([
            'name' => ['required'],
            'phone' => ['required'],
            'last_name' => ['required'],
            'email' => ['required',  'unique:users,email,'.$model->id],
        ]);

        $model->update([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
            'two_factor' => $request->get('two_factor'),
        ]);


        $model->roles()->sync($request->get('roles'));

        return api()->data('model', $model)->build('User was updated successfully');

    }


    public function view(User $model)
    {
        $model->load(['roles']);
        return api()->data('model' , $model)->build();
    }

    public function activate(User $model)
    {
        $model->update([
            'status' =>  true
        ]);

        return api()->data('model' , $model)->build("User was successfully activated");
    }


    public function deactivate(User $model)
    {
        $model->update([
            'status' =>  false
        ]);

        return api()->data('model' , $model)->build("User was successfully de-activated");
    }

    public function reset(User $model)
    {
        $phrase = Str::random(8);
        $password = Hash::make($phrase);

        $model->update([
            'password_reset' => now(),
            'password' => $password
        ]);

        dispatch(new WelcomeUser($model , $phrase));
        return api()->data('model' , $model)->build("User reset was successful");
    }

    public function profile()
    {
        /** @var User $model */
        $model = auth()->user();
        $model->load(['roles']);
        return api()->data('model' , $model)->build();
    }

    public function profileUpdate(Request $request)
    {
        /** @var User $model */
        $model = auth()->user();

        $request->validate([
            'name' => ['required'],
            'phone' => ['required'],
            'last_name' => ['required'],
            'email' => ['required',  'unique:users,email,'.$model->id],
        ]);

        $model->update([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
            'two_factor' => $request->get('two_factor'),
        ]);

        return api()->data('model' , $model)->build("Profile was successfully updated");

    }

}
