<?php

namespace Tests;

use App\Models\RolePermission;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Carbon;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tanggal tetap dan cache izin bersih agar tes tidak bergantung pada tanggal eksekusi maupun urutan tes.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-11-20 09:00:00'));
        RolePermission::clearCache();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        RolePermission::clearCache();

        parent::tearDown();
    }
}
