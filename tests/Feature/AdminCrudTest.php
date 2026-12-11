<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Operator;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    protected function getAdmin()
    {
        return User::where('role', 'admin')->first();
    }

    public function test_admin_can_crud_operator(): void
    {
        $admin = $this->getAdmin();

        // 1. Create
        $opName = 'Operator Test ' . rand(100, 999);
        $response = $this->actingAs($admin)->post(route('admin.operators.store'), [
            'operator_name' => $opName,
            'description' => 'Operator testing',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.operators.index'));
        $this->assertDatabaseHas('operators', ['operator_name' => $opName]);

        $operator = Operator::where('operator_name', $opName)->first();

        // 2. Update
        $updatedName = $opName . ' Updated';
        $response = $this->actingAs($admin)->put(route('admin.operators.update', $operator->id), [
            'operator_name' => $updatedName,
            'description' => 'Updated description',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.operators.index'));
        $this->assertDatabaseHas('operators', ['operator_name' => $updatedName]);

        // 3. Delete
        $response = $this->actingAs($admin)->delete(route('admin.operators.destroy', $operator->id));
        $response->assertRedirect(route('admin.operators.index'));
        $this->assertDatabaseMissing('operators', ['id' => $operator->id]);
    }

    public function test_admin_can_crud_category(): void
    {
        $admin = $this->getAdmin();

        $catName = 'Kategori Test ' . rand(100, 999);
        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'category_name' => $catName,
            'description' => 'Deskripsi testing',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['category_name' => $catName]);

        $category = Category::where('category_name', $catName)->first();

        // Delete
        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category->id));
        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_product(): void
    {
        $admin = $this->getAdmin();
        $operator = Operator::first();
        $category = Category::first();

        $prodName = 'Produk Test ' . rand(1000, 9999);
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'operator_id' => $operator->id,
            'category_id' => $category->id,
            'product_name' => $prodName,
            'description' => 'Deskripsi testing',
            'quota' => '10 GB',
            'validity_period' => '30 Hari',
            'price' => 50000,
            'cost_price' => 45000,
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['product_name' => $prodName]);

        $product = Product::where('product_name', $prodName)->first();

        // Toggle status
        $response = $this->actingAs($admin)->patch(route('admin.products.toggle-status', $product->id));
        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'status' => 'inactive']);

        // Clean up
        $product->delete();
    }

    public function test_admin_can_crud_promo(): void
    {
        $admin = $this->getAdmin();
        $promoCode = 'TEST' . rand(1000, 9999);

        $response = $this->actingAs($admin)->post(route('admin.promos.store'), [
            'promo_name' => 'Promo Testing',
            'promo_code' => $promoCode,
            'description' => 'Promo diskon testing',
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.promos.index'));
        $this->assertDatabaseHas('promos', ['promo_code' => $promoCode]);

        $promo = Promo::where('promo_code', $promoCode)->first();
        $promo->delete();
    }
}
