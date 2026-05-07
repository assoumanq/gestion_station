<?php

declare(strict_types=1) ;

namespace App\Http\Middleware ;

use Closure ;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain as BaseInitializeTenancyByDomain ;
use Stancl\Tenancy\Resolvers\DomainTenantResolver ;
use Stancl\Tenancy\Tenancy ;

class InitializeTenantByDomainExceptCentral extends BaseInitializeTenancyByDomain
{
    /** @var Tenancy */
    protected $tenancy ;

    /** @var DomainTenantResolver */
    protected $resolver ;

    /** Liste des domaines centraux à exclure */
    protected array $centralDomains ;

    public function __construct(Tenancy $tenancy, DomainTenantResolver $resolver)
    {
        parent ::__construct($tenancy, $resolver) ;
        $this->tenancy = $tenancy ;
        $this->resolver = $resolver ;

        // On récupère la config des domaines centraux
        $this->centralDomains = config('tenancy.central_domains', []) ;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $host = $request->getHost() ;

        // Si c’est un domaine central, on passe sans initialiser le tenant
        if (in_array($host, $this->centralDomains)) {
            return $next($request) ;
        }

        // Sinon, on exécute le middleware de tenancy
        return $this->initializeTenancy($request, $next, $host) ;
    }
}

