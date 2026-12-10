<?php

namespace App\Providers;

use App\Models\AccommodationRequest;
use App\Models\Complaint;
use App\Policies\AccommodationRequestPolicy;
use App\Policies\ComplaintPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(AccommodationRequest::class, AccommodationRequestPolicy::class);
        Gate::policy(Complaint::class, ComplaintPolicy::class);

        Paginator::useTailwind();
    }
}
