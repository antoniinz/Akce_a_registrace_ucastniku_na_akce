<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $override = []): array
    {
        return array_merge([
            'title' => 'Workshop Laravel',
            'location' => 'Zlín',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => 20,
            'published' => 1,
        ], $override);
    }

    public function test_event_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('admin.events.store'), $this->validData())->assertRedirect();
        $event = Event::firstOrFail();
        $this->assertTrue($event->published);

        $this->put(route('admin.events.update', $event), $this->validData(['title' => 'Nový název', 'published' => 0]))
            ->assertRedirect();
        $this->assertSame('Nový název', $event->fresh()->title);
        $this->assertFalse($event->fresh()->published);

        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseCount('events', 0);
    }

    public function test_title_and_location_are_required(): void
    {
        $this->post(route('admin.events.store'), $this->validData(['title' => '', 'location' => '']))
            ->assertSessionHasErrors(['title', 'location']);
    }

    public function test_capacity_must_be_at_least_one(): void
    {
        $this->post(route('admin.events.store'), $this->validData(['capacity' => 0]))
            ->assertSessionHasErrors('capacity');
    }

    public function test_capacity_cannot_be_lowered_below_existing_registrations(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);
        Registration::factory()->count(3)->create(['event_id' => $event->id]);

        $this->put(route('admin.events.update', $event), $this->validData(['capacity' => 2]))
            ->assertSessionHasErrors('capacity');

        $this->put(route('admin.events.update', $event), $this->validData(['capacity' => 3]))
            ->assertSessionHasNoErrors();
    }

    public function test_admin_sees_unpublished_events(): void
    {
        Event::factory()->unpublished()->create(['title' => 'Koncept akce']);

        $this->get(route('admin.events.index'))->assertOk()->assertSee('Koncept akce');
    }
}
