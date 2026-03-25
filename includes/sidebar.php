<?php
/**
 * Sidebar Component
 * Prepared for future use (e.g., blog sidebar, admin panel sidebar)
 * 
 * @package RabeetPortfolio
 */

// Sidebar configuration (for future dynamic content)
$sidebar_widgets = [
    [
        'type' => 'about',
        'title' => 'About Me',
        'content' => 'Full Stack Designer & Developer building digital experiences.'
    ],
    [
        'type' => 'categories',
        'title' => 'Categories',
        'items' => [
            ['name' => 'Web Development', 'count' => 12],
            ['name' => 'UI/UX Design', 'count' => 8],
            ['name' => 'Tutorials', 'count' => 5],
            ['name' => 'Case Studies', 'count' => 3]
        ]
    ],
    [
        'type' => 'social',
        'title' => 'Connect',
        'links' => $social_links ?? []
    ]
];
?>

<!-- Sidebar (ready for future pages like blog) -->
<aside class="sidebar">
    <?php foreach ($sidebar_widgets as $widget): ?>
    <div class="sidebar-widget glass-card">
        <h3 class="widget-title"><?php echo e($widget['title']); ?></h3>
        
        <?php if ($widget['type'] === 'about'): ?>
        <p class="widget-content"><?php echo e($widget['content']); ?></p>
        
        <?php elseif ($widget['type'] === 'categories'): ?>
        <ul class="widget-list">
            <?php foreach ($widget['items'] as $item): ?>
            <li>
                <a href="#"><?php echo e($item['name']); ?></a>
                <span class="count"><?php echo e($item['count']); ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
        
        <?php elseif ($widget['type'] === 'social'): ?>
        <div class="widget-social">
            <?php foreach ($widget['links'] as $platform => $url): ?>
            <a href="<?php echo e($url); ?>" target="_blank" rel="noopener" class="social-link">
                <i class="fab fa-<?php echo e($platform); ?>"></i>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</aside>

