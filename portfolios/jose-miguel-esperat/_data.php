<?php
declare(strict_types=1);
/**
 * Public data layer for the portfolio page — reads the finals CMS tables.
 * No admin/write code lives here; editing happens only in /cms.
 */
define('SITE_NAME', 'Jose Miguel Esperat');
require_once __DIR__ . '/../../config/db.php';

function e($s): string
{
    return htmlspecialchars((string) ($s ?? ''), ENT_QUOTES, 'UTF-8');
}

final class ContentRepository
{
    /** One query for all published sections + items + meta. */
    public function publishedPortfolio(): array
    {
        $sql = "SELECT s.slug AS section_slug, s.title AS section_title,
                       i.id AS item_id, i.title AS item_title, i.subtitle AS item_subtitle,
                       i.content AS item_content, i.image_path AS item_image,
                       m.meta_key, m.meta_value
                FROM portfolio_sections s
                LEFT JOIN portfolio_items i ON s.id = i.section_id AND i.status = 'published'
                LEFT JOIN project_meta m ON i.id = m.item_id
                WHERE s.status = 'published'
                ORDER BY s.sort_order ASC, i.sort_order ASC, i.id ASC, m.id ASC";
        $out = [];
        foreach (db()->query($sql)->fetchAll() as $r) {
            $slug = $r['section_slug'];
            $out[$slug] ??= ['slug' => $slug, 'title' => $r['section_title'], 'items' => []];
            if ($r['item_id'] === null) {
                continue;
            }
            $id = (int) $r['item_id'];
            $out[$slug]['items'][$id] ??= [
                'id' => $id, 'title' => $r['item_title'], 'subtitle' => $r['item_subtitle'],
                'content' => $r['item_content'], 'image' => $r['item_image'], 'meta' => [],
            ];
            if ($r['meta_key'] !== null) {
                $out[$slug]['items'][$id]['meta'][$r['meta_key']] = $r['meta_value'];
            }
        }
        return $out;
    }

    public function getProfile(): array
    {
        $row = db()->query('SELECT id, full_name, title_tagline, bio, avatar_path, email, github_url, linkedin_url, location
                            FROM site_profile LIMIT 1')->fetch();
        if ($row) {
            return $row;
        }
        return [
            'id' => 0,
            'full_name' => 'Jose Miguel Esperat',
            'title_tagline' => 'Computer Science Student & Full Stack Web Developer',
            'bio' => 'Passionate about building intuitive web applications, crafting clean code, and creating modern visual designs.',
            'avatar_path' => 'assets/uploads/profile_avatar.svg',
            'email' => 'esperatjosemiguel@gmail.com',
            'github_url' => 'https://github.com/Zurin2',
            'linkedin_url' => '',
            'location' => 'Zamboanga City, Philippines',
        ];
    }
}
