<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Spatie\Multitenancy\Commands\Concerns\TenantAware;

class TenantsSeedCommand extends Command
{
    use TenantAware;

    protected $signature = 'tenants:seed
                            {--tenant=* : ID o slug del tenant específico (omitir = todos)}
                            {--class=Database\\Seeders\\DatabaseSeeder : Clase seeder a ejecutar}';

    protected $description = 'Ejecuta los seeders en la base de datos de cada tenant.';

    public function handle(): int
    {
        $this->info('Ejecutando seeders en tenant: '.config('database.connections.tenant.database'));

        Artisan::call('db:seed', [
            '--database' => 'tenant',
            '--class' => $this->option('class'),
            '--force' => true,
        ], $this->output);

        return self::SUCCESS;
    }
}
