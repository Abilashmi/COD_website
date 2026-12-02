<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class Enquiry
{
    public const STATUSES = ['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'];
    public const TOPICS = [
        'install'     => 'Installing BRIX COD',
        'pricing'     => 'Plans and pricing',
        'setup'       => 'Help setting up',
        'story'       => 'Share a customer story',
        'partnership' => 'Partnership',
        'general'     => 'Something else',
    ];

    public static function validate(array $d): array
    {
        $errors = [];
        $name = trim((string) ($d['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 120) {
            $errors['name'] = 'Please tell us your name.';
        }
        $email = trim((string) ($d['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        $store = trim((string) ($d['store_url'] ?? ''));
        if ($store !== '' && (mb_strlen($store) > 255 || !preg_match('#^(https?://)?[a-z0-9.-]+\.[a-z]{2,}(/.*)?$#i', $store))) {
            $errors['store_url'] = 'Enter your store address, like yourstore.myshopify.com.';
        }
        if (!array_key_exists((string) ($d['topic'] ?? ''), self::TOPICS)) {
            $errors['topic'] = 'Choose what you need help with.';
        }
        $message = trim((string) ($d['message'] ?? ''));
        if (mb_strlen($message) < 10) {
            $errors['message'] = 'Please add a few more details (at least 10 characters).';
        } elseif (mb_strlen($message) > 5000) {
            $errors['message'] = 'Please keep your message under 5,000 characters.';
        }
        return $errors;
    }

    public static function create(array $d): int
    {
        return DB::insert('contact_enquiries', [
            'name'        => trim((string) $d['name']),
            'email'       => strtolower(trim((string) $d['email'])),
            'store_url'   => trim((string) ($d['store_url'] ?? '')),
            'topic'       => (string) $d['topic'],
            'plan_key'    => preg_replace('/[^a-z0-9_-]/', '', (string) ($d['plan_key'] ?? '')) ?? '',
            'message'     => trim((string) $d['message']),
            'source_page' => mb_substr((string) ($d['source_page'] ?? ''), 0, 190),
            'ip_hash'     => ip_hash(),
            'user_agent'  => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
    }

    public static function paginate(string $status = '', string $q = '', int $page = 1, int $perPage = 25): array
    {
        $where = ['1=1'];
        $params = [];
        if (isset(self::STATUSES[$status])) {
            $where[] = 'status = ?';
            $params[] = $status;
        } else {
            $where[] = "status <> 'archived'";
        }
        if ($q !== '') {
            $like = '%' . like_escape($q) . '%';
            $where[] = '(name LIKE ? OR email LIKE ? OR store_url LIKE ? OR message LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM contact_enquiries WHERE $sqlWhere", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $items = DB::all("SELECT * FROM contact_enquiries WHERE $sqlWhere ORDER BY created_at DESC LIMIT "
            . (int) $perPage . ' OFFSET ' . (int) (($page - 1) * $perPage), $params);
        return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM contact_enquiries WHERE id = ?', [$id]);
    }

    public static function setStatus(int $id, string $status): void
    {
        if (isset(self::STATUSES[$status])) {
            DB::exec('UPDATE contact_enquiries SET status = ? WHERE id = ?', [$status, $id]);
        }
    }

    public static function delete(int $id): void
    {
        DB::exec('DELETE FROM contact_enquiries WHERE id = ?', [$id]);
    }

    public static function countNew(): int
    {
        return (int) DB::value("SELECT COUNT(*) FROM contact_enquiries WHERE status = 'new'");
    }

    public static function recent(int $limit = 5): array
    {
        return DB::all('SELECT * FROM contact_enquiries ORDER BY created_at DESC LIMIT ' . (int) $limit);
    }
}
