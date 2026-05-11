<?php

namespace Tests;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLoginPageIsAccessible(): void
    {
        $result = $this->get('login');

        $result->assertStatus(200);
        $result->assertSee('Login');
    }

    public function testRegisterPageIsAccessible(): void
    {
        $result = $this->get('register');

        $result->assertStatus(200);
        $result->assertSee('Register');
    }

    public function testLoginAttemptWithEmptyDataFails(): void
    {
        $result = $this->post('auth/attemptLogin', [
            'email'    => '',
            'password' => '',
        ]);

        // Should redirect back with errors
        $result->assertRedirect();
    }
}
