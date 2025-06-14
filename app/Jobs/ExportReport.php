<?php

namespace App\Jobs;

use App\Filters\core\HasModelFilter;
use App\Filters\core\ModelFilter;
use App\Report\UserReport;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use PhpOffice\PhpSpreadsheet\Writer\Exception;

class ExportReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $model;
    public $data;
    public $request;

    /**
     * Create a new job instance.
     *
     * @param $request
     * @param $model
     * @param $data
     */
    public function __construct($request ,$model , $data)
    {
        $this->model = $model;
        $this->request = $request;
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws BindingResolutionException
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    public function handle()
    {
        $model = $this->model;
        $request = $this->request;
        $data =  $this->data;

        /** @var UserReport $service */
        $service = app()->make($model->class);

        /** @var ModelFilter $filter */
        $filter = app()->make($service->filter);

        /** @var User|HasModelFilter $model */
        $model = app()->make($service->model);

        /** @var Builder $data */
        $data = $model::filter($filter , $data);
        $service->export($request, $data);

    }

    public function tags()
    {
        return ['reports'];
    }
}
