<?php

namespace App\Console\Commands;
use App\Models\Tenant;
use Illuminate\Console\Command;

class CreateTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:create {domain}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'creation tenant';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $domain = $this->argument('domain');
        $tenant = Tenant::create(['id'=>$domain]);
        $tenant->domains()->create(['domain' => $domain]);
        $this->info("tenant cree avec succes : $domain");
    }
}
