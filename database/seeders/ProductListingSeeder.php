<?php

namespace Database\Seeders;

use App\Models\{Attribute, Category, CategoryAttribute, Collection, GiftingOccasion, Product, ProductAttributeValue, ProductImage, ProductReview};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Cache, DB, File, Schema};
use Illuminate\Support\Str;

class ProductListingSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command->error('Test data only. Not running on production.');
            return;
        }

        // Categories and sub categories
        $cats = [];
        $tree = [
            'Chikankari Suits' => ['Anarkali', 'Straight Suit'],
            'Premium Suits'    => ['Organza', 'Silk'],
            'Casual Wear'      => ['Cotton Daily', 'Office Wear'],
        ];
        foreach ($tree as $parent => $subs) {
            $pid = $this->put((new Category)->getTable(), ['slug' => 'test-' . Str::slug($parent)],
                ['name' => $parent, 'parent_id' => null, 'status' => 1, 'sort_order' => 1]);
            foreach ($subs as $i => $sub) {
                $sid = $this->put((new Category)->getTable(), ['slug' => 'test-' . Str::slug($sub)],
                    ['name' => $sub, 'parent_id' => $pid, 'status' => 1, 'sort_order' => $i + 1]);
                $cats[] = [$pid, $sid];
            }
        }

        // Collections and occasions
        $collections = [];
        foreach (['New Arrivals', 'Best Sellers', 'Festive Collection', 'Limited Edit'] as $i => $name) {
            $collections[] = $this->put((new Collection)->getTable(), ['slug' => 'test-' . Str::slug($name)],
                ['name' => $name, 'status' => 1, 'sort_order' => $i + 1]);
        }

        $occasions = [];
        foreach (['Wedding', 'Festive', 'Party', 'Everyday'] as $name) {
            $occasions[] = $this->put((new GiftingOccasion)->getTable(), ['slug' => 'test-' . Str::slug($name)],
                ['title' => $name, 'status' => 1]);
        }

        // Attributes and values
        $valueTable = (new Attribute)->values()->getRelated()->getTable();
        $colors = ['Ivory' => '#f3ecd9', 'Pink' => '#f1c4cc', 'Mint' => '#bfe0cf', 'Wine' => '#5e1a33', 'Black' => '#222222'];
        $defs = [
            'Color'  => array_keys($colors),
            'Size'   => ['S', 'M', 'L', 'XL'],
            'Sleeve' => ['Sleeveless', 'Three-Quarter', 'Full'],
            'Fabric' => ['Cotton', 'Georgette', 'Silk'],
        ];

        $attrs = [];
        foreach ($defs as $name => $values) {
            $aid = $this->put((new Attribute)->getTable(), ['name' => $name], ['slug' => Str::slug($name), 'status' => 1]);
            foreach ($values as $v) {
                $attrs[$aid][] = $this->put($valueTable,
                    ['attribute_id' => $aid, 'value' => $v, 'name' => $v],
                    ['slug' => Str::slug($v), 'hex_code' => $colors[$v] ?? null, 'status' => 1]);
            }
        }

        foreach (collect($cats)->flatten()->unique() as $categoryId) {
            foreach (array_keys($attrs) as $order => $aid) {
                $this->put((new CategoryAttribute)->getTable(), ['category_id' => $categoryId, 'attribute_id' => $aid],
                    ['show_in_filter' => 1, 'status' => 1, 'sort_order' => $order + 1]);
            }
        }

        // 30 products: enough for 2 pages
        File::ensureDirectoryExists(storage_path('app/public/test-products'));
        $images = collect(File::glob(public_path('assets/images/new/{best-img,arrival,new}*.png'), GLOB_BRACE))->values();
        $customerId = Schema::hasTable('customers') ? DB::table('customers')->value('id') : null;

        for ($i = 1; $i <= 30; $i++) {
            [$categoryId, $subId] = $cats[$i % count($cats)];
            $mrp = 2000 + $i * 900;
            $off = [0, 10, 20, 30, 40][$i % 5];

            $id = $this->put((new Product)->getTable(), ['sku' => "TEST-$i"], [
                'name' => "Test Chikankari Suit $i",
                'slug' => "test-chikankari-suit-$i",
                'category_id' => $categoryId,
                'subcategory_id' => $subId,
                'short_description' => 'Test product for filters',
                'mrp' => $mrp,
                'price' => round($mrp * (100 - $off) / 100),
                'stock' => $i % 7 === 0 ? 0 : 10,
                'min_qty' => 1,
                'status' => 1,
            ]);

            // older dates for some, so "New" badge and Newest sort can be checked
            DB::table((new Product)->getTable())->where('id', $id)->update(['created_at' => now()->subDays($i * 3)]);

            if ($images->isNotEmpty()) {
                foreach ([0, 1] as $n) {
                    $source = $images[($i + $n) % $images->count()];
                    $path = 'test-products/' . basename($source);
                    File::copy($source, storage_path("app/public/$path"));
                    $this->put((new ProductImage)->getTable(), ['product_id' => $id, 'image' => $path],
                        ['thumb' => $path, 'is_default' => $n === 0 ? 1 : 0]);
                }
            }

            $this->put('collection_product', ['collection_id' => $collections[$i % 4], 'product_id' => $id]);
            $this->put('occasion_product', ['occasion_id' => $occasions[$i % 4], 'product_id' => $id]);

            foreach ($attrs as $aid => $valueIds) {
                $this->put((new ProductAttributeValue)->getTable(),
                    ['product_id' => $id, 'attribute_id' => $aid, 'attribute_value_id' => $valueIds[$i % count($valueIds)]]);
            }

            if ($customerId) {
                $this->put((new ProductReview)->getTable(), ['product_id' => $id, 'customer_id' => $customerId], [
                    'rating' => [5, 4, 3][$i % 3],
                    'title' => 'Test review',
                    'review' => 'Test review',
                    'status' => 'approved',
                ]);
            }
        }

        if (!$customerId) {
            $this->command->warn('No customer found, so no reviews were added. Register one and run again.');
        }

        Cache::forget('menu.collections');
        Cache::forget('menu.occasions');
        $this->command->info('Orizaa test data added.');
    }

    // Insert or update, using only the columns your table really has
    private function put(string $table, array $keys, array $data = []): int
    {
        $columns = array_flip(Schema::getColumnListing($table));
        $keys = array_intersect_key($keys, $columns);

        if (!$keys) {
            throw new \RuntimeException("No matching key columns in $table");
        }

        $row = array_intersect_key($keys + $data + ['created_at' => now(), 'updated_at' => now()], $columns);
        DB::table($table)->updateOrInsert($keys, $row);

        return isset($columns['id']) ? (int) DB::table($table)->where($keys)->value('id') : 0;
    }
}