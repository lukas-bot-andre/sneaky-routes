<?php

namespace Tests\Feature;

use Tests\TestCase;

class OfflineTest extends TestCase
{
    public function test_offline_page_renders(): void
    {
        $this->get('/offline')
            ->assertOk()
            ->assertSee(trans('app.offline.title'))
            ->assertSee(trans('app.offline.message'));
    }
}
