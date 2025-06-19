<?php

namespace App\Console\Commands;

use App\Filters\GuardianFilter;
use App\Models\Guardian;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListGuardiansCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'guardians:list
                            {--size=30 : Number of guardians per page}
                            {--search= : Search term for filtering}
                            {--sort= : Sort field}
                            {--order=asc : Sort direction (asc/desc)}
                            {--export : Export results as CSV}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List guardians with pagination and filtering options';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Create filter instance and apply request-like parameters
        $filter = new GuardianFilter([
            'search' => $this->option('search'),
            'sort' => $this->option('sort'),
            'order' => $this->option('order'),
        ]);

        // Get paginated results
        $guardians = Guardian::filter($filter, [])
            ->paginate($this->option('size'));

        if ($this->option('export')) {
            return $this->exportAsCsv($guardians);
        }

        $this->displayResults($guardians);

        return 0;
    }

    /**
     * Display results in a table format
     *
     * @param \Illuminate\Contracts\Pagination\LengthAwarePaginator $guardians
     */
    protected function displayResults($guardians)
    {
        $headers = ['ID', 'Name', 'National ID', 'Phone', 'Email', 'Children Count'];

        $data = $guardians->map(function ($guardian) {
            return [
                $guardian->id,
                $guardian->first_name . ' ' . $guardian->last_name,
                $guardian->national_id,
                $guardian->phone,
                $guardian->email,
                $guardian->children_count ?? $guardian->children()->count(),
            ];
        });

        $this->table($headers, $data);

        $this->line('');
        $this->info("Showing {$guardians->count()} of {$guardians->total()} guardians (Page {$guardians->currentPage()}/{$guardians->lastPage()})");
    }

    /**
     * Export results as CSV
     *
     * @param \Illuminate\Contracts\Pagination\LengthAwarePaginator $guardians
     * @return int
     */
    protected function exportAsCsv($guardians)
    {
        $fileName = 'guardians_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $filePath = storage_path('app/exports/' . $fileName);

        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        $file = fopen($filePath, 'w');

        // Write headers
        fputcsv($file, ['ID', 'First Name', 'Last Name', 'National ID', 'Phone', 'Email', 'Children Count']);

        // Write all data (not just current page)
        Guardian::filter(new GuardianFilter([
            'search' => $this->option('search'),
            'sort' => $this->option('sort'),
            'order' => $this->option('order'),
        ]), [])
            ->withCount('children')
            ->chunk(200, function ($chunkedGuardians) use ($file) {
                foreach ($chunkedGuardians as $guardian) {
                    fputcsv($file, [
                        $guardian->id,
                        $guardian->first_name,
                        $guardian->last_name,
                        $guardian->national_id,
                        $guardian->phone,
                        $guardian->email,
                        $guardian->children_count,
                    ]);
                }
            });

        fclose($file);

        $this->info("Guardians exported successfully to: {$filePath}");
        $this->info("Total exported: " . Guardian::count());

        return 0;
    }
}
