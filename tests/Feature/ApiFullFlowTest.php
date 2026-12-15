<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiFullFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_full_profile_fields_and_manage_profile(): void
    {
        $registerRes = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User',
            'username' => 'testuser_'.rand(1000, 9999),
            'email' => 'testuser_'.rand(1000, 9999).'@example.com',
            'phone' => '6281234567890',
            'address' => 'Jl. Merdeka No. 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerRes->assertStatus(201)
            ->assertJsonPath('success', true);

        $token = $registerRes->json('data.access_token');

        $this->withToken($token)
            ->getJson('/api/v1/profile')
            ->assertStatus(200)
            ->assertJsonPath('data.phone', '6281234567890');

        $this->withToken($token)
            ->putJson('/api/v1/profile', [
                'name' => 'Test User Updated',
                'address' => 'Jl. Baru No. 2',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Test User Updated');

        $this->withToken($token)
            ->putJson('/api/v1/profile/password', [
                'current_password' => 'password123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertStatus(200);
    }

    public function test_public_catalog_endpoints_work(): void
    {
        $this->getJson('/api/v1/categories')->assertStatus(200);
        $this->getJson('/api/v1/products')->assertStatus(200);
    }

    public function test_admin_can_crud_product_upload_image_and_view_dashboard(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admintest_'.rand(1000, 9999).'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Tenda Test '.rand(100, 999),
            'slug' => 'tenda-test-'.rand(1000, 9999),
        ]);

        $createRes = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/products', [
                'category_id' => $category->id,
                'name' => 'Tenda Dome Test',
                'price_per_day' => 50000,
                'stock' => 5,
            ]);

        $createRes->assertStatus(201);
        $productId = $createRes->json('data.id');

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/products/{$productId}/image", [
                'image' => UploadedFile::fake()->image('tenda.jpg'),
            ])
            ->assertStatus(200);

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/products/{$productId}", [
                'stock' => 10,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.stock', 10);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/dashboard')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['total_revenue', 'total_rentals', 'rentals_by_status', 'total_products']]);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/products/{$productId}")
            ->assertStatus(200);
    }

    public function test_user_can_simulate_qris_payment_and_confirm(): void
    {
        $user = User::create([
            'name' => 'Customer QRIS',
            'email' => 'qris_'.rand(1000, 9999).'@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $rental = Rental::create([
            'user_id' => $user->id,
            'invoice_code' => 'ROA-TEST-'.rand(1000, 9999),
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'total_price' => 100000,
            'status' => 'pending',
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson("/api/v1/rentals/{$rental->id}/pay-qris", [
                'payment_type' => 'dp',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.amount', 50000)
            ->assertJsonPath('data.is_simulation', true);

        $this->actingAs($user, 'sanctum')
            ->postJson("/api/v1/rentals/{$rental->id}/confirm-qris", [
                'payment_type' => 'dp',
            ])
            ->assertStatus(200);

        $this->assertDatabaseHas('rentals', [
            'id' => $rental->id,
            'payment_status' => 'dp_paid',
            'status' => 'confirmed',
        ]);
    }
}
