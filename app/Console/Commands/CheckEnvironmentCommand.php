<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CheckEnvironmentCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-env';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify environment readiness for local PC (XAMPP) and cPanel hosting';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('====================================================');
        $this->info(' Bogura Environment Compatibility Diagnostic Tool ');
        $this->info('====================================================');
        $this->newLine();

        $allPassed = true;

        // 1. PHP Version
        $phpVersion = PHP_VERSION;
        $phpOk = version_compare($phpVersion, '8.2.0', '>=');
        $this->line(sprintf('PHP Version: %s [%s]', $phpVersion, $phpOk ? '<fg=green>PASS</>' : '<fg=red>FAIL (Requires >= 8.2)</>'));
        if (!$phpOk) $allPassed = false;

        // 2. Required PHP Extensions
        $requiredExtensions = ['pdo', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'curl', 'fileinfo'];
        $missingExtensions = [];
        foreach ($requiredExtensions as $ext) {
            if (!extension_loaded($ext)) {
                $missingExtensions[] = $ext;
            }
        }
        if (empty($missingExtensions)) {
            $this->line('Core PHP Extensions: [<fg=green>ALL LOADED</>]');
        } else {
            $this->line('Core PHP Extensions: [<fg=red>MISSING: ' . implode(', ', $missingExtensions) . '</>]');
            $allPassed = false;
        }

        // 3. Storage & Cache Permissions
        $writablePaths = [
            'storage/framework' => storage_path('framework'),
            'storage/logs' => storage_path('logs'),
            'bootstrap/cache' => base_path('bootstrap/cache'),
        ];
        foreach ($writablePaths as $label => $path) {
            $isWritable = is_writable($path);
            $this->line(sprintf('Writable %s: [%s]', $label, $isWritable ? '<fg=green>OK</>' : '<fg=red>NOT WRITABLE</>'));
            if (!$isWritable) $allPassed = false;
        }

        // 4. Database Connection
        $dbDriver = config('database.default');
        try {
            DB::connection()->getPdo();
            $this->line(sprintf('Database Connection (%s): [<fg=green>CONNECTED</>]', $dbDriver));
        } catch (\Exception $e) {
            $this->line(sprintf('Database Connection (%s): [<fg=red>FAILED: %s</>]', $dbDriver, $e->getMessage()));
            $allPassed = false;
        }

        // 5. Dual Hosting Routing (.htaccess & index.php)
        $rootHtaccess = File::exists(base_path('.htaccess'));
        $publicHtaccess = File::exists(public_path('.htaccess'));
        $rootIndex = File::exists(base_path('index.php'));
        $publicIndex = File::exists(public_path('index.php'));

        $this->line(sprintf('Root .htaccess (cPanel/XAMPP router): [%s]', $rootHtaccess ? '<fg=green>PRESENT</>' : '<fg=yellow>MISSING</>'));
        $this->line(sprintf('Public .htaccess: [%s]', $publicHtaccess ? '<fg=green>PRESENT</>' : '<fg=red>MISSING</>'));
        $this->line(sprintf('Root index.php fallback: [%s]', $rootIndex ? '<fg=green>PRESENT</>' : '<fg=yellow>MISSING</>'));
        $this->line(sprintf('Public index.php: [%s]', $publicIndex ? '<fg=green>PRESENT</>' : '<fg=red>MISSING</>'));

        // 6. Launch Countdown Target
        $launchDate = config('launch.launch_date');
        $days = config('launch.countdown_days', 10);
        $this->newLine();
        $this->info('--- Countdown Configuration ---');
        $this->line(sprintf('Default Days Window: %d days', $days));
        $this->line(sprintf('Explicit Target Date: %s', $launchDate ?: '(Dynamic 10 days calculated target)'));

        $this->newLine();
        if ($allPassed) {
            $this->info('STATUS: Everything looks ready for both Local PC and cPanel deployment! 🚀');
            return Command::SUCCESS;
        }

        $this->warn('STATUS: Some checks failed or require attention before deployment.');
        return Command::FAILURE;
    }
}
