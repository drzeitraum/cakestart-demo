<?php
declare(strict_types=1);

use Migrations\BaseSeed;

class DemoSeed extends BaseSeed
{
    public function run(): void
    {
        // Only populate a fresh CakeStart installation. The seed log prevents normal reruns.
        foreach (['cs_sections' => 2, 'cs_layouts' => 1, 'cs_section_cells' => 0, 'products' => 0, 'news' => 0] as $table => $expected) {
            $row = $this->fetchRow("SELECT COUNT(*) AS total FROM `{$table}`");
            if ((int)$row['total'] !== $expected) {
                throw new \RuntimeException("DemoSeed requires a fresh installation: {$table}");
            }
        }

        $default = $this->id('cs_layouts', 'template = ? AND parent_id IS NULL', ['default']);
        $home = $this->id('cs_sections', 'slug = ? AND parent_id IS NULL', ['home']);
        $notFound = $this->id('cs_sections', 'slug = ? AND parent_id IS NULL', ['404']);
        $editor = $this->id('cs_roles', 'code = ?', ['editor']);
        $this->id('cs_roles', 'code = ?', ['admin']);
        $now = date('Y-m-d H:i:s');
        $timestamps = ['created' => $now, 'modified' => $now];

        $layoutIds = ['default' => $default];
        foreach (['info' => 'Info', 'error404' => '404'] as $template => $name) {
            $this->addRow('cs_layouts', [
                'parent_id' => $default,
                'name' => $name,
                'template' => $template,
                'is_enabled' => 1,
            ] + $timestamps);
            $layoutIds[$template] = $this->id('cs_layouts', 'template = ? AND parent_id = ?', [$template, $default]);
        }

        $sectionIds = ['home' => $home, '404' => $notFound];

        $data = [
            'name' => 'Home',
            'slug' => 'home',
            'title' => '',
            'content' => '',
            'controller' => '',
            'action' => '',
            'item_suffix' => '',
            'prefix' => '',
            'meta_title' => 'CakeStart Demo – CMS for CakePHP 5',
            'meta_description' => 'Explore CakeStart, a lightweight CMS plugin for CakePHP 5, with dynamic sections, reusable layouts, content cells and an example product catalog.',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 0,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $this->updateRow('cs_sections', $sectionIds['home'], $data + ['modified' => $now]);

        $data = [
            'name' => '404',
            'slug' => '404',
            'title' => 'Page not found',
            'content' => 'The requested page does not exist or has been moved.',
            'controller' => '',
            'action' => '',
            'item_suffix' => '',
            'prefix' => '',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 0,
            'is_indexable' => 0,
            'is_in_sitemap' => 0,
            'priority' => 1,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['error404'];
        $this->updateRow('cs_sections', $sectionIds['404'], $data + ['modified' => $now]);

        $data = [
            'name' => 'Catalog',
            'slug' => 'catalog',
            'title' => '',
            'content' => "<h1>Product Catalog</h1>\r\n<p class=\"lead text-secondary\">Demo: Nested Sections, dynamic routing and product integration.</p>",
            'controller' => '',
            'action' => '',
            'item_suffix' => '',
            'prefix' => '',
            'meta_title' => 'Product Catalog – CakeStart Demo',
            'meta_description' => 'Explore a sample product catalog demonstrating nested sections, dynamic routing and application collections in CakeStart.',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 2,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $data['parent_id'] = null;
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['catalog'] = $this->id('cs_sections', 'slug = ? AND parent_id IS NULL', ['catalog']);

        $data = [
            'name' => 'Electronics',
            'slug' => 'electronics',
            'title' => '',
            'content' => '<h1>Electronics</h1>',
            'controller' => 'Products',
            'action' => '',
            'item_suffix' => '.html',
            'prefix' => '',
            'meta_title' => 'Electronics – CakeStart Demo',
            'meta_description' => 'Browse sample electronics in the CakeStart demo catalog, demonstrating product collections and dynamic detail URLs.',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 0,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $data['parent_id'] = $sectionIds['catalog'];
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['electronics'] = $this->id('cs_sections', 'slug = ? AND parent_id = ?', ['electronics', $sectionIds['catalog']]);

        $data = [
            'name' => 'Computers',
            'slug' => 'computers',
            'title' => '',
            'content' => '',
            'controller' => 'Products',
            'action' => '',
            'item_suffix' => '.php',
            'prefix' => '',
            'meta_title' => 'Computers – CakeStart Demo',
            'meta_description' => 'Explore sample computers and laptops in the CakeStart demo catalog, built with CakePHP 5.',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 2,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $data['parent_id'] = $sectionIds['catalog'];
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['computers'] = $this->id('cs_sections', 'slug = ? AND parent_id = ?', ['computers', $sectionIds['catalog']]);

        $data = [
            'name' => 'Accessories',
            'slug' => 'accessories',
            'title' => '',
            'content' => '',
            'controller' => 'Products',
            'action' => '',
            'item_suffix' => '.aspx',
            'prefix' => '',
            'meta_title' => 'Accessories – CakeStart Demo',
            'meta_description' => 'Browse sample computer accessories and see how CakeStart integrates application-specific product collections.',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 1,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $data['parent_id'] = $sectionIds['catalog'];
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['accessories'] = $this->id('cs_sections', 'slug = ? AND parent_id = ?', ['accessories', $sectionIds['catalog']]);

        $data = [
            'name' => 'About',
            'slug' => 'about',
            'title' => '',
            'content' => "<h1>About CakeStart</h1>\r\n<p class=\"lead text-secondary\">\r\n    Demo: Layout inheritance (Info → Default), shared navigation and footer.\r\n</p>\r\n<p>CakeStart is a modular CMS built on CakePHP.</p>\r\n<p>This page demonstrates layout inheritance. The header, navigation and footer are shared with the default layout.</p>",
            'controller' => '',
            'action' => '',
            'item_suffix' => '',
            'prefix' => '',
            'meta_title' => 'About CakeStart – CakePHP CMS Demo',
            'meta_description' => 'Learn how CakeStart combines CakePHP 5, dynamic routing, layout inheritance and reusable content cells in a modular CMS plugin.',
            'meta_keywords' => '',
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 4,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['info'];
        $data['parent_id'] = null;
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['about'] = $this->id('cs_sections', 'slug = ? AND parent_id IS NULL', ['about']);

        $data = [
            'name' => 'News',
            'slug' => 'news',
            'title' => null,
            'content' => null,
            'controller' => 'News',
            'action' => null,
            'item_suffix' => null,
            'prefix' => null,
            'meta_title' => 'News – CakeStart Demo',
            'meta_description' => 'Read sample news articles demonstrating CakeStart collections and dynamic routing.',
            'meta_keywords' => null,
            'is_enabled' => 1,
            'is_in_menu' => 1,
            'is_indexable' => 1,
            'is_in_sitemap' => 1,
            'priority' => 3,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $data['parent_id'] = null;
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['news'] = $this->id('cs_sections', 'slug = ? AND parent_id IS NULL', ['news']);

        $data = [
            'name' => 'Archive',
            'slug' => 'archive',
            'title' => '',
            'content' => '',
            'controller' => '',
            'action' => '',
            'item_suffix' => '',
            'prefix' => '',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'is_enabled' => 0,
            'is_in_menu' => 0,
            'is_indexable' => 0,
            'is_in_sitemap' => 0,
            'priority' => 3,
            'sitemap_changefreq' => null,
            'sitemap_priority' => null,
        ];
        $data['layout_id'] = $layoutIds['default'];
        $data['parent_id'] = $sectionIds['catalog'];
        $this->addRow('cs_sections', $data + $timestamps);
        $sectionIds['archive'] = $this->id('cs_sections', 'slug = ? AND parent_id = ?', ['archive', $sectionIds['catalog']]);

        $cells = [
            [
                'section' => 'home',
                'cell' => 'Hero',
                'action' => 'display',
                'template' => 'display',
                'params' => '{"text": "A lightweight CMS built on CakePHP. Demo: SectionCells, dynamic content and drag-and-drop ordering.", "title": "Welcome to CakeStart", "button_url": "/catalog/", "button_text": "Explore Catalog"}',
                'priority' => 0,
                'is_enabled' => 1,
            ],
            [
                'section' => 'home',
                'cell' => 'Cta',
                'action' => 'display',
                'template' => 'display',
                'params' => '{"text": "Browse our sample product catalog", "title": "Explore the Demo", "button_url": "/catalog/", "button_text": "View Products"}',
                'priority' => 3,
                'is_enabled' => 1,
            ],
            [
                'section' => 'home',
                'cell' => 'Features',
                'action' => 'display',
                'template' => 'display',
                'params' => '{"title": "CMS Features", "item_1": "Flexible Sections", "item_2": "Dynamic Layouts", "item_3": "Extensible Collections", "description_1": "Manage nested pages and dynamic routing.", "description_2": "Reuse templates with flexible layout inheritance.", "description_3": "Integrate your own controllers and application content."}',
                'priority' => 1,
                'is_enabled' => 1,
            ],
            [
                'section' => 'catalog',
                'cell' => 'Categories',
                'action' => 'display',
                'template' => 'display',
                'params' => '{"parentSlug": "catalog"}',
                'priority' => 0,
                'is_enabled' => 1,
            ],
            [
                'section' => 'home',
                'cell' => 'Categories',
                'action' => 'display',
                'template' => 'display',
                'params' => '{"parentSlug": "catalog"}',
                'priority' => 2,
                'is_enabled' => 1,
            ],
        ];
        foreach ($cells as $data) {
            $data['section_id'] = $sectionIds[$data['section']];
            unset($data['section']);
            $this->addRow('cs_section_cells', $data + $timestamps);
        }

        $products = [
            [
                'section' => 'archive',
                'title' => 'Laptop Pro 15',
                'slug' => 'laptop-pro-15',
                'description' => '',
                'price' => '1299.00',
                'image' => '',
                'priority' => 1,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Laptop Pro 15 – CakeStart Demo',
                'meta_description' => 'Explore Laptop Pro 15 in the CakeStart demo catalog. A sample product demonstrating dynamic CakePHP content.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'archive',
                'title' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => '',
                'price' => '149.00',
                'image' => '',
                'priority' => 3,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Wireless Headphones – CakeStart Demo',
                'meta_description' => 'Explore Wireless Headphones in the CakeStart demo catalog. A sample product demonstrating dynamic CakePHP content.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'electronics',
                'title' => 'Smart Watch',
                'slug' => 'smart-watch',
                'description' => null,
                'price' => '249.00',
                'image' => null,
                'priority' => 6,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Smart Watch – CakeStart Demo',
                'meta_description' => 'Explore Smart Watch in the CakeStart demo catalog. A sample product demonstrating dynamic CakePHP content.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'accessories',
                'title' => 'Laptop Backpack',
                'slug' => 'laptop-backpack',
                'description' => 'Backpack with a padded laptop compartment.',
                'price' => '69.00',
                'image' => null,
                'priority' => 5,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Laptop Backpack – CakeStart Demo',
                'meta_description' => 'Explore Laptop Backpack in the CakeStart demo catalog. Backpack with a padded laptop compartment.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'accessories',
                'title' => 'Laptop Stand',
                'slug' => 'laptop-stand',
                'description' => 'Adjustable stand for notebook computers.',
                'price' => '45.00',
                'image' => null,
                'priority' => 4,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Laptop Stand – CakeStart Demo',
                'meta_description' => 'Explore Laptop Stand in the CakeStart demo catalog. Adjustable stand for notebook computers.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'accessories',
                'title' => 'Mechanical Keyboard',
                'slug' => 'mechanical-keyboard',
                'description' => 'Mechanical keyboard for work and gaming.',
                'price' => '89.00',
                'image' => null,
                'priority' => 3,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Mechanical Keyboard – CakeStart Demo',
                'meta_description' => 'Explore Mechanical Keyboard in the CakeStart demo catalog. Mechanical keyboard for work and gaming.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'archive',
                'title' => 'USB-C Charger 65W',
                'slug' => 'usb-c-charger-65w',
                'description' => 'Compact 65 W USB-C power adapter.',
                'price' => '49.00',
                'image' => '',
                'priority' => 0,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'USB-C Charger 65W – CakeStart Demo',
                'meta_description' => 'Explore USB-C Charger 65W in the CakeStart demo catalog. Compact 65 W USB-C power adapter.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'accessories',
                'title' => 'USB-C Hub',
                'slug' => 'usb-c-hub',
                'description' => 'Multiport USB-C adapter for laptops.',
                'price' => '39.00',
                'image' => null,
                'priority' => 2,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'USB-C Hub – CakeStart Demo',
                'meta_description' => 'Explore USB-C Hub in the CakeStart demo catalog. Multiport USB-C adapter for laptops.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'accessories',
                'title' => 'Wireless Mouse',
                'slug' => 'wireless-mouse',
                'description' => 'Ergonomic wireless mouse for daily use.',
                'price' => '29.00',
                'image' => null,
                'priority' => 1,
                'is_enabled' => 0,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Wireless Mouse – CakeStart Demo',
                'meta_description' => 'Explore Wireless Mouse in the CakeStart demo catalog. Ergonomic wireless mouse for daily use.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'computers',
                'title' => 'All-in-One PC',
                'slug' => 'all-in-one-pc',
                'description' => 'Space-saving desktop with an integrated display.',
                'price' => '1099.00',
                'image' => null,
                'priority' => 13,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'All-in-One PC – CakeStart Demo',
                'meta_description' => 'Explore All-in-One PC in the CakeStart demo catalog. Space-saving desktop with an integrated display.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'computers',
                'title' => 'Desktop PC Tower',
                'slug' => 'desktop-pc-tower',
                'description' => 'Desktop computer for everyday productivity.',
                'price' => '899.00',
                'image' => null,
                'priority' => 2,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Desktop PC Tower – CakeStart Demo',
                'meta_description' => 'Explore Desktop PC Tower in the CakeStart demo catalog. Desktop computer for everyday productivity.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'computers',
                'title' => 'Gaming Laptop 16',
                'slug' => 'gaming-laptop-16',
                'description' => '16-inch notebook for games and demanding apps.',
                'price' => '1599.00',
                'image' => null,
                'priority' => 10,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Gaming Laptop 16 – CakeStart Demo',
                'meta_description' => 'Explore Gaming Laptop 16 in the CakeStart demo catalog. 16-inch notebook for games and demanding apps.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'computers',
                'title' => 'Mini PC',
                'slug' => 'mini-pc',
                'description' => 'Compact desktop computer for home or office.',
                'price' => '449.00',
                'image' => null,
                'priority' => 5,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Mini PC – CakeStart Demo',
                'meta_description' => 'Explore Mini PC in the CakeStart demo catalog. Compact desktop computer for home or office.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'computers',
                'title' => 'Ultrabook 14',
                'slug' => 'ultrabook-14',
                'description' => 'Lightweight 14-inch notebook for travel.',
                'price' => '999.00',
                'image' => null,
                'priority' => 8,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Ultrabook 14 – CakeStart Demo',
                'meta_description' => 'Explore Ultrabook 14 in the CakeStart demo catalog. Lightweight 14-inch notebook for travel.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'computers',
                'title' => 'Workstation Pro',
                'slug' => 'workstation-pro',
                'description' => 'Desktop workstation for professional workloads.',
                'price' => '2299.00',
                'image' => null,
                'priority' => 16,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Workstation Pro – CakeStart Demo',
                'meta_description' => 'Explore Workstation Pro in the CakeStart demo catalog. Desktop workstation for professional workloads.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'electronics',
                'title' => 'Action Camera 4K',
                'slug' => 'action-camera-4k',
                'description' => 'Compact action camera with 4K recording.',
                'price' => '199.00',
                'image' => null,
                'priority' => 14,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Action Camera 4K – CakeStart Demo',
                'meta_description' => 'Explore Action Camera 4K in the CakeStart demo catalog. Compact action camera with 4K recording.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'electronics',
                'title' => 'Bluetooth Speaker',
                'slug' => 'bluetooth-speaker',
                'description' => 'Portable speaker with wireless connectivity.',
                'price' => '79.00',
                'image' => null,
                'priority' => 17,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Bluetooth Speaker – CakeStart Demo',
                'meta_description' => 'Explore Bluetooth Speaker in the CakeStart demo catalog. Portable speaker with wireless connectivity.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'electronics',
                'title' => 'Gaming Monitor 27',
                'slug' => 'gaming-monitor-27',
                'description' => '27-inch monitor for gaming and work.',
                'price' => '289.00',
                'image' => null,
                'priority' => 19,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Gaming Monitor 27 – CakeStart Demo',
                'meta_description' => 'Explore Gaming Monitor 27 in the CakeStart demo catalog. 27-inch monitor for gaming and work.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'electronics',
                'title' => 'Portable SSD 1TB',
                'slug' => 'portable-ssd-1tb',
                'description' => 'Fast external solid-state storage, 1 TB.',
                'price' => '119.00',
                'image' => null,
                'priority' => 18,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Portable SSD 1TB – CakeStart Demo',
                'meta_description' => 'Explore Portable SSD 1TB in the CakeStart demo catalog. Fast external solid-state storage, 1 TB.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'electronics',
                'title' => 'Tablet 11',
                'slug' => 'tablet-11',
                'description' => '11-inch tablet for browsing and media.',
                'price' => '329.00',
                'image' => null,
                'priority' => 11,
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Tablet 11 – CakeStart Demo',
                'meta_description' => 'Explore Tablet 11 in the CakeStart demo catalog. 11-inch tablet for browsing and media.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
        ];
        foreach ($products as $data) {
            $data['section_id'] = $sectionIds[$data['section']];
            unset($data['section']);
            $this->addRow('products', $data + $timestamps);
        }

        $news = [
            [
                'section' => 'news',
                'title' => 'Welcome to our demo store',
                'slug' => 'welcome-to-our-demo-store',
                'content' => 'Explore the example catalog and discover how CakeStart organizes products and editorial content.',
                'published' => '2026-11-22',
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Welcome to our demo store – CakeStart Demo',
                'meta_description' => 'Explore the example catalog and discover how CakeStart organizes products and editorial content.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'news',
                'title' => 'New accessories in the catalog',
                'slug' => 'new-accessories',
                'content' => 'Our sample catalog now includes laptop stands, keyboards and USB-C accessories.',
                'published' => '2026-11-26',
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'New accessories in the catalog – CakeStart Demo',
                'meta_description' => 'Our sample catalog now includes laptop stands, keyboards and USB-C accessories.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
            [
                'section' => 'news',
                'title' => 'Meet the latest demo collection',
                'slug' => 'latest-demo-collection',
                'content' => 'Browse the electronics category and discover how independent application collections fit into the same site structure.',
                'published' => '2026-11-29',
                'is_enabled' => 1,
                'is_indexable' => 1,
                'is_in_sitemap' => 1,
                'meta_title' => 'Meet the latest demo collection – CakeStart Demo',
                'meta_description' => 'Browse the electronics category and discover how independent application collections fit into the same site structure.',
                'sitemap_changefreq' => null,
                'sitemap_priority' => null,
            ],
        ];
        foreach ($news as $data) {
            $data['section_id'] = $sectionIds[$data['section']];
            unset($data['section']);
            $this->addRow('news', $data + $timestamps);
        }

        // Preserve the core role policy; grant only the demo product actions.
        $permissions = [
            'products' => ['index', 'add', 'edit', 'delete', 'priority', 'toggle'],
            'news' => ['index', 'add', 'edit', 'delete', 'toggle'],
        ];
        foreach ($permissions as $controller => $actions) {
            foreach ($actions as $action) {
                $code = "admin.{$controller}.{$action}";
                $this->addRow('cs_permissions', [
                    'code' => $code,
                    'type' => 'url',
                    'is_enabled' => 1,
                    'description' => ucfirst($action) . ' ' . $controller,
                ] + $timestamps);

                if ($controller === 'products' && $action !== 'delete') {
                    $this->addRow('cs_roles_permissions', [
                        'role_id' => $editor,
                        'permission_id' => $this->id('cs_permissions', 'code = ?', [$code]),
                        'scope' => 'all',
                    ] + $timestamps);
                }
            }
        }
    }

    private function id(string $table, string $where, array $params): int
    {
        $rows = $this->query("SELECT id FROM `{$table}` WHERE {$where}", $params)->fetchAll('assoc');
        if (count($rows) !== 1) {
            throw new \RuntimeException("Expected exactly one matching row in {$table}");
        }

        return (int)$rows[0]['id'];
    }

    private function addRow(string $table, array $data): void
    {
        $columns = '`' . implode('`, `', array_keys($data)) . '`';
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $this->execute("INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})", array_values($data));
    }

    private function updateRow(string $table, int $id, array $data): void
    {
        $assignments = implode(', ', array_map(static fn(string $column): string => "`{$column}` = ?", array_keys($data)));
        $this->execute("UPDATE `{$table}` SET {$assignments} WHERE id = ?", [...array_values($data), $id]);
    }
}
