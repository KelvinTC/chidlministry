<?php


namespace App\Report;


use App\Filters\UserFilter;
use App\Models\User;
use App\Models\ReportRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Exception;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class UserReport extends BaseReport
{
    public $filter = UserFilter::class;
    public $model = User::class;

    public function statistics($filter , $model  , $overrides = []){

        $statistics = [];
        $statistics['total'] = $this->filterStatistics($filter , $model , $overrides)->count();
        return $statistics;
    }

    /**
     * @param Builder $data
     * @return Builder
     */
    public function data($data){
        return $data;
    }

    /**
     * @param ReportRequest $request
     * @param Builder $data
     * @return ReportRequest
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    public function export($request, Builder $data)
    {

        [$path, $file] = $this->initReport($request);

        $headers = 'ID,Name,Last Name,Email,Status,Permission,Created at';

        $this->write($file , $headers);

        $data->chunk(500, function ($items) use ($file)
        {
            foreach ($items as $item)
            {
                /** @var User $item */
                $permission = $item->getPermissionNames()->implode(' ');
                $line = "{$item->id},{$item->name},{$item->last_name},{$item->email},{$item->status}, {$permission},{$item->created_at}";
                $this->write($file , $line);
            }
        });

        fclose($file);

        $this->completeReport($request, $path);

        return $request;

    }


}
