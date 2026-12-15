<?php

namespace App\Services\Seo;

/**
 * The commercial landing pages the public site advertises.
 *
 * Copy lives here rather than in the React pages so one catalogue feeds the
 * page props, the schema.org Service payload, the breadcrumb trail and the
 * sitemap. Each entry keeps the keys `StructuredData::service()` reads:
 * `title`, `service_type`, `meta_description` and `features`, where every
 * feature is `{icon, title, copy}`.
 *
 * Only claims the application can back are written here: a feature belongs in
 * this file when a screen, a config value or a test in the repository proves
 * it exists.
 */
class ProductPages
{
    /**
     * Every landing page keyed by its URL segment, in navigation order.
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return [
            'features' => $this->featuresPage(),
            'bulk-sms' => $this->bulkSmsPage(),
            'voice-broadcast' => $this->voiceBroadcastPage(),
            'email-marketing' => $this->emailMarketingPage(),
            'sms-api' => $this->smsApiPage(),
        ];
    }

    /**
     * One landing page, or null when the URL segment is unknown.
     *
     * @return array<string, mixed>|null
     */
    public function find(string $slug): ?array
    {
        return $this->all()[$slug] ?? null;
    }

    /**
     * The slug, label and heading of every landing page, for navigation.
     *
     * @return list<array{slug: string, label: string, title: string}>
     */
    public function navigation(): array
    {
        return array_values(array_map(fn (array $page): array => [
            'slug' => $page['slug'],
            'label' => $page['label'],
            'title' => $page['title'],
        ], $this->all()));
    }

    /**
     * The pages related to the one being read, in the order they are offered.
     *
     * @param  list<string>  $slugs
     * @return list<array{slug: string, label: string, title: string, summary: string, url: string}>
     */
    public function related(array $slugs): array
    {
        $pages = $this->all();
        $related = [];

        foreach ($slugs as $slug) {
            if (! isset($pages[$slug])) {
                continue;
            }

            $related[] = [
                'slug' => $pages[$slug]['slug'],
                'label' => $pages[$slug]['label'],
                'title' => $pages[$slug]['title'],
                'summary' => $pages[$slug]['lede'],
                'url' => route($pages[$slug]['route']),
            ];
        }

        return $related;
    }

