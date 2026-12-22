<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDomainData;
use Tests\TestCase;

uses(TestCase::class)->in('Unit');
uses(TestCase::class, RefreshDatabase::class, CreatesDomainData::class)->in('Feature');
