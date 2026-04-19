<?php

namespace Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces (Domain)
use Domain\Form\Repositories\FormRepositoryInterface;
use Domain\Submission\Repositories\SubmissionRepositoryInterface;

// Implementations (Infrastructure)
use Infrastructure\Persistence\Repositories\EloquentFormRepository;
use Infrastructure\Persistence\Repositories\EloquentSubmissionRepository;

use Domain\Field\FieldTypeRegistry;

class DomainServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            SubmissionRepositoryInterface::class,
            EloquentSubmissionRepository::class
        );

        $this->app->bind(
            FormRepositoryInterface::class,
            EloquentFormRepository::class
        );

        $this->app->singleton(
            FieldTypeRegistry::class,
            fn() => FieldTypeRegistry::withDefaults()
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
