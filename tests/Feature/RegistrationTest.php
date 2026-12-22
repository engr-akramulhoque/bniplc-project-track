<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_public_registration_is_disabled_for_the_internal_application(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
