<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Whilesmart\Leads\Models\Lead;

class LeadApiTest extends TestCase
{
    private const OWNER = 'App\\Models\\Workspace';

    #[Test]
    public function it_creates_a_lead_with_the_default_status(): void
    {
        $this->postJson('/api/leads', [
            'owner_type' => self::OWNER,
            'owner_id' => 1,
            'name' => 'Jane Doe',
            'channel' => 'referral',
            'source' => 'Acme Inc',
            'contact_email' => 'jane@acme.example',
            'why' => 'Asked about the enterprise plan',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Jane Doe')
            ->assertJsonPath('data.status', 'new');

        $this->assertDatabaseHas('leads', [
            'owner_id' => 1,
            'name' => 'Jane Doe',
            'status' => 'new',
        ]);
    }

    #[Test]
    public function it_filters_leads_by_status(): void
    {
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Fresh', 'status' => 'new', 'handle' => 'fresh']);
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Ready', 'status' => 'qualified', 'handle' => 'ready']);

        $this->getJson('/api/leads?owner_type='.urlencode(self::OWNER).'&owner_id=1&status=qualified')
            ->assertOk()
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.name', 'Ready');
    }

    #[Test]
    public function it_transitions_a_lead_status(): void
    {
        $lead = Lead::create([
            'owner_type' => self::OWNER,
            'owner_id' => 1,
            'name' => 'Jane Doe',
            'handle' => 'jane',
        ]);

        $this->assertSame('new', $lead->fresh()->status->value);

        $this->patchJson("/api/leads/{$lead->id}/status", ['status' => 'qualified'])
            ->assertOk()
            ->assertJsonPath('data.status', 'qualified');

        $this->assertSame('qualified', $lead->fresh()->status->value);
    }

    #[Test]
    public function it_rejects_an_unknown_status(): void
    {
        $lead = Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Jane', 'handle' => 'jane']);

        $this->patchJson("/api/leads/{$lead->id}/status", ['status' => 'converted'])
            ->assertStatus(422);
    }

    #[Test]
    public function the_database_rejects_a_duplicate_lead_for_the_same_owner(): void
    {
        Lead::create([
            'owner_type' => self::OWNER,
            'owner_id' => 1,
            'name' => 'First',
            'source_url' => 'https://acme.example/contact/jane',
        ]);

        try {
            Lead::create([
                'owner_type' => self::OWNER,
                'owner_id' => 1,
                'name' => 'Second',
                'source_url' => 'https://acme.example/contact/jane',
            ]);
            $this->fail('Expected a duplicate lead to be rejected by the database.');
        } catch (QueryException $e) {
            // The unique index on dedupe_hash rejected the duplicate.
        }

        $this->assertDatabaseCount('leads', 1);
    }

    #[Test]
    public function a_matching_identity_under_a_different_owner_is_not_a_duplicate(): void
    {
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'First', 'source_url' => 'https://acme.example/jane']);
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 2, 'name' => 'Second', 'source_url' => 'https://acme.example/jane']);

        $this->assertDatabaseCount('leads', 2);
    }

    #[Test]
    public function leads_without_an_identity_are_never_deduplicated(): void
    {
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Anon one']);
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Anon two']);

        $this->assertDatabaseCount('leads', 2);
    }
}