    /**
     * The platform overview page.
     *
     * @return array<string, mixed>
     */
    protected function featuresPage(): array
    {
        return [
            'slug' => 'features',
            'route' => 'products.features',
            'label' => 'Platform features',
            'eyebrow' => 'Platform',
            'title' => 'One workspace for SMS, voice and email campaigns',
            'meta_title' => 'SMS, Voice & Email Platform Features | OmniCast',
            'meta_description' => 'Plan, approve and send SMS, voice and email campaigns from one workspace with a prepaid GHS wallet, delivery receipts, reports, automations and an API.',
            'service_type' => 'Multi-channel messaging platform',
            'lede' => 'OmniCast puts audience management, campaign approvals, a prepaid GHS wallet, delivery tracking and reporting in one web application, so a team can plan a broadcast, have a colleague approve it and show exactly what was delivered.',
            'features' => [
                [
                    'icon' => 'shield',
                    'title' => 'Approval workflow with a record of who did what',
                    'copy' => 'Operators draft and submit a campaign and an approver launches it. A voice recording is approved on its own before any call is dialled, and every step is kept against the person who took it.',
                ],
                [
                    'icon' => 'wallet',
                    'title' => 'One prepaid GHS wallet',
                    'copy' => 'Top up the balance and spend it on SMS, voice and email. Credit is reserved when a campaign is submitted and captured only when it launches, so a draft that is never sent costs nothing.',
                ],
                [
                    'icon' => 'users',
                    'title' => 'Contacts, lists, tags and segments',
                    'copy' => 'Import contacts from a CSV, group them into lists, tag them and save a segment for a repeat audience. Duplicate numbers can be merged, and every campaign reads the same contact book.',
                ],
                [
                    'icon' => 'dnd',
                    'title' => 'Do-not-disturb and opt-outs',
                    'copy' => 'A number on the DND list is blocked from SMS, voice and email before anything is queued. A STOP reply sets the same flag, and so does the opt-out key on a voice menu.',
                ],
                [
                    'icon' => 'workflow',
                    'title' => 'Automations that react to events',
                    'copy' => 'Start a workflow when a contact is created or tagged, or when a campaign launches or completes. Steps can send an SMS or email, add a tag or list, wait, branch on a condition, call a webhook or stop.',
                ],
                [
                    'icon' => 'chart',
                    'title' => 'Delivery receipts, reports and exports',
                    'copy' => 'Every recipient ends as delivered, undelivered, rejected, failed or expired. Campaign, contact and channel reports export to file, and webhooks push the same events into your own systems.',
                ],
            ],
            'steps' => [
                [
                    'title' => 'Build the campaign',
                    'copy' => 'Choose SMS, voice, email or a voice and SMS pairing, pick the list or segment, write the message or upload the recording, and read the estimate in GHS before you submit.',
                ],
                [
                    'title' => 'Review and launch',
                    'copy' => 'An approver checks the copy, the audience and the cost, then launches the campaign now or schedules it for a later window in the timezone you name.',
                ],
                [
                    'title' => 'Prove what happened',
                    'copy' => 'Per-recipient receipts, wallet statements, invoices and exported reports share one campaign reference, so operations and finance read the same numbers.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Which channels can OmniCast send on?',
                    'answer' => 'SMS, voice and email are the core channels, and a multi-channel campaign pairs a voice call with an SMS follow-up for the same recipient. WhatsApp Business can be connected on accounts where that service and route are enabled.',
                ],
                [
                    'question' => 'Do I pay before I send?',
                    'answer' => 'Yes. Campaigns are billed from a prepaid GHS wallet. Credit is reserved when a campaign is submitted and captured when it launches, so an abandoned draft does not use your balance.',
                ],
                [
                    'question' => 'Can a colleague approve what I write?',
                    'answer' => 'Yes. Approving campaigns is a permission of its own, so an operator can create and submit while a client administrator or compliance officer approves and launches.',
                ],
                [
                    'question' => 'Can I schedule a campaign for later?',
                    'answer' => 'Yes. A campaign can launch immediately or be queued for a start time in the timezone you set, with its own maximum retry count and retry delay for numbers that could not be reached.',
                ],
                [
                    'question' => 'How does a team share the account?',
                    'answer' => 'The account owner invites colleagues by email and assigns a role. Permissions decide who manages contacts, sender IDs, templates, campaigns, the wallet and reports, so nobody needs to share a login.',
                ],
            ],
            'related' => ['bulk-sms', 'voice-broadcast', 'email-marketing', 'sms-api'],
            'articles' => [
                'complete-guide-to-bulk-sms-in-ghana',
                'how-to-register-branded-sms-sender-id-ghana',
            ],
        ];
    }

