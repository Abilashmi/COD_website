<?php
/**
 * BRIX COD website installer.
 *
 *   php database/install.php            create the database + tables, add sample content
 *   php database/install.php --no-seed  tables only
 *   php database/install.php --fresh --yes   DROP every table first (destroys data)
 *
 * Safe to re-run: tables are created only if missing and sample rows are
 * added only when their slug or key is not there yet, so admin edits survive.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\DB;
use App\Models\Admin;

$args = array_slice($argv, 1);
$fresh = in_array('--fresh', $args, true);
$seed = !in_array('--no-seed', $args, true);

$db = config('db');
echo "BRIX COD installer\n------------------\n";

// 1. Create the database if needed.
try {
    $server = new PDO(sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $db['host'], $db['port']), (string) $db['user'], (string) $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, "Could not connect to MySQL at {$db['host']}:{$db['port']}. Is it running?\n" . $e->getMessage() . "\n");
    exit(1);
}
if (!preg_match('/^[A-Za-z0-9_]+$/', (string) $db['name'])) {
    fwrite(STDERR, "DB_NAME may only contain letters, numbers and underscores.\n");
    exit(1);
}
$server->exec("CREATE DATABASE IF NOT EXISTS `{$db['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "✓ Database `{$db['name']}` ready\n";

// 2. Optionally drop everything.
if ($fresh) {
    if (!in_array('--yes', $args, true)) {
        fwrite(STDERR, "--fresh deletes every table and all content. Re-run with --fresh --yes to confirm.\n");
        exit(1);
    }
    DB::pdo()->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach (DB::all('SHOW TABLES') as $row) {
        $table = (string) array_values($row)[0];
        DB::pdo()->exec('DROP TABLE IF EXISTS `' . str_replace('`', '', $table) . '`');
    }
    DB::pdo()->exec('SET FOREIGN_KEY_CHECKS = 1');
    echo "✓ Dropped existing tables\n";
}

// 3. Schema.
$sql = (string) file_get_contents(__DIR__ . '/schema.sql');
$sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
foreach (array_filter(array_map('trim', preg_split('/;\s*(\r?\n|$)/', $sql) ?: [])) as $statement) {
    DB::pdo()->exec($statement);
}
echo "✓ Tables created\n";

// 4. Sample content.
if ($seed) {
    $counts = (require __DIR__ . '/seed.php')();
    foreach ($counts as $what => $n) {
        echo "✓ $what: $n added\n";
    }
}

// 5. First admin.
$email = (string) env('ADMIN_EMAIL', '');
$password = (string) env('ADMIN_PASSWORD', '');
if ($email !== '' && $password !== '') {
    $errors = Admin::validate(['name' => env('ADMIN_NAME', 'Site Admin'), 'email' => $email, 'password' => $password]);
    if ($errors) {
        fwrite(STDERR, '✗ Admin not created: ' . implode(' ', $errors) . "\n");
    } elseif (Admin::findByEmail($email)) {
        echo "✓ Admin $email already exists\n";
    } else {
        Admin::create((string) env('ADMIN_NAME', 'Site Admin'), $email, $password, 'owner');
        echo "✓ Admin $email created. Remove ADMIN_PASSWORD from .env now.\n";
    }
} elseif (Admin::count() === 0) {
    echo "→ No admin yet. Open " . config('url') . "/admin/setup to create one.\n";
}

echo "\nDone. Start the site with:\n  php -S localhost:8095 -t public router.php\n";
