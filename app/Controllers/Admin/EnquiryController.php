<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Enquiry;

final class EnquiryController extends BaseController
{
    public function index(): void
    {
        Auth::require();
        [$status, $q] = $this->filters();
        $this->render('enquiries/index', [
            'title'  => 'Enquiries',
            'nav'    => 'enquiries',
            'result' => Enquiry::paginate($status, $q, $this->page(), 25),
            'status' => $status,
            'q'      => $q,
            'back'   => $this->currentUrl(),
        ]);
    }

    public function export(): void
    {
        Auth::require();
        [$status, $q] = $this->filters();

        $name = 'enquiries-' . ($status !== '' ? $status . '-' : '') . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Cache-Control: no-store');

        $out = fopen('php://output', 'wb');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so spreadsheet apps read accents correctly
        fputcsv($out, ['ID', 'Received', 'Status', 'Name', 'Email', 'Store URL', 'Topic', 'Plan', 'Message', 'Source page']);

        $page = 1;
        do {
            $result = Enquiry::paginate($status, $q, $page, 500);
            foreach ($result['items'] as $row) {
                fputcsv($out, array_map([self::class, 'csvCell'], [
                    $row['id'],
                    $row['created_at'],
                    Enquiry::STATUSES[$row['status']] ?? $row['status'],
                    $row['name'],
                    $row['email'],
                    $row['store_url'],
                    Enquiry::TOPICS[$row['topic']] ?? $row['topic'],
                    $row['plan_key'],
                    $row['message'],
                    $row['source_page'],
                ]));
            }
            $page++;
        } while ($page <= $result['pages']);
        fclose($out);
        exit;
    }

    public function show(string $id): void
    {
        Auth::require();
        $enquiry = Enquiry::find((int) $id) ?? $this->notFound('enquiry');
        if ($enquiry['status'] === 'new') {
            Enquiry::setStatus((int) $id, 'read');
            $enquiry['status'] = 'read';
        }
        $this->render('enquiries/show', [
            'title'   => 'Enquiry from ' . $enquiry['name'],
            'nav'     => 'enquiries',
            'enquiry' => $enquiry,
        ]);
    }

    public function status(string $id): void
    {
        Auth::require();
        Csrf::check();
        $enquiry = Enquiry::find((int) $id) ?? $this->notFound('enquiry');
        $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';
        if (!isset(Enquiry::STATUSES[$status])) {
            Session::flash('error', 'Choose a valid status.');
            redirect('/admin/enquiries/' . (int) $id);
        }
        Enquiry::setStatus((int) $id, $status);
        Activity::log('updated', 'enquiry', (int) $id, $enquiry['name'] . ' (' . Enquiry::STATUSES[$status] . ')');
        Session::flash('success', 'Marked as ' . strtolower(Enquiry::STATUSES[$status]) . '.');
        redirect($this->back('/admin/enquiries/' . (int) $id));
    }

    public function destroy(string $id): void
    {
        Auth::require();
        Csrf::check();
        $enquiry = Enquiry::find((int) $id) ?? $this->notFound('enquiry');
        Enquiry::delete((int) $id);
        Activity::log('deleted', 'enquiry', (int) $id, $enquiry['name']);
        Session::flash('success', 'The enquiry from ' . $enquiry['name'] . ' was deleted.');
        $back = $this->back('/admin/enquiries');
        redirect(str_starts_with($back, '/admin/enquiries/' . (int) $id) ? '/admin/enquiries' : $back);
    }

    /* ----------------------------------------------------------- helpers */

    /** @return array{0:string, 1:string} */
    private function filters(): array
    {
        $status = (string) query_param('status');
        return [isset(Enquiry::STATUSES[$status]) ? $status : '', mb_substr((string) query_param('q'), 0, 80)];
    }

    /** Neutralise spreadsheet formulas (CSV injection): prefix risky first characters with a quote. */
    public static function csvCell($value): string
    {
        $value = (string) ($value ?? '');
        return ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) ? "'" . $value : $value;
    }
}
