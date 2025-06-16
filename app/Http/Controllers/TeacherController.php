<?php

namespace App\Http\Controllers;

use App\Filters\ClassesFilter;
use App\Filters\TeacherFilter;
use App\Models\Classes;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class TeacherController extends Controller
{
    /**
     * @param TeacherFilter $filter
     * @return JsonResponse
     */
    public function index(TeacherFilter $filter)
    {
        $list = Teacher::filter($filter, [
        ])->with(['teacher', 'children'])->paginate(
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
            'name' => ['required'],
            'grade_level' => ['required'],
            'teacher_id' => ['required', 'exists:teachers,id'],
        ]);

        $model = Classes::create([
            'name' => $request->get('name'),
            'grade_level' => $request->get('grade_level'),
            'teacher_id' => $request->get('teacher_id'),
        ]);

        return api()->data('model', $model)->build('Class was created successfully');
    }

    public function update(Request $request, Classes $model)
    {
        $request->validate([
            'name' => ['required'],
            'grade_level' => ['required'],
            'teacher_id' => ['required', 'exists:teachers,id'],
        ]);

        $model->update([
            'name' => $request->get('name'),
            'grade_level' => $request->get('grade_level'),
            'teacher_id' => $request->get('teacher_id'),
        ]);

        return api()->data('model', $model)->build('Class was updated successfully');
    }

    public function view(Classes $model)
    {
        $model->load(['teacher', 'children', 'children.guardians']);
        return api()->data('model', $model)->build();
    }
}
