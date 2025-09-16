<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Program;
use App\Models\ProgramBeneficiary;
use App\Models\BenefitDistribution;
use App\Policies\ProgramPolicy;
use App\Policies\ProgramBeneficiaryPolicy;
use App\Policies\BenefitDistributionPolicy;
use App\Observers\BenefitDistributionObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies for benefits module
        Gate::policy(Program::class, ProgramPolicy::class);
        Gate::policy(ProgramBeneficiary::class, ProgramBeneficiaryPolicy::class);
        Gate::policy(BenefitDistribution::class, BenefitDistributionPolicy::class);
        
        // Register model observers
        BenefitDistribution::observe(BenefitDistributionObserver::class);
    }
}
