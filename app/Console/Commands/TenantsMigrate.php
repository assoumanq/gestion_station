<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TenantsMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:tenants-migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenants=app(TenantManager::class)->all();
        foreach($tenants as $tenant)
        {
            tenancy()->initialize($tenant);
            $this->info("migration du tenant:" . $tenant->id);
            $this->call('migrate',['--database'=>config('tenancy.database.tenant_connection'),
            '--force'=>true,]);
            tenancy()->end();
        }
        $this->info("migrations terminées pour tous les tenant");
    }
}
