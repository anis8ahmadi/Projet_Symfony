<?php

namespace App\Tests\Security;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class LoginTest extends WebTestCase
{
    public function testLoginWithValidCredentials(): void
    {
        $client = static::createClient();
        
        // Go to login page
        $crawler = $client->request('GET', '/login');
        $this->assertResponseIsSuccessful();
        
        // Fill and submit login form
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'admin@elearning.com',
            '_password' => 'admin123'
        ]);
        
        $client->submit($form);
        
        // Should redirect after successful login
        $this->assertResponseRedirects();
        
        // Follow the redirect
        $client->followRedirect();
        
        // Should be on admin dashboard
        $this->assertRouteSame('app_admin_dashboard');
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();
        
        // Go to login page
        $crawler = $client->request('GET', '/login');
        $this->assertResponseIsSuccessful();
        
        // Fill and submit login form with wrong credentials
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'wrong@email.com',
            '_password' => 'wrongpassword'
        ]);
        
        $client->submit($form);
        
        // Should redirect back to login page
        $this->assertResponseRedirects('/login');
        
        // Follow the redirect
        $crawler = $client->followRedirect();
        
        // Should show error message
        $this->assertSelectorExists('.alert-danger');
    }

    public function testTeacherLoginRedirection(): void
    {
        $client = static::createClient();
        
        // Go to login page
        $crawler = $client->request('GET', '/login');
        
        // Login as teacher
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'marie.dupont@elearning.com',
            '_password' => 'teacher123'
        ]);
        
        $client->submit($form);
        
        // Should redirect to teacher dashboard
        $this->assertResponseRedirects();
        $client->followRedirect();
        $this->assertRouteSame('app_teacher_dashboard');
    }

    public function testStudentLoginRedirection(): void
    {
        $client = static::createClient();
        
        // Go to login page
        $crawler = $client->request('GET', '/login');
        
        // Login as student
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'alice.johnson@elearning.com',
            '_password' => 'student123'
        ]);
        
        $client->submit($form);
        
        // Should redirect to student dashboard
        $this->assertResponseRedirects();
        $client->followRedirect();
        $this->assertRouteSame('app_student_dashboard');
    }
}