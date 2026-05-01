<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Class TestCase.
 *
 * Base test case for the Phex test suite.
 *
 * RESPONSIBILITIES:
 * - Provide a shared parent class for all Pest/PHPUnit tests.
 * - Allow future test helpers, bootstrapping logic, and compiler fixtures
 *   to be centralized in one place.
 *
 * NOTE:
 * Phex is currently a plain PHP package, so this class extends PHPUnit's
 * base TestCase directly.
 */
abstract class TestCase extends BaseTestCase
{
    //
}