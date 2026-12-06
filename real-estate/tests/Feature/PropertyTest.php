<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_members_can_publish_browse_and_filter_their_listings(): void
    {
        $owner = User::factory()->create(['name' => 'Property Publisher']);
        $other = User::factory()->create();
        $other->properties()->create([...$this->details(), 'title' => 'Hilltop Cottage', 'property_image' => 'properties/other.png']);

        $this->actingAs($owner)->post(route('properties.store'), [
            ...$this->details(),
            'property_image' => $this->image(),
            'user_id' => $other->id,
        ])->assertRedirect(route('properties.mine'));

        $property = $owner->properties()->sole();
        Storage::disk('local')->assertExists($property->property_image);
        $this->get(route('properties.index'))->assertOk()
            ->assertSee('Garden House')
            ->assertSee('Hilltop Cottage')
            ->assertSee('Property Publisher')
            ->assertSee('LKR 12,500,000.00');
        $this->get(route('properties.mine'))->assertOk()
            ->assertSee('Garden House')->assertDontSee('Hilltop Cottage');
        $this->get(route('properties.image', $property))->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_owner_can_edit_keep_replace_and_remove_an_image(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post(route('properties.store'), [
            ...$this->details(), 'property_image' => $this->image(),
        ])->assertRedirect(route('properties.mine'));

        $property = $owner->properties()->sole();
        $oldImage = $property->property_image;
        $this->get(route('properties.edit', $property))->assertOk()
            ->assertSee('Garden House')->assertSee('Colombo 05');

        $this->put(route('properties.update', $property), [
            ...$this->details(), 'title' => 'Renovated Garden House',
        ])->assertRedirect(route('properties.mine'));
        $this->assertSame('Renovated Garden House', $property->refresh()->title);
        $this->assertSame($oldImage, $property->property_image);

        $this->put(route('properties.update', $property), [
            ...$this->details(), 'property_image' => $this->image(),
        ])->assertRedirect(route('properties.mine'));
        $newImage = $property->refresh()->property_image;
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('local')->assertMissing($oldImage);
        Storage::disk('local')->assertExists($newImage);

        $this->delete(route('properties.destroy', $property))->assertRedirect(route('properties.mine'));
        $this->assertModelMissing($property);
        Storage::disk('local')->assertMissing($newImage);
    }

    public function test_guests_and_non_owners_cannot_manage_other_listings(): void
    {
        $owner = User::factory()->create();
        $property = $owner->properties()->create([...$this->details(), 'property_image' => 'properties/owner.png']);

        $this->get(route('properties.image', $property))->assertRedirect(route('login'));
        $this->post(route('properties.store'), $this->details())->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('properties.edit', $property))->assertForbidden();
        $this->put(route('properties.update', $property), [
            ...$this->details(), 'title' => 'Unauthorised edit',
        ])->assertForbidden();
        $this->delete(route('properties.destroy', $property))->assertForbidden();

        $this->assertSame('Garden House', $property->refresh()->title);
    }

    public function test_invalid_upload_and_listing_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('properties.store'), [
            ...$this->details(),
            'price' => '1.001',
            'contact_number' => '123',
            'property_image' => UploadedFile::fake()->createWithContent('fake.png', '<script>alert(1)</script>'),
        ])->assertSessionHasErrors(['price', 'contact_number', 'property_image']);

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

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('house.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aNH0AAAAASUVORK5CYII='
        ));
    }
}
