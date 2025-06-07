<?php

namespace App\Http\Controllers;

use App\Filters\ChildFilter;
use App\Models\Child;
use App\Models\Classes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\JsonResponse;

class ChildController extends Controller
{
    /**
     * @param ChildFilter $filter
     * @return JsonResponse
     */
    public function index(ChildFilter $filter)
    {
        $list = Child::filter($filter, [
        ])->with(['class', 'guardians'])->paginate(
            request()->get('size') ? request()->get('size') : 30
        );

        return api()
            ->data('list', $list)
            ->build();
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'date_of_birth' => ['required', 'date'],
            'class_id' => ['required', 'exists:classes,id'],
        ]);

        $model = Child::create([
            'first_name' => $request->get('first_name'),
            'last_name' => $request->get('last_name'),
            'date_of_birth' => $request->get('date_of_birth'),
            'class_id' => $request->get('class_id'),
//            'photo' => $request->get('photo'),
            'status' => 'active'
        ]);

        if ($request->has('guardians')) {
            $model->guardians()->sync($request->get('guardians'));
        }

        return api()->data('model', $model)->build('Child was created successfully');
    }

    public function update(Request $request, Child $model)
    {
        $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'date_of_birth' => ['required', 'date'],
            'class_id' => ['required', 'exists:classes,id'],
        ]);

        $model->update([
            'first_name' => $request->get('first_name'),
            'last_name' => $request->get('last_name'),
            'date_of_birth' => $request->get('date_of_birth'),
            'class_id' => $request->get('class_id'),
        ]);

        if ($request->has('guardians')) {
            $model->guardians()->sync($request->get('guardians'));
        }

        return api()->data('model', $model)->build('Child was updated successfully');
    }

    public function view(Child $model)
    {
        $model->load(['class', 'guardians', 'attendances']);
        return api()->data('model', $model)->build();
    }

    public function activate(Child $model)
    {
        $model->update([
            'status' => 'active'
        ]);

        return api()->data('model', $model)->build("Child was successfully activated");
    }

    public function deactivate(Child $model)
    {
        $model->update([
            'status' => 'inactive'
        ]);

        return api()->data('model', $model)->build("Child was successfully deactivated");
    }
}
