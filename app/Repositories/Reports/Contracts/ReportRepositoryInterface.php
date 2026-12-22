<?php

namespace App\Repositories\Reports\Contracts;

use Illuminate\Support\Collection;

interface ReportRepositoryInterface
{
    /**
     * High level counters for the admin dashboard and report page.
     *
     * @return array<string, int>
     */
    public function overview(): array;

    /**
     * Property counts grouped by verification status.
     *
     * @return array<string, int>
     */
    public function propertyVerificationSummary(): array;

    /**
     * Property counts grouped by featured status.
     *
     * @return array<string, int>
     */
    public function propertyFeaturedSummary(): array;

    public function propertiesBySaleStatus(): Collection;

    public function propertiesByCategory(): Collection;

    public function propertiesBySubCategory(): Collection;

    public function usersByRole(): Collection;

    public function managerRequestsByType(): Collection;

    public function latestProperties(int $limit = 5): Collection;

    public function latestManagerRequests(int $limit = 5): Collection;

    public function latestContactMessages(int $limit = 5): Collection;

    public function latestUsers(int $limit = 5): Collection;

    public function latestPropertyRequests(int $limit = 5): Collection;
}
