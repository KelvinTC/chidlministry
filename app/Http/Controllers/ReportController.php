<?php

namespace App\Http\Controllers;


use App\Models\Audit;
use App\Filters\AuditFilter;
use App\Filters\core\ModelFilter;
use App\Filters\ReportFilter;
use App\Filters\ReportRequestFilter;
use App\Jobs\ExportReport;
use App\Models\Report;
use App\Models\ReportRequest;
use App\Report\AuditsReport;
use App\Report\UserReport;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;

class ReportController extends Controller
{
    public function index(ReportFilter $filter)
    {
        return api()->data('reports' , Report::filter($filter)->paginate(request('size') ?? 30 ))->build();
    }


    public function queue(ReportRequestFilter $filter)
    {
        return api()
                ->data('queue' , ReportRequest::filter($filter)->with(['report', 'user'])->paginate(request('size') ?? 30 ))
            ->build();
    }

    public function view(Report $model)
    {
         return api()->data('report' , $model)->build();
    }

    /**
     * @param Report $model
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function data(Report $model)
    {
        /** @var UserReport $service */
        $service = app()->make($model->class);

        $filter = app()->make($service->filter);

        $model = app()->make($service->model);
        $startDate = now()->subMonth();
        if (request()->get('startDate') != null)
        {
            $startDate = carbon(request()->get('startDate'));
        }

        $data = $this->filtered($filter , $model);

        $data = $service->data($data);
        $statistics = $service->statistics($filter,$model , [
            'startDate' => $startDate->format('Y-m-d')
        ]);

        $paginated = $data->paginate(request('size') ?? 30 );

        return api()->data('data' , $paginated)->data('statistics' , $statistics)->build();
    }

    /**
     * @param Report $model
     * @return JsonResponse
     * @throws BindingResolutionException
     */
    public function generate(Report $model)
    {
        /** @var UserReport $service */
        $service = app()->make($model->class);

        $filter = app()->make($service->filter);
        $a = app()->make($service->model);

        /** @var Builder $data */
        $data = $this->filtered($filter , $a);

        /** @var ReportRequest $request */
        $request = ReportRequest::query()->create([
            'user_id' => auth()->id(),
            'report_id' => $model->id,
            'start' => now(),
        ]);

        dispatch(new ExportReport($request , $model , request()->all()));

        return api()->data('download' , $request)->build('Report was sent to queue');
    }

    public function download(ReportRequest $model)
    {

        $path = public_path($model->path);
        if (File::exists($path))
        {
            return response()->download($path);
        }

        return 'File Not Found';
    }

    /**
     * @param $filter
     * @param ModelFilter $model
     * @param array $overrides
     * @return Builder
     */
    private function filtered($filter , $model , $overrides = [])
    {
        return $model::filter($filter , $overrides);
    }

}
