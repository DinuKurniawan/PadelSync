<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EventsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_events_page_is_displayed(): void
    {
        $this->get(route('events.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Public/Events'));
    }
}
