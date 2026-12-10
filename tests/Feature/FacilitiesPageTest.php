<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FacilitiesPageTest extends TestCase
{
    public function test_facilities_page_is_displayed(): void
    {
        $this->get(route('facilities.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Public/Facilities'));
    }
}