    /**
     * The bulk SMS landing page.
     *
     * @return array<string, mixed>
     */
    protected function bulkSmsPage(): array
    {
        return [
            'slug' => 'bulk-sms',
            'route' => 'products.bulk-sms',
            'label' => 'Bulk SMS',
            'eyebrow' => 'Bulk SMS',
            'title' => 'Bulk SMS for businesses in Ghana',
            'meta_title' => 'Bulk SMS in Ghana | OmniCast',
            'meta_description' => 'Send bulk SMS in Ghana from a registered sender ID, with part-counted copy, a delivery receipt for every number and GHS pricing you see before you submit.',
            'service_type' => 'Bulk SMS',
            'lede' => 'Send one message to thousands of recipients from a sender ID your customers recognise. OmniCast counts the parts the network will bill, shows the cost before you submit, and reports what happened to every number.',
            'features' => [
                [
                    'icon' => 'sender-id',
                    'title' => 'Registered sender IDs',
                    'copy' => 'Request an alphanumeric sender ID in the dashboard and send from it once it is approved. Its status is visible to the team, so nobody builds a campaign around a name that cannot be used yet.',
                ],
                [
                    'icon' => 'template',
                    'title' => 'Part counting and personalisation',
                    'copy' => 'Write once, insert a contact field such as the first name, and watch the part count as you type. Copy stays on GSM-7 up to 160 characters; anything outside that alphabet switches the message to Unicode and is billed accordingly.',
                ],
                [
                    'icon' => 'receipt',
                    'title' => 'A delivery receipt for every number',
                    'copy' => 'Each recipient settles as delivered, undelivered, rejected, failed or expired, with the network status passed on to your webhook.',
                ],
                [
                    'icon' => 'dnd',
                    'title' => 'Lists, segments and DND',
                    'copy' => 'Send to a list, a tag or a saved segment. Numbers on the DND list and anyone who replied STOP are left out before the message is queued.',
                ],
                [
                    'icon' => 'clock',
                    'title' => 'Send now or schedule',
                    'copy' => 'Launch immediately or queue the campaign for a future time in the timezone you choose, with a retry count and delay for numbers that were unreachable.',
                ],
                [
                    'icon' => 'wallet',
                    'title' => 'The cost before you commit',
                    'copy' => 'The estimate shows recipients, SMS parts and total cost in GHS before you submit. Credit is reserved on submit and captured only when the campaign launches.',
                ],
            ],
            'steps' => [
                [
                    'title' => 'Import or pick an audience',
                    'copy' => 'Upload a CSV or choose a list, tag or segment. Duplicates are merged and opt-outs excluded before the estimate is calculated.',
                ],
                [
                    'title' => 'Write the message',
                    'copy' => 'Start from a template or write fresh copy. Placeholders are replaced per recipient and the counter shows how many parts each message will be billed as.',
                ],
                [
                    'title' => 'Submit and approve',
                    'copy' => 'A reviewer checks the copy, the audience and the cost, then approves. Launch now or at the scheduled time.',
                ],
                [
                    'title' => 'Follow delivery',
                    'copy' => 'Watch the campaign settle recipient by recipient, export the report, or receive each event on a webhook.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'How much does bulk SMS cost in Ghana?',
                    'answer' => 'The published price is on the pricing page, and every campaign shows its estimated cost in GHS before you submit. A message is billed per part, so longer copy is counted exactly as the network will bill it.',
                ],
                [
                    'question' => 'Why was my SMS split into two parts?',
                    'answer' => 'A single GSM-7 message holds 160 characters. Longer copy is split, and each part of a concatenated message holds 153 characters. Characters outside the GSM-7 alphabet, such as the cedi sign or curly quotes, switch the whole message to Unicode, where the limits are 70 and 67 characters.',
                ],
                [
                    'question' => 'Do I need a sender ID?',
                    'answer' => 'A registered alphanumeric sender ID is what recipients see instead of a bare number. Request it inside OmniCast and send from it once our team approves it.',
                ],
                [
                    'question' => 'What happens when someone replies STOP?',
                    'answer' => 'The reply sets the contact to do-not-disturb, and the number is excluded from SMS, voice and email campaigns until the flag is lifted. A recipient can also be added to DND from the contact record.',
                ],
                [
                    'question' => 'Can I send SMS from my own application?',
                    'answer' => 'Yes. An SMPP account issued to your organisation lets your software submit SMS over a bind, campaigns can be read through the versioned HTTP API, and delivery receipts arrive on signed webhooks.',
                ],
            ],
            'related' => ['sms-api', 'voice-broadcast', 'email-marketing', 'features'],
            'articles' => [
                'complete-guide-to-bulk-sms-in-ghana',
                'how-to-register-branded-sms-sender-id-ghana',
                'bulk-sms-for-churches-schools-nonprofits-ghana',
            ],
        ];
    }

