<?php

namespace Tests\Feature;

use Tests\TestCase;

class BagiaPageTest extends TestCase
{
    public function test_bagia_page_is_displayed(): void
    {
        $this->get('/bagia')
            ->assertOk()
            ->assertSee('Halo, Ini Halaman Bagia');
    }
}
