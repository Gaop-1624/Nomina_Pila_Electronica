<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Spatie\Multitenancy\Commands\Concerns\TenantAware;

class TenantsMigrateCommand extends Command
{
    use TenantAware;

    protected $signature = 'tenants:migrate
                            {--tenant=* : ID o slug del tenant específico (omitir = todos)}
                            {--fresh : Ejecutar migrate:fresh en cada tenant}
                            {--seed : Ejecutar seeders después de migrar}';

    protected $description = 'Ejecuta las migraciones en la base de datos de cada tenant.';

    public function handle(): int
    {
        $command = $this->option('fresh') ? 'migrate:fresh' : 'migrate';

        $options = [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ];

        if ($this->option('seed')) {
            $options['--seed'] = true;
        }

        $this->info('Ejecutando migraciones en tenant: '.config('database.connections.tenant.database'));

        Artisan::call($command, $options, $this->output);

        return self::SUCCESS;
    }
}
