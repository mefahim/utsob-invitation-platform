# UTSOB — Analytics, Notifications & Platform Settings Architecture
## Phase J Technical Specification & Implementation Guide

---

## 1. Executive Summary

Phase J introduces the **Creator Analytics & Host RSVP Manager**, high-speed **UTF-8 CSV Roster Streaming** with built-in defense against formula injection attacks (CWE-1236), an isolated **Email & Database Notification Pipeline** designed for shared-hosting SMTP resilience, and an upgraded **Creator Dashboard** providing live celebration metrics.

In alignment with UTSOB's **100% Free Guarantee**, all host management and CSV export capabilities are unrestricted and free from paywalls, token fees, or export limits.

---

## 2. Host RSVP Manager & Analytics Engine

The Host RSVP Manager (`/studio/{event:slug}/rsvps`) provides celebration organizers with an intuitive command center to oversee guest attendance and catering numbers.

### Key Metrics Tracked
- **Total Headcount:** Total number of expected guests (including plus-ones) confirmed for catering.
- **Confirmed RSVPs:** Total attending response parties.
- **Declined RSVPs:** Total responses indicating regretful absence.
- **Guestbook Wishes:** Total heartfelt wishes and blessings posted to the celebration wall.

### Filtering and Real-Time Search
The manager allows filtering by attendance status (`all`, `attending`, `declined`) and full-text keyword search across:
- Guest Name
- Normalized Contact (Phone & Email)
- Dietary requirements & special accommodations

```php
$rsvps = $event->rsvps()
    ->when($status !== 'all', fn ($query) => $query->where('attendance_status', $status))
    ->when(! empty($search), function ($query) use ($search) {
        $query->where(function ($sub) use ($search) {
            $sub->where('guest_name', 'like', "%{$search}%")
                ->orWhere('guest_phone', 'like', "%{$search}%")
                ->orWhere('guest_email', 'like', "%{$search}%")
                ->orWhere('dietary_notes', 'like', "%{$search}%");
        });
    })
    ->latest()
    ->paginate(20)
    ->withQueryString();
```

---

## 3. CSV Roster Stream & Formula Injection Defense (CWE-1236)

Exporting attendee rosters to spreadsheet software (Microsoft Excel, LibreOffice Calc, Google Sheets, Apple Numbers) presents two critical challenges:
1. **Unicode Script Garbling:** By default, Microsoft Excel assumes ANSI encoding unless explicitly instructed otherwise, corrupting Bengali text (e.g. `বিয়ে`, `শুভ বিবাহ`).
2. **Formula Injection (CWE-1236 / CSV Injection):** Malicious guests can supply payloads starting with formula triggers (`=`, `+`, `-`, `@`, `\t`, `\r`) that execute arbitrary commands or exfiltrate data when opened by the host.

### Remediation Implementation
- **Byte Order Mark (BOM):** Emits `\xEF\xBB\xBF` at the beginning of the streamed file, forcing Excel to parse the stream as UTF-8.
- **Formula Escape Sanitizer:** Evaluates the initial character of every exported string cell. If it matches a formula prefix, a single quote (`'`) is prepended, neutralizing dynamic formula execution while preserving visual legibility.
- **Memory-Efficient Streaming:** Employs Symfony `StreamedResponse` writing to `php://output` to prevent memory exhaustion on large guest lists.

```php
public function sanitizeForCsv(?string $value): string
{
    if ($value === null || $value === '') {
        return '';
    }

    $firstChar = substr($value, 0, 1);
    if (in_array($firstChar, ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'".$value;
    }

    return $value;
}
```

---

## 4. Resilient Notification System

UTSOB implements transactional notifications delivering to both **Mail** and **Database** channels. To protect user-facing web requests from failing due to transient SMTP outages or rate-limiting on shared hosting (Hostinger), all dispatches are wrapped in isolated `try/catch` blocks.

### Notification Types
1. **`AccountApprovedNotification`:** Dispatched when an administrator approves a creator's registration. Welcomes the creator and links them directly to the Creation Studio.
2. **`AccountRejectedNotification`:** Dispatched when an administrator rejects a registration. Conveys the administrative reason and instructions for re-evaluation.
3. **`NewRsvpReceivedNotification`:** Dispatched to the event owner whenever a guest submits or updates an RSVP. Details guest party headcount, dietary preferences, and links to the Host RSVP Manager.

### SMTP Fault Isolation Pattern
```php
try {
    if ($event->user) {
        $event->user->notify(new NewRsvpReceivedNotification($event, $result['rsvp']));
    }
} catch (\Throwable $e) {
    report($e);
}
```
This guarantees that the guest's RSVP transaction commits to the database and returns a positive HTTP 200 response even if the external mail server is slow or temporarily unreachable.

---

## 5. Creator Dashboard Upgrade

The personal Creator Dashboard (`/dashboard`) provides approved users with a comprehensive view of their celebrations:
- **Aggregate Metrics:** Published celebrations count, Draft celebrations count, Total confirmed headcount across all celebrations, and Total page views.
- **Celebration Cards:** Shows each celebration with its active status badge (`✓ Published`, `✏️ Draft`, `⛔ Suspended`), primary date, template identifier, view count, RSVP count, and quick links to the **Studio Editor**, **RSVP Roster**, and **Live Link**.
- **Recent RSVP Stream:** Displays the most recent 5 guest responses in real time with party headcount badges and excerpted wishes.

---

## 6. Access Control & Authorization

Authorization is strictly enforced by `EventPolicy`:
- `viewAnalytics(User $user, Event $event)`: Only the event creator or an authorized administrator can view analytics and RSVP lists.
- `exportRsvps(User $user, Event $event)`: Only the event creator or an administrator can download the CSV roster.
- Non-owners and unauthorized visitors receive standard HTTP 403 Forbidden responses.

---

## 7. Verification & Automated Test Suite

Phase J features 17 dedicated automated feature tests with 100% pass rate:
- `HostRsvpDashboardTest`: Tests headcount summation, search filters, non-owner 403 restriction, and admin access.
- `CsvExportTest`: Tests UTF-8 BOM, Bengali script preservation, formula injection prefixing, and export access control.
- `NotificationDispatchTest`: Tests notification dispatching across mail/database channels, payload content, and failure isolation.
- `CreatorDashboardTest`: Tests aggregate metrics, celebration cards, recent RSVPs feed, and unapproved user redirection.

Total platform automated test suite stands at **179 tests, 722 assertions, 100% passing**.
