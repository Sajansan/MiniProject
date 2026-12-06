<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guests_are_directed_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect(route('properties.index'));
        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('EstateHub');
    }
}
