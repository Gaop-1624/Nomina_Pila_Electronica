<?php

namespace App\Tenant\Services;

use Illuminate\Support\Facades\DB;

class TenantDatabaseManager
{
    /**
     * Crea la base de datos del tenant si no existe.
     */
    public function createDatabase(string $databaseName): void
    {
        DB::connection('landlord')->statement(
            "CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
    }

    /**
     * Verifica si la base de datos del tenant existe.
     */
    public function databaseExists(string $databaseName): bool
    {
        $result = DB::connection('landlord')
            ->select('SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?', [$databaseName]);

        return count($result) > 0;
    }

    /**
     * Apunta la conexión dinámica 'tenant' hacia la base de datos indicada.
     */
    public function connectToDatabase(string $databaseName): void
    {
        config(['database.connections.tenant.database' => $databaseName]);

        app('db')->purge('tenant');
        app('db')->reconnect('tenant');
    }

    /**
     * Retorna el nombre de la base de datos actualmente activa en la conexión tenant.
     */
    public function currentDatabase(): ?string
    {
        return config('database.connections.tenant.database');
    }
}
