<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature', 'Unit', 'Concurrency');

pest()->use(RefreshDatabase::class)->in('Feature', 'Unit/Actions', 'Unit/Services');
