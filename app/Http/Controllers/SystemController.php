<?php

namespace App\Http\Controllers;

use App\Filters\SystemFilter as Filter;
use App\Models\System as Model;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function index(Filter $filter)
    {
        $users = Model::filter($filter, [
        ])->paginate(
            request()->get('size')
                ? request()->get('size')
                : 30
        );

        return api()
            ->data('list' , $users)
            ->build();
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'value' => ['required'],
        ]);

        /** @var Model $model */
        $model = Model::query()->create([
            'name' => $request->get('name'),
            'value' => $request->get('value'),
            'description' => $request->get('description'),
        ]);

        return api()->data('model', $model)->build('System was created successfully');

    }

    public function update(Request $request , Model $model)
    {
        $request->validate([
            'name' => ['required'],
            'value' => ['required'],
        ]);

        $model->update([
            'name' => $request->get('name'),
            'value' => $request->get('value'),
            'description' => $request->get('description'),
        ]);

        return api()->data('model', $model)->build('System was updated successfully');
    }

    public function view(Model $model)
    {
        return api()->data('model' , $model)->build();
    }

}
