<?php

namespace App\Services;

use App\Models\MessageLog;
use App\Models\NotificationLog;
use App\Models\School;
use App\Models\Setting;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class PortalBirthdayService
{
    /**
     * Resolve school's configured timezone, falling back to Asia/Kolkata.
     */
    public function resolveSchoolTimezone(?School $school, ?array $settingsMap = null): string
    {
        if ($settingsMap === null && $school) {
            $settingsMap = Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')->all();
        }

        $tz = trim((string) ($settingsMap['timezone'] ?? $settingsMap['school_timezone'] ?? config('app.timezone', 'Asia/Kolkata')));
        if ($tz === 'UTC' && empty($settingsMap['timezone']) && empty($settingsMap['school_timezone'])) {
            $tz = 'Asia/Kolkata';
        }

        return in_array($tz, \DateTimeZone::listIdentifiers(), true) ? $tz : 'Asia/Kolkata';
    }

    /**
     * Build birthday data for portal widgets & banner using real student DOBs.
     */
    public function getBirthdayPayload(?School $school, ?Student $activeStudent = null, ?int $familyId = null, ?array $settingsMap = null): array
    {
        $tz = $this->resolveSchoolTimezone($school, $settingsMap);
        $now = Carbon::now($tz);
        $todayKey = $now->format('m-d');

        $students = Student::with(['currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name'])
            ->where('status', 'active')
            ->whereNotNull('dob')
            ->get(['id', 'branch_id', 'family_id', 'admission_no', 'name', 'dob', 'photo', 'student_mobile', 'student_email']);

        $todayBirthdays = [];
        $upcomingBirthdays = [];
        $activeIsBirthday = false;
        $activeAgeTurning = null;

        foreach ($students as $st) {
            try {
                $dob = Carbon::parse($st->dob, $tz);
            } catch (\Throwable) {
                continue;
            }

            $dobMonthDay = $dob->format('m-d');
            $nextBirthday = $dob->copy()->year($now->year)->startOfDay();
            if ($nextBirthday->lt($now->copy()->startOfDay())) {
                $nextBirthday->addYear();
            }

            $daysUntil = (int) $now->copy()->startOfDay()->diffInDays($nextBirthday, false);
            $ageTurning = max(1, (int) ($nextBirthday->year - $dob->year));

            $card = [
                'id' => $st->id,
                'name' => $st->name,
                'admission_no' => $st->admission_no,
                'photo' => $st->photo,
                'class_name' => $st->currentAcademic?->schoolClass?->name ?? 'Student',
                'section_name' => $st->currentAcademic?->section?->name ?? '',
                'dob_display' => $dob->format('d M'),
                'days_until' => $daysUntil,
                'age_turning' => $ageTurning,
                'is_today' => $dobMonthDay === $todayKey,
                'is_mine' => $activeStudent && (int) $st->id === (int) $activeStudent->id,
            ];

            if ($dobMonthDay === $todayKey) {
                $todayBirthdays[] = $card;
                if ($activeStudent && (int) $st->id === (int) $activeStudent->id) {
                    $activeIsBirthday = true;
                    $activeAgeTurning = $ageTurning;
                }
            } elseif ($daysUntil > 0 && $daysUntil <= 30) {
                $upcomingBirthdays[] = $card;
            }
        }

        usort($upcomingBirthdays, fn ($a, $b) => $a['days_until'] <=> $b['days_until']);

        $historyQuery = NotificationLog::query()
            ->where('title', 'like', '%Birthday%')
            ->latest('id')
            ->take(15);

        if ($familyId) {
            $childIds = $students->where('family_id', $familyId)->pluck('id')->all();
            $historyQuery->where(function ($q) use ($familyId, $childIds) {
                $q->where(fn ($sub) => $sub->where('receiver_type', 'parent')->where('receiver_id', $familyId));
                if (!empty($childIds)) {
                    $q->orWhere(fn ($sub) => $sub->where('receiver_type', 'student')->whereIn('receiver_id', $childIds));
                }
            });
        } elseif ($activeStudent) {
            $historyQuery->where('receiver_type', 'student')->where('receiver_id', $activeStudent->id);
        }

        $notificationHistory = $historyQuery->get(['id', 'receiver_type', 'receiver_id', 'title', 'message', 'status', 'created_at'])
            ->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'status' => $n->status,
                'sent_at' => $n->created_at?->setTimezone($tz)?->format('d M Y, h:i A'),
            ]);

        $schoolName = $school?->school_name ?: 'School';

        return [
            'timezone' => $tz,
            'today_date' => $now->format('Y-m-d'),
            'is_active_student_birthday' => $activeIsBirthday,
            'active_student_wish' => $activeIsBirthday && $activeStudent
                ? "Happy Birthday, {$activeStudent->name}! Wishing you a joyful year filled with curiosity, confidence, and academic success from everyone at {$schoolName}."
                : null,
            'active_age_turning' => $activeAgeTurning,
            'today_birthdays' => array_slice($todayBirthdays, 0, 20),
            'upcoming_birthdays' => array_slice($upcomingBirthdays, 0, 20),
            'notification_history' => $notificationHistory,
        ];
    }

    /**
     * Automatically dispatch birthday wishes (in-app + Email + SMS/WhatsApp if enabled),
     * preventing duplicate dispatches for the same school & date.
     */
    public function dispatchTodayBirthdayWishes(?School $school, ?array $settingsMap = null): int
    {
        if (!$school) {
            return 0;
        }

        if ($settingsMap === null) {
            $settingsMap = Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')->all();
        }

        $tz = $this->resolveSchoolTimezone($school, $settingsMap);
        $now = Carbon::now($tz);
        $todayDate = $now->format('Y-m-d');
        $monthDay = $now->format('m-d');

        // Fast per-day guard to avoid repeating scans on every portal refresh
        $cacheKey = "portal_bday_dispatch_{$school->school_code}_{$todayDate}";
        if (Cache::has($cacheKey)) {
            return 0;
        }

        $utcDayStart = $now->copy()->startOfDay()->setTimezone(config('app.timezone', 'UTC'));

        $students = Student::with(['family', 'currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name'])
            ->where('status', 'active')
            ->whereNotNull('dob')
            ->get();

        $sentCount = 0;
        $schoolName = $school->school_name ?: 'School';

        foreach ($students as $student) {
            try {
                $dob = Carbon::parse($student->dob, $tz);
            } catch (\Throwable) {
                continue;
            }

            if ($dob->format('m-d') !== $monthDay) {
                continue;
            }

            $studentTitle = "Happy Birthday, {$student->name}!";
            $studentMsg = "Warmest birthday wishes from {$schoolName}! May this year bring excellence, happiness, and great achievements.";

            // 1. In-app Student Birthday Notification (deduplicated per student per day)
            $alreadyStudentNotif = NotificationLog::where('receiver_type', 'student')
                ->where('receiver_id', $student->id)
                ->where('title', $studentTitle)
                ->where('created_at', '>=', $utcDayStart)
                ->exists();

            if (!$alreadyStudentNotif) {
                NotificationLog::create([
                    'branch_id' => $student->branch_id ?: 1,
                    'receiver_type' => 'student',
                    'receiver_id' => $student->id,
                    'title' => $studentTitle,
                    'message' => $studentMsg,
                    'status' => 'unread',
                ]);
                $sentCount++;
            }

            // 2. Parent In-app + External Channel Wishes (deduplicated per family+student per day)
            $family = $student->family;
            if ($family) {
                $parentName = $family->father_name ?: ($family->mother_name ?: ($family->guardian_name ?: 'Parent'));
                $parentTitle = "Birthday Wishes for {$student->name}!";
                $parentMsg = "Dear {$parentName}, wishing your child {$student->name} a very Happy Birthday! Warm regards, {$schoolName}.";

                $alreadyParentNotif = NotificationLog::where('receiver_type', 'parent')
                    ->where('receiver_id', $family->id)
                    ->where('title', $parentTitle)
                    ->where('created_at', '>=', $utcDayStart)
                    ->exists();

                if (!$alreadyParentNotif) {
                    NotificationLog::create([
                        'branch_id' => $student->branch_id ?: 1,
                        'receiver_type' => 'parent',
                        'receiver_id' => $family->id,
                        'title' => $parentTitle,
                        'message' => $parentMsg,
                        'status' => 'unread',
                    ]);
                    $sentCount++;
                }

                $this->dispatchExternalBirthdayChannels($school, $student, $family, $parentName, $parentTitle, $parentMsg, $settingsMap, $utcDayStart);
            }
        }

        Cache::put($cacheKey, true, now()->addHours(12));

        return $sentCount;
    }

    protected function dispatchExternalBirthdayChannels(
        School $school,
        Student $student,
        $family,
        string $parentName,
        string $subject,
        string $body,
        array $settingsMap,
        Carbon $utcDayStart
    ): void {
        $branchId = $student->branch_id ?: 1;
        $phone = match ($family->primary_contact) {
            'mother' => $family->mother_mobile ?: $family->father_mobile,
            'guardian' => $family->guardian_mobile ?: $family->father_mobile,
            default => $family->father_mobile ?: ($family->mother_mobile ?: $family->guardian_mobile),
        };
        $email = $family->parent_email ?: $student->student_email;

        // Email via configured school SMTP or platform Enexa mail fallback
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $alreadyEmailed = MessageLog::where('receiver_type', 'parent')
                ->where('receiver_id', $family->id)
                ->where('type', 'email')
                ->where('subject', $subject)
                ->where('created_at', '>=', $utcDayStart)
                ->exists();

            if (!$alreadyEmailed) {
                $status = 'sent';
                $err = null;
                try {
                    $this->sendBirthdayEmail($school, $email, $parentName, $subject, $body, $settingsMap);
                } catch (\Throwable $e) {
                    $status = 'failed';
                    $err = $e->getMessage();
                }

                MessageLog::create([
                    'branch_id' => $branchId,
                    'receiver_type' => 'parent',
                    'receiver_id' => $family->id,
                    'type' => 'email',
                    'recipient' => $email,
                    'subject' => $subject,
                    'message' => $body,
                    'status' => $status,
                    'error_message' => $err,
                ]);
            }
        }

        // SMS / WhatsApp when school SMS/WhatsApp integration is enabled
        $smsEnabled = ($settingsMap['sms_is_enabled'] ?? '0') === '1';
        $provider = strtolower((string) ($settingsMap['sms_provider'] ?? 'fast2sms'));
        $apiKey = trim((string) ($settingsMap['sms_api_key'] ?? ''));

        if ($phone && $smsEnabled && $apiKey !== '') {
            $channel = str_contains($provider, 'whatsapp') ? 'whatsapp' : 'sms';
            $alreadyMessaged = MessageLog::where('receiver_type', 'parent')
                ->where('receiver_id', $family->id)
                ->where('type', $channel)
                ->where('subject', $subject)
                ->where('created_at', '>=', $utcDayStart)
                ->exists();

            if (!$alreadyMessaged) {
                $cleanPhone = preg_replace('/\D/', '', (string) $phone);
                $status = 'queued';
                $err = null;

                try {
                    if ($provider === 'fast2sms' && strlen($cleanPhone) >= 10) {
                        $resp = Http::timeout(5)->withHeaders(['authorization' => $apiKey])
                            ->post('https://www.fast2sms.com/dev/bulkV2', [
                                'route' => 'q',
                                'message' => $body,
                                'numbers' => substr($cleanPhone, -10),
                            ]);
                        $status = $resp->successful() ? 'sent' : 'failed';
                        if (!$resp->successful()) {
                            $err = 'Gateway HTTP ' . $resp->status();
                        }
                    }
                } catch (\Throwable $e) {
                    $status = 'failed';
                    $err = $e->getMessage();
                }

                MessageLog::create([
                    'branch_id' => $branchId,
                    'receiver_type' => 'parent',
                    'receiver_id' => $family->id,
                    'type' => $channel,
                    'recipient' => $phone,
                    'subject' => $subject,
                    'message' => $body,
                    'status' => $status,
                    'error_message' => $err,
                ]);
            }
        }
    }

    protected function sendBirthdayEmail(School $school, string $to, string $recipientName, string $subject, string $body, array $settingsMap): void
    {
        $useCustomSmtp = ($settingsMap['smtp_is_enabled'] ?? '0') === '1'
            && !empty($settingsMap['smtp_host'])
            && !empty($settingsMap['smtp_username']);

        if ($useCustomSmtp) {
            config([
                'mail.mailers.portal_smtp' => [
                    'transport' => 'smtp',
                    'host' => $settingsMap['smtp_host'],
                    'port' => (int) ($settingsMap['smtp_port'] ?? 587),
                    'encryption' => $settingsMap['smtp_encryption'] ?? 'tls',
                    'username' => $settingsMap['smtp_username'],
                    'password' => $settingsMap['smtp_password'] ?? '',
                ],
            ]);
            $fromAddr = $settingsMap['smtp_from_address'] ?? $settingsMap['smtp_username'];
            $fromName = $settingsMap['smtp_from_name'] ?? ($school->school_name ?: 'School ERP');
            Mail::mailer('portal_smtp')->raw($body, function ($m) use ($to, $recipientName, $fromAddr, $fromName, $subject) {
                $m->from($fromAddr, $fromName)->to($to, $recipientName)->subject($subject);
            });
            return;
        }

        $mailCfg = config('services.enexa_mail');
        if (!empty($mailCfg['host']) && !empty($mailCfg['username'])) {
            config([
                'mail.mailers.enexa_smtp' => [
                    'transport' => 'smtp',
                    'host' => $mailCfg['host'],
                    'port' => $mailCfg['port'],
                    'encryption' => $mailCfg['encryption'],
                    'username' => $mailCfg['username'],
                    'password' => $mailCfg['password'],
                    'local_domain' => $mailCfg['ehlo_domain'] ?? 'enexa.in',
                ],
            ]);
            $fromAddr = $mailCfg['from_address'] ?? $mailCfg['username'];
            Mail::mailer('enexa_smtp')->raw($body, function ($m) use ($to, $recipientName, $fromAddr, $school, $subject) {
                $m->from($fromAddr, ($school->school_name ?: 'School') . ' - Enexa ERP')
                    ->to($to, $recipientName)
                    ->subject($subject);
            });
        }
    }
}

