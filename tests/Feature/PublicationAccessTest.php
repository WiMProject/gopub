<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $roleModel = Role::firstOrCreate(
            ['name' => $role],
            ['description' => ucfirst($role)]
        );

        return User::factory()->create(['role_id' => $roleModel->id]);
    }

    public function test_guests_can_view_published_publications(): void
    {
        $publication = Publication::factory()->published()->create();

        $this->get(route('publications.show', $publication))
            ->assertOk()
            ->assertSee($publication->title);
    }

    public function test_guests_cannot_view_draft_publications(): void
    {
        $publication = Publication::factory()->draft()->create();

        $this->get(route('publications.show', $publication))
            ->assertNotFound();
    }

    public function test_owners_can_view_their_own_drafts(): void
    {
        $publisher = $this->userWithRole(Role::PUBLISHER);
        $publication = Publication::factory()->draft()->for($publisher)->create();

        $this->actingAs($publisher)
            ->get(route('publications.show', $publication))
            ->assertOk();
    }

    public function test_regular_users_cannot_create_publications(): void
    {
        $user = $this->userWithRole(Role::USER);

        $this->actingAs($user)
            ->get(route('publications.create'))
            ->assertForbidden();
    }

    public function test_publishers_can_create_publications(): void
    {
        $publisher = $this->userWithRole(Role::PUBLISHER);

        $this->actingAs($publisher)
            ->get(route('publications.create'))
            ->assertOk();

        $this->actingAs($publisher)
            ->post(route('publications.store'), [
                'title' => 'A New Publication',
                'publication_type' => 'jurnal',
                'authors' => 'Jane Doe',
                'keywords' => 'testing, laravel',
                'abstract' => 'An abstract.',
                'content' => 'The content.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('publications', [
            'title' => 'A New Publication',
            'user_id' => $publisher->id,
            'status' => Publication::STATUS_DRAFT,
        ]);
    }

    public function test_invalid_sort_parameters_fall_back_to_a_safe_default(): void
    {
        $publisher = $this->userWithRole(Role::PUBLISHER);

        $this->actingAs($publisher)
            ->get(route('publications.index', ['sort' => 'not-a-column', 'order' => 'sideways']))
            ->assertOk();
    }

    public function test_guest_suggestions_only_include_published_publications(): void
    {
        Publication::factory()->published()->create(['title' => 'Unique Published Title']);
        Publication::factory()->draft()->create(['title' => 'Unique Draft Title']);

        $this->getJson(route('publications.suggestions', ['query' => 'Unique']))
            ->assertOk()
            ->assertJsonFragment(['text' => 'Unique Published Title'])
            ->assertJsonMissing(['text' => 'Unique Draft Title']);
    }

    public function test_suggestions_do_not_leak_other_publishers_drafts(): void
    {
        $publisherA = $this->userWithRole(Role::PUBLISHER);
        $publisherB = $this->userWithRole(Role::PUBLISHER);

        Publication::factory()->draft()->for($publisherA)->create([
            'title' => 'Alpha One',
            'authors' => 'Alice',
        ]);

        Publication::factory()->draft()->for($publisherB)->create([
            'title' => 'Beta Two',
            'authors' => 'Alpha Author',
        ]);

        $this->actingAs($publisherA)
            ->getJson(route('publications.suggestions', ['query' => 'Alpha']))
            ->assertOk()
            ->assertJsonFragment(['text' => 'Alpha One'])
            ->assertJsonMissing(['text' => 'Beta Two']);
    }
}
