<?php

namespace Tests\Feature;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Whilesmart\Leads\Models\Lead;
use Whilesmart\OwnerAccess\Contracts\OwnerAuthorizer;

class LeadAuthorizationTest extends TestCase
{
    private const OWNER = 'App\\Models\\Workspace';

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->instance(OwnerAuthorizer::class, new class implements OwnerAuthorizer
        {
            public function authorize(?Authenticatable $user, string $ownerType, mixed $ownerId): bool
            {
                return false;
            }

            public function scope(Builder $query, ?Authenticatable $user, string $ownerTypeColumn = 'owner_type', string $ownerIdColumn = 'owner_id'): Builder
            {
                return $query->whereRaw('0 = 1');
            }
        });
    }

    #[Test]
    public function store_is_forbidden_when_authorizer_denies(): void
    {
        $this->postJson('/api/leads', [
            'owner_type' => self::OWNER,
            'owner_id' => 1,
            'name' => 'Hijacked',
        ])->assertForbidden();

        $this->assertDatabaseCount('leads', 0);
    }

    #[Test]
    public function show_update_destroy_and_status_are_forbidden_when_authorizer_denies(): void
    {
        $lead = Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Private', 'handle' => 'private']);

        $this->getJson("/api/leads/{$lead->id}")->assertForbidden();
        $this->putJson("/api/leads/{$lead->id}", ['name' => 'Hijacked'])->assertForbidden();
        $this->patchJson("/api/leads/{$lead->id}/status", ['status' => 'won'])->assertForbidden();
        $this->deleteJson("/api/leads/{$lead->id}")->assertForbidden();

        $this->assertSame('Private', $lead->fresh()->name);
    }

    #[Test]
    public function index_returns_nothing_when_scope_denies(): void
    {
        Lead::create(['owner_type' => self::OWNER, 'owner_id' => 1, 'name' => 'Private', 'handle' => 'private']);

        $this->getJson('/api/leads')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 0);
    }
}
