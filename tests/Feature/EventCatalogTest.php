<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCatalogTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Neveřejné akce ----------

    public function test_unpublished_event_is_not_in_public_list(): void
    {
        Event::factory()->create(['title' => 'Veřejná akce']);
        Event::factory()->unpublished()->create(['title' => 'Tajná akce']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Veřejná akce')
            ->assertDontSee('Tajná akce');
    }

    public function test_past_event_is_not_in_public_list(): void
    {
        Event::factory()->past()->create(['title' => 'Minulá akce']);

        $this->get('/')->assertOk()->assertDontSee('Minulá akce');
    }

    public function test_unpublished_event_detail_returns_404(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_cannot_register_to_unpublished_event(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->post(route('events.register', $event), ['name' => 'Jan', 'email' => 'jan@example.com'])
            ->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    // ---------- Registrace a duplicita ----------

    public function test_visitor_can_register_and_remaining_capacity_decreases(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);

        $this->post(route('events.register', $event), ['name' => 'Jan Novák', 'email' => 'jan@example.com'])
            ->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('registrations', ['event_id' => $event->id, 'email' => 'jan@example.com']);
        $this->get(route('events.show', $event))->assertSee('Zbývá 4 z 5 míst');
    }

    public function test_same_email_cannot_register_twice_to_one_event(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);
        Registration::factory()->create(['event_id' => $event->id, 'email' => 'jan@example.com']);

        $this->from(route('events.show', $event))
            ->post(route('events.register', $event), ['name' => 'Jan', 'email' => 'JAN@example.com'])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_same_email_can_register_to_different_events(): void
    {
        $a = Event::factory()->create();
        $b = Event::factory()->create();

        $this->post(route('events.register', $a), ['name' => 'Jan', 'email' => 'jan@example.com']);
        $this->post(route('events.register', $b), ['name' => 'Jan', 'email' => 'jan@example.com']);

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_registration_requires_valid_email_and_name(): void
    {
        $event = Event::factory()->create();

        $this->post(route('events.register', $event), ['name' => '', 'email' => 'neni-email'])
            ->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseCount('registrations', 0);
    }

    // ---------- Plná kapacita ----------

    public function test_full_event_closes_registration(): void
    {
        $event = Event::factory()->create(['capacity' => 2]);
        Registration::factory()->count(2)->create(['event_id' => $event->id]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Registrace je uzavřena')
            ->assertDontSee('Zaregistrovat se');

        $this->post(route('events.register', $event), ['name' => 'Pozdě', 'email' => 'pozde@example.com'])
            ->assertSessionHasErrors('registration');

        $this->assertSame(2, $event->registrations()->count());
    }

    public function test_last_free_spot_can_be_taken_then_event_is_full(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);

        $this->post(route('events.register', $event), ['name' => 'První', 'email' => 'prvni@example.com']);
        $this->post(route('events.register', $event), ['name' => 'Druhý', 'email' => 'druhy@example.com'])
            ->assertSessionHasErrors('registration');

        $this->assertSame(1, $event->registrations()->count());
        $this->assertTrue($event->fresh()->isFull());
    }

    // ---------- Filtry ----------

    public function test_list_can_be_filtered_by_location_and_month(): void
    {
        Event::factory()->create(['title' => 'Zlín leden', 'location' => 'Zlín', 'starts_at' => now()->addMonthsNoOverflow(1)->startOfMonth()->addDays(5)]);
        Event::factory()->create(['title' => 'Praha leden', 'location' => 'Praha', 'starts_at' => now()->addMonthsNoOverflow(1)->startOfMonth()->addDays(6)]);
        Event::factory()->create(['title' => 'Zlín později', 'location' => 'Zlín', 'starts_at' => now()->addMonthsNoOverflow(3)->startOfMonth()->addDays(5)]);

        $month = now()->addMonthsNoOverflow(1)->format('Y-m');

        $this->get('/?location=Zlín')
            ->assertSee('Zlín leden')->assertSee('Zlín později')->assertDontSee('Praha leden');

        $this->get("/?month={$month}")
            ->assertSee('Zlín leden')->assertSee('Praha leden')->assertDontSee('Zlín později');

        $this->get("/?month={$month}&location=Zlín")
            ->assertSee('Zlín leden')->assertDontSee('Praha leden')->assertDontSee('Zlín později');
    }
}
