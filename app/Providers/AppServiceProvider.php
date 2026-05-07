<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\EmployeeRepositoryInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use App\Repositories\Eloquent\EmployeeRepository;
use App\Repositories\Eloquent\TicketRepository;
use App\Repositories\Eloquent\DepartmentRepository;
use App\Repositories\Contracts\RoleRepositoryInterface;
use App\Repositories\Contracts\IssueCategoryRepositoryInterface;
use App\Repositories\Contracts\IssueSubCategoryRepositoryInterface;
use App\Repositories\Contracts\SLARepositoryInterface;
use App\Repositories\Contracts\KnowledgeBaseRepositoryInterface;
use App\Repositories\Contracts\AssignedTicketRepositoryInterface;
use App\Repositories\Contracts\EmployeeRoleRepositoryInterface;
use App\Repositories\Eloquent\RoleRepository;
use App\Repositories\Eloquent\IssueCategoryRepository;
use App\Repositories\Eloquent\IssueSubCategoryRepository;
use App\Repositories\Eloquent\SLARepository;
use App\Repositories\Eloquent\KnowledgeBaseRepository;
use App\Repositories\Eloquent\AssignedTicketRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, TicketRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(IssueCategoryRepositoryInterface::class, IssueCategoryRepository::class);
        $this->app->bind(IssueSubCategoryRepositoryInterface::class, IssueSubCategoryRepository::class);
        $this->app->bind(SLARepositoryInterface::class, SLARepository::class);
        $this->app->bind(KnowledgeBaseRepositoryInterface::class, KnowledgeBaseRepository::class);
        $this->app->bind(AssignedTicketRepositoryInterface::class, AssignedTicketRepository::class);
        $this->app->bind(EmployeeRoleRepositoryInterface::class, \App\Repositories\Eloquent\EmployeeRoleRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
