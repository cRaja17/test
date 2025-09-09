<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Base test case cho tất cả các test trong ứng dụng
 * Kế thừa từ Laravel TestCase và sử dụng CreatesApplication trait
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
}
