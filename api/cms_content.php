<?php
declare(strict_types=1);
require_once __DIR__ . '/_cms.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    cms_require();
    $profile = db()->query('SELECT * FROM site_profile ORDER BY id LIMIT 1')->fetch() ?: null;
    $sections = db()->query('SELECT id, slug, title, status, sort_order FROM portfolio_sections ORDER BY sort_order, id')->fetchAll();
    $items = db()->query('SELECT id, section_id, title, subtitle, content, image_path, status, sort_order
                          FROM portfolio_items ORDER BY sort_order, id')->fetchAll();
    foreach ($items as &$it) {
        $it['meta'] = cms_item_meta((int) $it['id']);
    }
    unset($it);
    cms_ok(['profile' => $profile, 'sections' => $sections, 'items' => $items]);
}

if ($method !== 'POST') {
    cms_err('Method not allowed', 405);
}

$d = cms_body();
cms_verify_csrf();
$action = (string) ($d['action'] ?? '');

function cms_meta_map(array $raw): array
{
    $out = [];
    foreach ($raw as $k => $v) {
        $k = strtolower(trim((string) $k));
        if ($k === '' || !preg_match('/^[a-z0-9_]{1,100}$/', $k)) {
            cms_err("Meta key '$k' is not allowed", 400);
        }
        $out[$k] = trim((string) $v);
    }
    return $out;
}

try {
    switch ($action) {
        case 'save_profile':
            $name = trim((string) ($d['full_name'] ?? ''));
            if ($name === '' || mb_strlen($name) > 150) {
                cms_err('Your name is required (max 150 characters)', 400);
            }
            $fields = [
                'full_name' => $name,
                'title_tagline' => trim((string) ($d['title_tagline'] ?? '')),
                'bio' => trim((string) ($d['bio'] ?? '')),
                'avatar_path' => trim((string) ($d['avatar_path'] ?? '')),
                'email' => trim((string) ($d['email'] ?? '')),
                'github_url' => trim((string) ($d['github_url'] ?? '')),
                'linkedin_url' => trim((string) ($d['linkedin_url'] ?? '')),
                'location' => trim((string) ($d['location'] ?? '')),
            ];
            $id = (int) db()->query('SELECT id FROM site_profile ORDER BY id LIMIT 1')->fetchColumn();
            if ($id > 0) {
                db()->prepare('UPDATE site_profile SET full_name=:full_name, title_tagline=:title_tagline, bio=:bio,
                               avatar_path=:avatar_path, email=:email, github_url=:github_url,
                               linkedin_url=:linkedin_url, location=:location WHERE id=:id')
                    ->execute($fields + ['id' => $id]);
            } else {
                db()->prepare('INSERT INTO site_profile (full_name, title_tagline, bio, avatar_path, email, github_url, linkedin_url, location)
                               VALUES (:full_name, :title_tagline, :bio, :avatar_path, :email, :github_url, :linkedin_url, :location)')
                    ->execute($fields);
            }
            cms_ok(['profile' => db()->query('SELECT * FROM site_profile ORDER BY id LIMIT 1')->fetch()]);

        case 'save_item':
            $title = trim((string) ($d['title'] ?? ''));
            $sectionId = (int) ($d['section_id'] ?? 0);
            if ($title === '' || mb_strlen($title) > 255) {
                cms_err('Title is required (max 255 characters)', 400);
            }
            if ($sectionId < 1) {
                cms_err('Pick a section', 400);
            }
            $status = ($d['status'] ?? '') === 'published' ? 'published' : 'draft';
            $p = [
                'section_id' => $sectionId,
                'title' => $title,
                'subtitle' => trim((string) ($d['subtitle'] ?? '')) ?: null,
                'content' => trim((string) ($d['content'] ?? '')) ?: null,
                'image_path' => trim((string) ($d['image_path'] ?? '')) ?: null,
                'status' => $status,
                'sort_order' => (int) ($d['sort_order'] ?? 0),
            ];
            $meta = cms_meta_map((array) ($d['meta'] ?? []));
            $id = (int) ($d['id'] ?? 0);
            $pdo = db();
            $pdo->beginTransaction();
            try {
                if ($id > 0) {
                    $p['id'] = $id;
                    $pdo->prepare('UPDATE portfolio_items SET section_id=:section_id, title=:title, subtitle=:subtitle,
                                   content=:content, image_path=:image_path, status=:status, sort_order=:sort_order
                                   WHERE id=:id')->execute($p);
                } else {
                    $pdo->prepare('INSERT INTO portfolio_items (section_id, title, subtitle, content, image_path, status, sort_order)
                                   VALUES (:section_id, :title, :subtitle, :content, :image_path, :status, :sort_order)')->execute($p);
                    $id = (int) $pdo->lastInsertId();
                }
                $pdo->prepare('DELETE FROM project_meta WHERE item_id = ?')->execute([$id]);
                $ins = $pdo->prepare('INSERT INTO project_meta (item_id, meta_key, meta_value) VALUES (?, ?, ?)');
                foreach ($meta as $k => $v) {
                    $ins->execute([$id, $k, $v]);
                }
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
            cms_ok(['item_id' => $id]);

        case 'delete_item':
            $id = (int) ($d['id'] ?? 0);
            if ($id < 1) {
                cms_err('Missing item id', 400);
            }
            db()->prepare('DELETE FROM portfolio_items WHERE id = ?')->execute([$id]);
            cms_ok(['deleted' => $id]);

        case 'save_section':
            $slug = strtolower(trim((string) ($d['slug'] ?? '')));
            $title = trim((string) ($d['title'] ?? ''));
            if (!preg_match('/^[a-z0-9-]{1,50}$/', $slug)) {
                cms_err('Slug: lowercase letters, numbers, dashes only (max 50)', 400);
            }
            if ($title === '' || mb_strlen($title) > 100) {
                cms_err('Title is required (max 100 characters)', 400);
            }
            $p = [
                'slug' => $slug,
                'title' => $title,
                'status' => ($d['status'] ?? '') === 'published' ? 'published' : 'draft',
                'sort_order' => (int) ($d['sort_order'] ?? 0),
            ];
            $id = (int) ($d['id'] ?? 0);
            if ($id > 0) {
                $p['id'] = $id;
                db()->prepare('UPDATE portfolio_sections SET slug=:slug, title=:title, status=:status, sort_order=:sort_order
                               WHERE id=:id')->execute($p);
            } else {
                db()->prepare('INSERT INTO portfolio_sections (slug, title, status, sort_order)
                               VALUES (:slug, :title, :status, :sort_order)')->execute($p);
                $id = (int) db()->lastInsertId();
            }
            cms_ok(['section_id' => $id]);

        case 'delete_section':
            $id = (int) ($d['id'] ?? 0);
            if ($id < 1) {
                cms_err('Missing section id', 400);
            }
            db()->prepare('DELETE FROM portfolio_sections WHERE id = ?')->execute([$id]);
            cms_ok(['deleted' => $id]);

        default:
            cms_err('Unknown action', 400);
    }
} catch (PDOException $e) {
    cms_err('Database error: ' . $e->getMessage(), 409);
}