    /**
     * The voice broadcast landing page.
     *
     * @return array<string, mixed>
     */
    protected function voiceBroadcastPage(): array
    {
        return [
            'slug' => 'voice-broadcast',
            'route' => 'products.voice-broadcast',
            'label' => 'Voice broadcast',
            'eyebrow' => 'Voice broadcast',
            'title' => 'Voice broadcast calls with keypad menus',
            'meta_title' => 'Voice Broadcast Calls & IVR Menus | OmniCast',
            'meta_description' => 'Send voice broadcast calls in Ghana: an approved caller ID, recorded audio or a script, a retry policy, a maximum call length and keypad options to connect, repeat or opt out.',
            'service_type' => 'Voice broadcast',
            'lede' => 'Reach people who do not read SMS. Choose the caller ID your recipients see, upload a recording or write the script, decide how often an unanswered number is tried again, and let recipients leave with a key press.',
            'features' => [
                [
                    'icon' => 'caller-id',
                    'title' => 'A caller ID you register',
                    'copy' => 'Request a voice caller ID the same way as an SMS sender ID. Once it is approved, every call in the campaign shows the name your customers know.',
                ],
                [
                    'icon' => 'voice',
                    'title' => 'Recorded audio or a script',
                    'copy' => 'Upload the audio to play when the call is answered, or write the script for the call. A recording is reviewed and approved before any call in the campaign is dialled.',
                ],
                [
                    'icon' => 'clock',
                    'title' => 'Retries and a call length limit',
                    'copy' => 'Set how many times an unanswered number is tried again, how long to wait between attempts, and the longest a single call may run, from 5 seconds to 5 minutes.',
                ],
                [
                    'icon' => 'ivr',
                    'title' => 'A keypad (IVR) menu',
                    'copy' => 'Play a prompt before the message, then map four keys to an action each: play the message, replay the prompt, request a callback or opt out. The platform always adds the opt-out key, so a recipient can leave even if the menu is not configured.',
                ],
                [
                    'icon' => 'layers',
                    'title' => 'Voice and SMS in one campaign',
                    'copy' => 'Pair each call with an SMS follow-up in a multi-channel campaign, so a missed call still leaves the message in writing. Both legs are billed from the same wallet.',
                ],
                [
                    'icon' => 'chart',
                    'title' => 'An outcome for every call',
                    'copy' => 'Calls end as answered, completed, no answer, busy, failed or cancelled, and the key press a recipient chose is kept with the call record.',
                ],
            ],
            'steps' => [
                [
                    'title' => 'Write or record the message',
                    'copy' => 'Write the script or upload the recording, and choose the caller ID the call will present.',
                ],
                [
                    'title' => 'Choose the audience and dialling rules',
                    'copy' => 'Pick the list or segment, set retries, retry delay and maximum call length, and map keypad digits to actions if you want a menu.',
                ],
                [
                    'title' => 'Approve the recording',
                    'copy' => 'A reviewer approves the audio before the campaign goes out, so the same recording plays to every recipient.',
                ],
                [
                    'title' => 'Launch and read the results',
                    'copy' => 'Calls queue to the dialler, outcomes land per recipient, and a key press on the opt-out digit sets the contact to do-not-disturb.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Do recipients need an app or data to receive a voice broadcast?',
                    'answer' => 'No. The campaign is an ordinary phone call to the number on file. If the call is not answered, it is queued again according to the retry count and delay you set.',
                ],
                [
                    'question' => 'How is a voice campaign priced?',
                    'answer' => 'Voice calls are billed per call on the published rate card, and the campaign estimate shows one call per recipient in GHS. The wallet is reserved when the campaign is submitted and captured when it launches.',
                ],
                [
                    'question' => 'What can a keypad menu do?',
                    'answer' => 'Four keys can be mapped, one action each: play the message, replay the prompt, request a callback or opt out. The opt-out key is added by the platform and cannot be remapped, so a recipient can always leave from the handset.',
                ],
                [
                    'question' => 'Can I send an SMS to the people I called?',
                    'answer' => 'Yes. A multi-channel campaign sends the voice call and the SMS follow-up to the same audience and is billed for both legs, so the message is still received if nobody answers.',
                ],
                [
                    'question' => 'How do you protect people from repeat calls?',
                    'answer' => 'Retries, retry delay and maximum call duration are set per campaign, and a contact on the DND list is never dialled at all.',
                ],
            ],
            'related' => ['bulk-sms', 'features', 'sms-api'],
            'articles' => [
                'complete-guide-to-bulk-sms-in-ghana',
                'bulk-sms-for-churches-schools-nonprofits-ghana',
            ],
        ];
    }

