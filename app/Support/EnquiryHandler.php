<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\RateLimit;
use App\Models\Enquiry;

/**
 * Shared contact-form handling for the fetch() endpoint and the no-JS form:
 * honeypot, time trap, rate limit (5 an hour per IP), validation, insert.
 */
final class EnquiryHandler
{
    /** @return array{ok:bool, errors:array<string,string>, message:string} */
    public static function handle(array $input): array
    {
        // Honeypot: real people never fill the hidden "website" field.
        if (trim((string) ($input['website'] ?? '')) !== '') {
            return ['ok' => true, 'errors' => [], 'message' => self::thanks()];
        }
        // Time trap: forms submitted under 2 seconds after render are bots.
        $rendered = (int) ($input['_ts'] ?? 0);
        if ($rendered > 0 && time() - $rendered < 2) {
            return ['ok' => false, 'errors' => ['form' => 'That was quick! Please check your details and send again.'], 'message' => ''];
        }

        $data = [
            'name'        => (string) ($input['name'] ?? ''),
            'email'       => (string) ($input['email'] ?? ''),
            'store_url'   => (string) ($input['store_url'] ?? ''),
            'topic'       => (string) ($input['topic'] ?? 'general'),
            'plan_key'    => (string) ($input['plan_key'] ?? ''),
            'message'     => (string) ($input['message'] ?? ''),
            'source_page' => (string) ($input['source_page'] ?? ''),
        ];
        $errors = Enquiry::validate($data);
        if ($errors) {
            return ['ok' => false, 'errors' => $errors, 'message' => ''];
        }
        if (!RateLimit::hit('enquiry', client_ip(), 5, 3600)) {
            return ['ok' => false, 'errors' => ['form' => 'You have sent several messages in a short time. Please try again in an hour.'], 'message' => ''];
        }
        Enquiry::create($data);
        return ['ok' => true, 'errors' => [], 'message' => self::thanks()];
    }

    private static function thanks(): string
    {
        return 'Thanks! Your message is with the BRIX COD team. We will reply by email.';
    }
}
