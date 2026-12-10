<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CourtDetailPageTest extends TestCase
{
    public function test_court_detail_page_is_displayed(): void
    {
        $this->get(route('courts.show', 'court-a'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/CourtDetail')
                ->where('slug', 'court-a'));
    }

    public function test_unknown_court_returns_not_found(): void
    {
        $this->get(route('courts.show', 'court-z'))
            ->assertNotFound();
    }
}
