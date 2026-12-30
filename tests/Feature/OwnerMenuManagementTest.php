<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerMenuManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::create([
            'name' => 'Owner Test',
            'username' => 'owner',
            'email' => 'owner@test.local',
            'password' => Hash::make('owner123'),
            'role' => User::ROLE_OWNER,
        ]);

        $this->staff = User::create([
            'name' => 'Staff Test',
            'username' => 'STF001',
            'email' => 'stf001@test.local',
            'password' => Hash::make('123456'),
            'role' => User::ROLE_STAFF,
        ]);
    }

    public function test_guest_is_redirected_to_owner_login(): void
    {
        $this->get(route('owner.menu.index'))
            ->assertRedirect(route('owner.login'));
    }

    public function test_staff_cannot_access_owner_menu_management(): void
    {
        $this->actingAs($this->staff)
            ->get(route('owner.menu.index'))
            ->assertForbidden();
    }

    public function test_owner_can_login_and_manage_menus_and_categories(): void
    {
        $this->post(route('owner.login.submit'), [
            'login' => 'owner',
            'password' => 'owner123',
        ])->assertRedirect(route('owner.dashboard'));

        $this->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Pemilik');

        $this->get(route('owner.table.index'))
            ->assertOk()
            ->assertSee('Kelola Meja');

        $this->get(route('owner.table.print'))
            ->assertOk()
            ->assertSee('Cetak / Simpan PDF');

        $this->assertAuthenticatedAs($this->owner);

        // Create category
        $this->post(route('owner.category.store'), [
            'name' => 'Signature Coffee',
            'sort_order' => 1,
        ])->assertRedirect(route('owner.category.index'));

        $category = Category::where('name', 'Signature Coffee')->firstOrFail();

        // Create menu
        $this->post(route('owner.menu.store'), [
            'category_id' => $category->id,
            'name' => 'Kopi Rindang Spesial',
            'price' => 21000,
            'status' => Menu::STATUS_TERSEDIA,
            'badge' => 'Best Seller',
            'is_best_seller' => true,
        ])->assertRedirect(route('owner.menu.index'));

        $menu = Menu::where('name', 'Kopi Rindang Spesial')->firstOrFail();
        $this->assertSame(21000, $menu->price);

        // Toggle status -> habis
        $this->patch(route('owner.menu.toggle-status', $menu))
            ->assertRedirect();
        $this->assertSame(Menu::STATUS_HABIS, $menu->fresh()->status);

        // Cannot delete non-empty category
        $this->delete(route('owner.category.destroy', $category))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('category', ['id' => $category->id]);

        // Delete menu, then delete category
        $this->delete(route('owner.menu.destroy', $menu))
            ->assertRedirect(route('owner.menu.index'));
        $this->assertDatabaseMissing('menu', ['id' => $menu->id]);

        $this->delete(route('owner.category.destroy', $category))
            ->assertRedirect(route('owner.category.index'));
        $this->assertDatabaseMissing('category', ['id' => $category->id]);
    }

    public function test_owner_can_upload_update_remove_and_fallback_menu_photo(): void
    {
        $this->actingAs($this->owner);

        $category = Category::create([
            'name' => 'Non Coffee',
            'sort_order' => 2,
        ]);

        // Upload photo on store (persisted in menu_photos table)
        $firstPhoto = UploadedFile::fake()->image('matcha.jpg', 200, 200);

        $this->post(route('owner.menu.store'), [
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'price' => 22000,
            'status' => Menu::STATUS_TERSEDIA,
            'photo' => $firstPhoto,
        ])->assertRedirect(route('owner.menu.index'));

        $menu = Menu::where('name', 'Matcha Latte')->firstOrFail();
        $this->assertNotNull($menu->photo);
        $this->assertStringStartsWith('db:', $menu->photo);
        $this->assertDatabaseHas('menu_photos', ['menu_id' => $menu->id]);
        $this->assertStringContainsString('/menu-photo/' . $menu->id, $menu->photo_url);

        $this->get($menu->photo_url)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        // Update with a new photo replaces the stored DB photo
        $oldPhoto = $menu->photo;
        $secondPhoto = UploadedFile::fake()->image('matcha-new.png', 200, 200);

        $this->put(route('owner.menu.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'price' => 23000,
            'status' => Menu::STATUS_TERSEDIA,
            'photo' => $secondPhoto,
        ])->assertRedirect(route('owner.menu.index'));

        $menu->refresh();
        $this->assertNotSame($oldPhoto, $menu->photo);
        $this->get($menu->photo_url)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        // Remove photo deletes the DB record
        $this->put(route('owner.menu.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'price' => 23000,
            'status' => Menu::STATUS_TERSEDIA,
            'remove_photo' => '1',
        ])->assertRedirect(route('owner.menu.index'));

        $this->assertNull($menu->fresh()->photo);
        $this->assertDatabaseMissing('menu_photos', ['menu_id' => $menu->id]);

        // Path traversal value is safely ignored and falls back to default image
        $menu->update(['photo' => '../../.env']);
        $this->assertNull(Menu::safePhotoFilename($menu->photo));
        $this->assertStringEndsWith('/' . Menu::DEFAULT_PHOTO, $menu->photo_url);
    }
}

