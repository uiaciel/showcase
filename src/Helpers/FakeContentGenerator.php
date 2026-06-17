<?php

namespace Uiaciel\MultisiteDemo\Helpers;

use Uiaciel\SuryaCms\Models\Post;
use Uiaciel\SuryaCms\Models\Page;
use Uiaciel\SuryaCms\Models\Menu;
use Uiaciel\SuryaCms\Models\Gallery;
use Uiaciel\MultisiteDemo\Database\Factories\DemoPostFactory;
use Uiaciel\MultisiteDemo\Database\Factories\DemoPageFactory;
use Uiaciel\MultisiteDemo\Database\Factories\DemoMenuFactory;
use Uiaciel\MultisiteDemo\Database\Factories\DemoGalleryFactory;

/**
 * Generator untuk membuat fake content untuk demo sites
 */
class FakeContentGenerator
{
    /**
     * Generate semua konten demo
     */
    public static function generateAll(): void
    {
        self::generatePosts();
        self::generatePages();
        self::generateMenus();
        self::generateGallery();
    }

    /**
     * Generate demo posts
     */
    public static function generatePosts(int $count = 12): void
    {
        DemoPostFactory::new()->count($count)->create();

        // Buat beberapa featured posts
        DemoPostFactory::new()->featured()->count(3)->create();

        echo "Generated {$count} posts for demo\n";
    }

    /**
     * Generate demo pages
     */
    public static function generatePages(int $count = 5): void
    {
        $pages = [
            'Tentang Kami' => 'tentang-kami',
            'Layanan Kami' => 'layanan-kami',
            'Kontak' => 'kontak',
            'FAQ' => 'faq',
            'Kebijakan Privasi' => 'kebijakan-privasi'
        ];

        foreach ($pages as $title => $slug) {
            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'content' => fake()->paragraphs(7, true),
                    'status' => 'Publish',
                    'featured_image' => fake()->imageUrl(1200, 800, 'business', true),
                    'author' => 'Demo Author',
                    'meta_title' => $title,
                    'meta_description' => fake()->sentence(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        echo "Generated pages for demo\n";
    }

    /**
     * Generate demo menus
     */
    public static function generateMenus(): void
    {
        $mainMenus = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Tentang Kami', 'url' => '/tentang-kami'],
            ['label' => 'Layanan', 'url' => '/layanan-kami'],
            ['label' => 'Blog', 'url' => '/blog'],
            ['label' => 'Kontak', 'url' => '/kontak']
        ];

        foreach ($mainMenus as $index => $menuData) {
            Menu::updateOrCreate(
                ['label' => $menuData['label']],
                [
                    'url' => $menuData['url'],
                    'target' => '_self',
                    'order' => $index,
                    'status' => 'Publish',
                    'parent_id' => null,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        echo "Generated menus for demo\n";
    }

    /**
     * Generate demo gallery items
     */
    public static function generateGallery(int $count = 8): void
    {
        DemoGalleryFactory::new()->count($count)->sequence(
            fn ($sequence) => ['order' => $sequence->index + 1]
        )->create();

        echo "Generated {$count} gallery items for demo\n";
    }

    /**
     * Clear demo content
     */
    public static function clearAll(): void
    {
        Post::where('author', 'Demo Author')->delete();
        Page::whereIn('slug', ['tentang-kami', 'layanan-kami', 'kontak', 'faq', 'kebijakan-privasi'])->delete();
        Menu::whereIn('label', ['Home', 'Tentang Kami', 'Layanan', 'Blog', 'Kontak'])->delete();
        Gallery::truncate();

        echo "Cleared all demo content\n";
    }
}
