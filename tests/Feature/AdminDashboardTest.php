<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Category;
use App\Models\Product;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_successfully_with_stats(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Bảng điều khiển');
        $response->assertSee('Tổng số danh mục');
        $response->assertSee('Tổng số sản phẩm');
        $response->assertSee('Giá trị tồn kho');
    }

    public function test_categories_index_page_renders_successfully(): void
    {
        $response = $this->get(route('admin.categories.index'));
        $response->assertStatus(200);
        $response->assertSee('Quản lý Danh mục');
        $response->assertSee('+ Thêm danh mục mới');
    }

    public function test_categories_create_page_renders_successfully(): void
    {
        $response = $this->get(route('admin.categories.create'));
        $response->assertStatus(200);
        $response->assertSee('Thêm Danh mục mới');
        $response->assertSee('Tên danh mục');
    }

    public function test_category_can_be_created_and_redirects_with_flash(): void
    {
        $uniqueName = 'Category Test ' . uniqid();
        $response = $this->post(route('admin.categories.store'), [
            'name' => $uniqueName,
            'description' => 'Mô tả thử nghiệm',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', [
            'name' => $uniqueName,
        ]);
    }

    public function test_category_validation_fails_when_name_is_missing(): void
    {
        $response = $this->post(route('admin.categories.store'), [
            'name' => '',
            'description' => 'Không có tên',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_products_index_page_renders_successfully(): void
    {
        $response = $this->get(route('admin.products.index'));
        $response->assertStatus(200);
        $response->assertSee('Quản lý Sản phẩm');
        $response->assertSee('+ Thêm sản phẩm');
    }

    public function test_products_create_page_renders_successfully(): void
    {
        $response = $this->get(route('admin.products.create'));
        $response->assertStatus(200);
        $response->assertSee('Thêm Sản phẩm mới');
        $response->assertSee('Danh mục sản phẩm');
    }

    public function test_product_can_be_created_and_redirects_with_flash(): void
    {
        $category = Category::firstOrCreate(['name' => 'Category Test ' . uniqid()], ['description' => 'Test']);

        $sku = 'TEST-SKU-' . uniqid();
        $response = $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'sku' => $sku,
            'name' => 'Sản phẩm Test Phiếu 11',
            'price' => 250000,
            'qty' => 15,
            'description' => 'Mô tả test sản phẩm',
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', [
            'sku' => $sku,
            'name' => 'Sản phẩm Test Phiếu 11',
            'category_id' => $category->id,
        ]);
    }

    public function test_product_validation_fails_when_required_fields_are_missing(): void
    {
        $response = $this->post(route('admin.products.store'), [
            'category_id' => '',
            'sku' => '',
            'name' => '',
            'price' => '',
            'qty' => '',
        ]);

        $response->assertSessionHasErrors(['category_id', 'sku', 'name', 'price', 'qty']);
    }
}
