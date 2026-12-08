<?php
declare(strict_types=1);
/**
 * One-time (re-runnable) importer: copies the portfolio DETAILS from the
 * legacy database `portfolio_cms` into the finals database (`pms_inventory`).
 * The legacy CMS itself is not carried over — /cms is the new editor.
 *
 * Run:  php scripts/import_portfolio.php
 */

$cfg = [
    'host' => '127.0.0.1', 'port' => 3306,
    'user' => 'root', 'pass' => '',
    'char' => 'utf8mb4',
];
$src = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};dbname=portfolio_cms;charset={$cfg['char']}", $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$dst = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};dbname=pms_inventory;charset={$cfg['char']}", $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
]);

$dst->beginTransaction();
try {
    // Clear in dependency order (child first). Tables were created by sql/08_portfolio_cms.sql.
    foreach (['project_meta', 'portfolio_items', 'portfolio_sections', 'site_profile'] as $t) {
        $dst->exec("DELETE FROM `$t`");
    }

    $profile = $src->query('SELECT * FROM site_profile ORDER BY id LIMIT 1')->fetch();
    if ($profile) {
        $dst->prepare('INSERT INTO site_profile
            (id, full_name, title_tagline, bio, avatar_path, email, github_url, linkedin_url, location)
            VALUES (:id, :full_name, :title_tagline, :bio, :avatar_path, :email, :github_url, :linkedin_url, :location)')
            ->execute([
                'id' => (int) $profile['id'],
                'full_name' => $profile['full_name'],
                'title_tagline' => $profile['title_tagline'],
                'bio' => $profile['bio'],
                'avatar_path' => $profile['avatar_path'],
                'email' => $profile['email'],
                'github_url' => $profile['github_url'],
                'linkedin_url' => $profile['linkedin_url'],
                'location' => $profile['location'],
            ]);
    }

    $sections = $src->query('SELECT id, slug, title, status, sort_order FROM portfolio_sections ORDER BY id')->fetchAll();
    $stmt = $dst->prepare('INSERT INTO portfolio_sections (id, slug, title, status, sort_order)
                           VALUES (:id, :slug, :title, :status, :sort)');
    foreach ($sections as $s) {
        $stmt->execute([
            'id' => (int) $s['id'], 'slug' => $s['slug'], 'title' => $s['title'],
            'status' => $s['status'], 'sort' => (int) $s['sort_order'],
        ]);
    }

    $items = $src->query('SELECT id, section_id, title, subtitle, content, image_path, status, sort_order, created_at
                          FROM portfolio_items ORDER BY id')->fetchAll();
    $stmt = $dst->prepare('INSERT INTO portfolio_items
        (id, section_id, title, subtitle, content, image_path, status, sort_order, created_at)
        VALUES (:id, :section_id, :title, :subtitle, :content, :image_path, :status, :sort_order, :created_at)');
    foreach ($items as $i) {
        $stmt->execute([
            'id' => (int) $i['id'], 'section_id' => (int) $i['section_id'],
            'title' => $i['title'], 'subtitle' => $i['subtitle'], 'content' => $i['content'],
            'image_path' => $i['image_path'], 'status' => $i['status'],
            'sort_order' => (int) $i['sort_order'], 'created_at' => $i['created_at'],
        ]);
    }

    $meta = $src->query('SELECT item_id, meta_key, meta_value FROM project_meta ORDER BY id')->fetchAll();
    $stmt = $dst->prepare('INSERT INTO project_meta (item_id, meta_key, meta_value)
                           VALUES (:item_id, :meta_key, :meta_value)');
    foreach ($meta as $m) {
        $stmt->execute([
            'item_id' => (int) $m['item_id'], 'meta_key' => $m['meta_key'], 'meta_value' => $m['meta_value'],
        ]);
    }

    // New CMS account (change the password after first login).
    $exists = $dst->query("SELECT COUNT(*) AS n FROM cms_users WHERE username = 'jm'")->fetch();
    if ((int) $exists['n'] === 0) {
        $dst->prepare('INSERT INTO cms_users (username, email, password_hash) VALUES (?, ?, ?)')
            ->execute(['jm', 'esperatjosemiguel@gmail.com', password_hash('changeme', PASSWORD_DEFAULT)]);
    }

    $dst->commit();
    echo "Imported: 1 profile, " . count($sections) . " sections, " . count($items) . " items, " . count($meta) . " meta rows.\n";
} catch (Throwable $e) {
    $dst->rollBack();
    fwrite(STDERR, 'Import failed: ' . $e->getMessage() . "\n");
    exit(1);
}