    /**
     * The email marketing landing page.
     *
     * @return array<string, mixed>
     */
    protected function emailMarketingPage(): array
    {
        return [
            'slug' => 'email-marketing',
            'route' => 'products.email-marketing',
            'label' => 'Email marketing',
            'eyebrow' => 'Email marketing',
            'title' => 'Email marketing for businesses in Ghana',
            'meta_title' => 'Email Marketing in Ghana | OmniCast',
            'meta_description' => 'Send branded email campaigns to your lists and segments: HTML or plain text, pictures and attachments, bounce handling, per-recipient receipts and billing in GHS.',
            'service_type' => 'Email marketing',
            'lede' => 'Write a branded email, attach the statement or notice that goes with it, and send to a list or segment. Every recipient is recorded as delivered, bounced or rejected, and the cost comes out of the same GHS wallet as SMS and voice.',
            'features' => [
                [
                    'icon' => 'mail',
                    'title' => 'HTML or plain text in a branded shell',
                    'copy' => 'Write in the rich text editor and the platform wraps the body in a consistent email shell and generates a plain-text alternative, or send plain text exactly as you typed it.',
                ],
                [
                    'icon' => 'image',
                    'title' => 'Pictures inside the message',
                    'copy' => 'Upload images while writing and they are stored with the campaign and linked from the message, so there is no separate hosting to arrange.',
                ],
                [
                    'icon' => 'paperclip',
                    'title' => 'Attachments',
                    'copy' => 'Add files to the campaign while building it. They are stored with the campaign and downloaded through the application rather than from a public link.',
                ],
                [
                    'icon' => 'bounce',
                    'title' => 'Bounce handling',
                    'copy' => 'Addresses that bounce are marked against the recipient record, and the delivery, bounce or rejection for each recipient is kept on the campaign.',
                ],
                [
                    'icon' => 'dnd',
                    'title' => 'Lists, segments and DND',
                    'copy' => 'Send to a list, tag or saved segment. Contacts on the DND list are excluded before anything is queued, and placeholders such as the first name are filled in per recipient in the subject and the body.',
                ],
                [
                    'icon' => 'wallet',
                    'title' => 'Priced per recipient, from one wallet',
                    'copy' => 'Email is billed per recipient at the published rate out of the same prepaid GHS wallet that funds SMS and voice, with the cost shown before you submit.',
                ],
            ],
            'steps' => [
                [
                    'title' => 'Choose the audience',
                    'copy' => 'Pick a list, tag or segment. Contacts on the DND list are removed and the estimate shows the recipient count and the cost.',
                ],
                [
                    'title' => 'Write the email',
                    'copy' => 'Set the subject line, choose HTML or plain text, and add pictures or attachments. Placeholders fill in the details of each recipient.',
                ],
                [
                    'title' => 'Send now or schedule',
                    'copy' => 'Submit for approval and launch immediately, or at a scheduled time in the timezone you choose.',
                ],
                [
                    'title' => 'Review delivery',
                    'copy' => 'Follow delivered, bounced and rejected recipients on the campaign, export the report, or take the events on a webhook.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'How is email priced?',
                    'answer' => 'Email is charged per recipient at the published rate on the pricing page. The campaign estimate shows recipients and total cost in GHS before submission, and the credit is captured from your wallet when the campaign launches.',
                ],
                [
                    'question' => 'Can I send marketing email to a purchased list?',
                    'answer' => 'No. Send only to people who agreed to receive your email. Imported contacts remain your responsibility, and the platform excludes anyone on the DND list before the campaign queues.',
                ],
                [
                    'question' => 'What happens to an address that bounces?',
                    'answer' => 'The recipient is recorded as bounced, the event can be delivered to your webhook, and the campaign report shows how many addresses were rejected.',
                ],
                [
                    'question' => 'Can I include an unsubscribe instruction?',
                    'answer' => 'Yes. Add a clear opt-out sentence to the body, and when someone asks to stop, set the contact to do-not-disturb so future SMS, voice and email campaigns skip them.',
                ],
                [
                    'question' => 'Can I send email and SMS in the same campaign?',
                    'answer' => 'Email is its own channel. A multi-channel campaign pairs voice with SMS, so to reach the same audience on email and SMS, send both campaigns to the same list and each is billed on its own channel.',
                ],
            ],
            'related' => ['bulk-sms', 'voice-broadcast', 'features'],
            'articles' => [
                'complete-guide-to-bulk-sms-in-ghana',
                'bulk-sms-for-churches-schools-nonprofits-ghana',
            ],
        ];
    }

