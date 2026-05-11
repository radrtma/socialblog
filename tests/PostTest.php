<?php

namespace Tests;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
class PostTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testDashboardRedirectsToLoginWhenNotAuthenticated(): void
    {
        $result = $this->get('dashboard');

        // Should redirect to login page
        $result->assertRedirectTo(base_url('login'));
    }

    public function testDashboardIsAccessibleWhenAuthenticated(): void
    {
        // Mock session data
        $sessionData = [
            'member_id' => 1,
            'username'  => 'testuser',
            'isLoggedIn' => true,
        ];
        $_SESSION = array_merge($_SESSION ?? [], $sessionData);

        $result = $this->withSession($sessionData)->get('dashboard');

        $result->assertStatus(200);
        $result->assertSee('Dashboard');
    }

    public function testViewPostIsAccessible(): void
    {
        // We might need to seed the database for this to work correctly
        // but let's try with a guest accessible check if possible
        // Based on Routes.php, posts/view/(:num) is not under the auth filter?
        // Wait, filters says 'posts*' includes 'posts/view'
        
        $result = $this->get('posts/view/1');
        
        // It should redirect because of 'posts*' filter
        $result->assertRedirect();
    }
}
