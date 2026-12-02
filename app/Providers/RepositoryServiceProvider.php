<?php

namespace App\Providers;

use App\Contracts\Repositories\ExamRepositoryInterface;
use App\Repositories\ExamRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ExamRepositoryInterface::class, ExamRepository::class);
    }
}
