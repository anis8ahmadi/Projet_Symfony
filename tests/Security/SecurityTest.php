<?php

namespace App\Tests\Security;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityTest extends WebTestCase
{
    public function testAdminAreaRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/dashboard');

        // Should redirect to login
        $this->assertResponseRedirects('/login');
    }

    public function testTeacherAreaRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/teacher/dashboard');

        // Should redirect to login
        $this->assertResponseRedirects('/login');
    }

    public function testStudentAreaRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/student/dashboard');

        // Should redirect to login
        $this->assertResponseRedirects('/login');
    }

    public function testCourseCreateRequiresTeacherRole(): void
    {
        $client = static::createClient();
        $client->request('GET', '/course/create');

        // Should redirect to login
        $this->assertResponseRedirects('/login');
    }

    public function testCSRFProtectionOnForms(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/login');

        // Check that CSRF token is present in login form
        $form = $crawler->selectButton('Se connecter')->form();
        $this->assertArrayHasKey('_csrf_token', $form->getValues());
    }

    public function testXSSProtection(): void
    {
        $client = static::createClient();
        
        // Try to inject script in search parameter
        $client->request('GET', '/courses?search=<script>alert("xss")</script>');
        
        $this->assertResponseIsSuccessful();
        // The script should be escaped and not executed
        $this->assertSelectorTextNotContains('body', '<script>');
    }

    public function testSQLInjectionProtection(): void
    {
        $client = static::createClient();
        
        // Try SQL injection in search parameter
        $client->request('GET', '/courses?search=\' OR 1=1 --');
        
        // Should not cause an error and should be handled safely
        $this->assertResponseIsSuccessful();
    }
}