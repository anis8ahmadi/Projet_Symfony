<?php

namespace App\Tests\Security;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationTest extends WebTestCase
{
    public function testRegistrationWithNewEmail(): void
    {
        $client = static::createClient();
        
        // Go to registration page
        $crawler = $client->request('GET', '/register');
        $this->assertResponseIsSuccessful();
        
        // Fill and submit registration form with new email
        $form = $crawler->selectButton('Créer mon compte')->form([
            'registration_form[firstName]' => 'Test',
            'registration_form[lastName]' => 'User',
            'registration_form[email]' => 'unique' . time() . '@test.com', // Completely unique email
            'registration_form[userType]' => 'student',
            'registration_form[schoolLevel]' => 'Université',
            'registration_form[plainPassword][first]' => 'password123',
            'registration_form[plainPassword][second]' => 'password123',
            'registration_form[agreeTerms]' => true
        ]);
        
        $client->submit($form);
        
        // Should redirect to login page after successful registration
        $this->assertResponseRedirects('/login');
    }

    public function testRegistrationWithExistingEmail(): void
    {
        $client = static::createClient();
        
        // Go to registration page
        $crawler = $client->request('GET', '/register');
        $this->assertResponseIsSuccessful();
        
        // Fill and submit registration form with existing email
        $form = $crawler->selectButton('Créer mon compte')->form([
            'registration_form[firstName]' => 'Test',
            'registration_form[lastName]' => 'User',
            'registration_form[email]' => 'admin@elearning.com', // This email already exists
            'registration_form[userType]' => 'student',
            'registration_form[schoolLevel]' => 'Université',
            'registration_form[plainPassword][first]' => 'password123',
            'registration_form[plainPassword][second]' => 'password123',
            'registration_form[agreeTerms]' => true
        ]);
        
        $client->submit($form);
        
        // Should stay on registration page with validation error (422 status)
        $this->assertResponseStatusCodeSame(422);
        $this->assertSelectorTextContains('.alert-danger', 'Il existe déjà un compte avec cet email');
    }

    public function testRegistrationWithInvalidData(): void
    {
        $client = static::createClient();
        
        // Go to registration page
        $crawler = $client->request('GET', '/register');
        $this->assertResponseIsSuccessful();
        
        // Fill and submit registration form with invalid data
        $form = $crawler->selectButton('Créer mon compte')->form([
            'registration_form[firstName]' => '', // Empty first name
            'registration_form[lastName]' => 'User',
            'registration_form[email]' => 'invalid-email', // Invalid email
            'registration_form[userType]' => 'student',
            'registration_form[schoolLevel]' => 'Université',
            'registration_form[plainPassword][first]' => '123', // Too short password
            'registration_form[plainPassword][second]' => '456', // Different password
            'registration_form[agreeTerms]' => false // Not agreed to terms
        ]);
        
        $client->submit($form);
        
        // Should stay on registration page with validation errors (422 status)
        $this->assertResponseStatusCodeSame(422);
        $this->assertSelectorExists('.alert-danger, .invalid-feedback, .form-error-message');
    }
}