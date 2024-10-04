<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ClearTemporaryStorage extends Command
{
    protected $signature = 'storage:tmp-clear';

    protected $description = 'Delete files in the tmp disk that are older than 24 hours';

    public function handle()
    {
        $tmp = Storage::disk('tmp');

        $files = $tmp->allFiles();

        $now = Carbon::now();

        $count = 0;

        foreach ($files as $file) {

            $lastModified = Carbon::createFromTimestamp($tmp->lastModified($file));

            if ($lastModified->diffInHours($now) > 24) {

                $count++;

                $tmp->delete($file);
            }
        }

        if ($count > 0) {
            $this->components->info('Old temporary files deleted successfully [' . $count . '].');
        } else {
            $this->components->info('Old temporary files not found.');
        }
    }
}
