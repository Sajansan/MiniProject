<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_members_can_publish_browse_and_filter_their_listings(): void
    {
        $owner = User::factory()->create([
            'name' => 'Property Publisher',
            'email' => 'publisher@example.test',
        ]);
        $other = User::factory()->create();
        $other->properties()->create([...$this->details(), 'title' => 'Hilltop Cottage']);

        $this->actingAs($owner)->post(route('properties.store'), [
            ...$this->details(),
            'user_id' => $other->id,
        ])->assertRedirect(route('properties.mine'));

        $this->assertSame(1, $owner->properties()->count());
        $this->get(route('properties.index'))->assertOk()
            ->assertSee('Garden House')
            ->assertSee('Hilltop Cottage')
            ->assertSee('Property Publisher')
            ->assertSee('publisher@example.test')
            ->assertSee('LKR 12,500,000.00');
        $this->get(route('properties.mine'))->assertOk()
            ->assertSee('Property Publisher')
            ->assertSee('publisher@example.test')
            ->assertSee('Garden House')->assertDontSee('Hilltop Cottage');
    }

    public function test_owner_can_edit_and_delete_a_listing(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post(route('properties.store'), $this->details())
            ->assertRedirect(route('properties.mine'));

        $property = $owner->properties()->sole();
        $this->get(route('properties.edit', $property))->assertOk()
            ->assertSee('Garden House')->assertSee('Colombo 05');

        $this->put(route('properties.update', $property), [
            ...$this->details(), 'title' => 'Renovated Garden House',
        ])->assertRedirect(route('properties.mine'));
        $this->assertSame('Renovated Garden House', $property->refresh()->title);

        $this->delete(route('properties.destroy', $property))->assertRedirect(route('properties.mine'));
        $this->assertModelMissing($property);
    }

    public function test_guests_and_non_owners_cannot_manage_other_listings(): void
    {
        $owner = User::factory()->create();
        $property = $owner->properties()->create($this->details());

        $this->post(route('properties.store'), $this->details())->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('properties.edit', $property))->assertForbidden();
        $this->put(route('properties.update', $property), [
            ...$this->details(), 'title' => 'Unauthorised edit',
        ])->assertForbidden();
        $this->delete(route('properties.destroy', $property))->assertForbidden();

        $this->assertSame('Garden House', $property->refresh()->title);
    }

    public function test_invalid_listing_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('properties.store'), [
            'title' => 'Hi',
            'description' => 'Ok',
            'location' => 'A',
            'price' => '1.001',
            'contact_number' => '123',
        ])->assertSessionHasErrors(['title', 'description', 'location', 'price', 'contact_number']);

        $this->post(route('properties.store'), [
            ...$this->details(),
            'price' => '0',
            'contact_number' => '+94 77 123 4567 890123',
        ])->assertSessionHasErrors(['price', 'contact_number']);

        $this->assertDatabaseCount('properties', 0);
    }

    private function details(): array
    {
        return [
            'title' => 'Garden House',
            'description' => 'Three bedrooms and a shaded garden.',
            'location' => 'Colombo 05',
            'price' => '12500000.00',
            'contact_number' => '+94 77 123 4567',
        ];
    }
}