    /**
     * The SMS API landing page.
     *
     * @return array<string, mixed>
     */
    protected function smsApiPage(): array
    {
        return [
            'slug' => 'sms-api',
            'route' => 'products.sms-api',
            'label' => 'SMS API',
            'eyebrow' => 'SMS API & SMPP',
            'title' => 'SMPP, webhooks and API access for developers',
            'meta_title' => 'SMS API, SMPP Bind & Signed Webhooks | OmniCast',
            'meta_description' => 'Plug OmniCast into your own software: submit SMS over an SMPP bind, receive delivery receipts on signed webhooks, and read campaigns through the versioned HTTP API.',
            'service_type' => 'SMS API',
            'lede' => 'Give your product a direct line into OmniCast. Your organisation is issued an SMPP account to submit messages over a bind, your endpoints receive delivery events on signed webhooks, and a personal access token reads campaigns from the versioned HTTP API.',
            'features' => [
                [
                    'icon' => 'key',
                    'title' => 'Personal access tokens with read and write abilities',
                    'copy' => 'Create a token under Settings -> API tokens, copy the plain value once and send it as a bearer token. Each token carries the read and write abilities it was issued with, only its hash is stored, and it can be revoked at any time.',
                ],
                [
                    'icon' => 'code',
                    'title' => 'A versioned HTTP API',
                    'copy' => 'Every endpoint lives under /api/v1 with a documented envelope, pagination and error codes: health probes, the authenticated identity, and the campaigns list and detail with status and search filters. A breaking change becomes /api/v2.',
                ],
                [
                    'icon' => 'webhook',
                    'title' => 'Signed delivery webhooks',
                    'copy' => 'Register endpoints and pick the events they subscribe to. Every delivery carries an X-Omnicast-Signature header built from the timestamp and body with the endpoint secret, and the secret can be rotated or a test delivery sent from the same screen.',
                ],
                [
                    'icon' => 'layers',
                    'title' => 'An SMPP account for submissions',
                    'copy' => 'Your organisation is issued an SMPP system ID and password and binds to the listener on port 2775 by default. Submitted messages are queued through the same SMS pipeline as the dashboard and their receipts are returned as deliver_sm.',
                ],
                [
                    'icon' => 'receipt',
                    'title' => 'The same records you see in the dashboard',
                    'copy' => 'Messages submitted over SMPP appear in the message log with their status, cost and organisation, and the campaigns your token reads are the campaigns your team built and approved, under the same campaign references.',
                ],
                [
                    'icon' => 'shield',
                    'title' => 'Limits and error codes you can plan for',
                    'copy' => 'Each token has its own rate limit — a higher ceiling for reads than for writes — and every failure returns a documented status code and error body, so an integration can back off and retry instead of guessing.',
                ],
            ],
            'steps' => [
                [
                    'title' => 'Create a personal access token',
                    'copy' => 'Open Settings -> API tokens, choose the read and write abilities the integration needs, and copy the plain value once. Send it as a bearer token on every /api/v1 call.',
                ],
                [
                    'title' => 'Register a webhook endpoint',
                    'copy' => 'Add the URL that should receive events, subscribe it to the events you handle, and keep the signing secret it was issued. Send a test delivery before going live.',
                ],
                [
                    'title' => 'Submit over SMPP and read over HTTP',
                    'copy' => 'Bind with the SMPP system ID and password issued to your organisation to submit messages, and use the token to read the campaigns and the identity behind it.',
                ],
                [
                    'title' => 'Verify and reconcile',
                    'copy' => 'Check the signature on every webhook before trusting its payload, then match the campaign references and the SMPP message log against the dashboard and wallet statements.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Is there an API reference?',
                    'answer' => 'Yes. The API documentation page covers authentication, the /api/v1 endpoints and their response envelope, webhook events and headers, the SMPP session rules and the error codes the API returns.',
                ],
                [
                    'question' => 'How are webhooks secured?',
                    'answer' => 'Every delivery carries an X-Omnicast-Signature header with a timestamp and a versioned HMAC-SHA256 value computed over the timestamp and the raw body using the endpoint secret. Recompute it and reject any request that does not match before reading the body.',
                ],
                [
                    'question' => 'How are messages submitted from my application?',
                    'answer' => 'Over an SMPP bind using the system ID and password issued with your SMPP account. The /api/v1 HTTP endpoints currently cover the public health probes, the identity behind the token and campaign reporting; they do not create or send campaigns.',
                ],
                [
                    'question' => 'Is there a separate fee for the API or SMPP?',
                    'answer' => 'No. Messages submitted over SMPP are billed on the same published per-part SMS rate as campaigns built in the dashboard, out of the prepaid GHS wallet.',
                ],
                [
                    'question' => 'How do I test an integration before going live?',
                    'answer' => 'Create a token with only the read ability, register a webhook endpoint and send it a test delivery from the settings screen, then bind to SMPP with a small set of your own numbers and check the message log and receipts.',
                ],
            ],
            'related' => ['bulk-sms', 'voice-broadcast', 'features'],
            'articles' => [
                'sms-api-integration-ghana-otp-automated-alerts',
                'complete-guide-to-bulk-sms-in-ghana',
            ],
        ];
    }
}
