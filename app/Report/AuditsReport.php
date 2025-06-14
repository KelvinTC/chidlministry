<?php


namespace App\Report;


use App\Audit;
use App\Customer;
use App\Filters\AuditFilter;
use App\Filters\CustomerFilter;
use App\Filters\TransactionFilter;
use App\Filters\UserFilter;
use App\ReportRequest;
use App\Transaction;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Writer\Exception;

class AuditsReport extends BaseReport
{
    public $filter = AuditFilter::class;
    public $model = Audit::class;

    public function statistics($filter , $model , $overrides = []){

        $statistics = [];
        $dateGroup = "%Y-%m-%d";

        $config = [
            'month' => "%Y-%m",
            'week' => "%Y-%m-%V",
            'days' => "%Y-%m-%d",
            'years' => "%Y",
        ];

        foreach ($config as $key => $item)
        {
            if (request()->get('group'))
            {
                if (request()->get('group') == $key)
                {
                    $dateGroup = $item;
                }
            }
        }

        $statistics['total'] = $this->filterStatistics($filter , $model , $overrides)->count();

        $dates = $this->filterStatistics($filter , $model , $overrides)->getQuery()
            ->groupBy([DB::raw("DATE_FORMAT(audits.created_at ,'{$dateGroup}')") , 'event' ])
            ->orderBy(DB::raw("DATE_FORMAT(audits.created_at ,'{$dateGroup}')") , 'asc')
            ->get([DB::raw("DATE_FORMAT(audits.created_at ,'{$dateGroup}') as day"), 'event' ,  DB::raw('count(event) as count') ]);

        $dates = $this->generateChartTableData($dates->toArray() , 'event' , 'day' , 30);
        $statistics['eventGroup'] = $dates;

        $dates = $this->filterStatistics($filter , $model , $overrides)->getQuery()
            ->join('users', 'users.id', '=', 'audits.user_id')
            ->groupBy([DB::raw("DATE_FORMAT(audits.created_at ,'{$dateGroup}')") , 'users.type' ])
            ->orderBy(DB::raw("DATE_FORMAT(audits.created_at ,'{$dateGroup}')") , 'asc')
            ->get([DB::raw("DATE_FORMAT(audits.created_at ,'{$dateGroup}') as day"), 'users.type as state' ,  DB::raw('count(users.type) as count') ]);

        $dates = $this->generateChartTableData($dates->toArray() , 'state' , 'day' , 30);
        $statistics['userGroup'] = $dates;



        return $statistics;
    }

    /**
     * @param Builder $data
     * @return Builder
     */
    public function data($data)
    {
        return $data->with(['user']);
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
        // Generate report

        [$path, $file] = $this->initReport($request);

        $headers = "ID,User,Event,IP,Agent,URL,Old,New,Created at";

        $this->write($file , $headers);

        $data->with(['user']);

        $data->chunk(500, function ($items) use ($file)
        {
            foreach ($items as $item)
            {
                $line  = "";
                $line .= "{$item->id},";

                if ($item->user) {
                    $line .= "{$item->user->name} {$item->user->last_name} - {$item->user->email},";
                } else {
                    $line .= "Root System - root@steward.co.zw,";
                }

                $line .= "{$item->event},";
                $line .= "'{$item->ip_address}',";
                $line .= "'".preg_replace("/(,|')/i" ,'' , $item->user_agent)."',";
                $line .= "'{$item->url}',";

                if (is_array($item->old_values))
                {
                    $a = "'";
                    foreach ($item->old_values as $key => $value)
                    {
                        $a .= "{$key} = {$value} | ";
                    }

                    $line .= $a ."',";

                } else {
                    $line .= "'',";
                }

                if (is_array($item->new_values))
                {
                    $a = "'";
                    foreach ($item->new_values as $key => $value)
                    {
                        $a .= "{$key} = {$value} | ";
                    }

                    $line .= $a ."',";

                } else {
                    $line .= "'',";
                }

                $line .= "{$item->created_at}";

                $this->write($file , $line);
            }
        });

        fclose($file);

        $this->completeReport($request, $path);

        return $request;
    }

}
