<?php

namespace App\Console\Commands;

use App\Filters\AttendanceFilter;
use App\Models\Attendance;
use Illuminate\Console\Command;
use Illuminate\Http\Request;

class Test extends Command
{
    protected $signature = 'run:attendance {--size=30 : The pagination size}';
    protected $description = 'Process attendance data';

    public function handle()
    {
        // Create a mock request with any needed query parameters
        $request = new Request([
            // Add any filter parameters you need here
            // 'date_from' => '2023-01-01',
            // 'date_to' => '2023-12-31',
        ]);

        // Initialize the filter with the request
        $filter = new AttendanceFilter($request);

        // Get the size from command option
        $size = (int)$this->option('size');

        // Get filtered attendance
        $list = Attendance::filter($filter)
            ->paginate($size);

        // Display results in console
        $this->table(
            ['ID', 'User ID', 'Date', 'Status'], // Adjust columns as needed
            $list->map(function ($item) {
                return [
                    $item->id,
                    $item->user_id,
                    $item->date,
                    $item->status,
                ];
            })
        );

        return 0;
    }
}
