<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Render the bilingual E-Theap landing page.
     */
    public function index(): View
    {
        $templates = Template::orderBy('id')->get();
        $featuredEvent = $this->featuredEvent();

        return view('landing', [
            'templates' => $templates,
            'featuredEvent' => $featuredEvent,
            'categoryCounts' => $this->categoryCounts($templates),
        ]);
    }

    /**
     * Render the dedicated filterable template gallery page (/templates).
     */
    public function templates(Request $request): View
    {
        $templates = Template::orderBy('id')->get();
        $initialCategory = (string) $request->query('category', 'all');
        if (! in_array($initialCategory, ['all', 'wedding', 'engagement', 'birthday', 'ceremony'], true)) {
            $initialCategory = 'all';
        }

        return view('templates.index', [
            'templates' => $templates,
            'featuredEvent' => $this->featuredEvent(),
            'categoryCounts' => $this->categoryCounts($templates),
            'initialCategory' => $initialCategory,
        ]);
    }

    /**
     * Render the dedicated responsive pricing & comparison page (/price).
     */
    public function pricing(): View
    {
        $templatesCount = Template::count();
        $featuredEvent = $this->featuredEvent();

        $plans = [
            [
                'key' => 'free',
                'name_km' => 'សាកល្បងឥតគិតថ្លៃ',
                'name_en' => 'Free Demo',
                'price_usd' => 0,
                'price_khr' => 'ឥតគិតថ្លៃ',
                'tagline_km' => 'សាកល្បងបង្កើត និងមើលគំរូធៀបជាមុន',
                'tagline_en' => 'Explore templates & preview your invitation live',
                'popular' => false,
                'cta_km' => 'សាកល្បងឥឡូវ',
                'cta_en' => 'Try Live Demo',
                'features_km' => [
                    'មើលគំរូធៀបទាំង ១២ ផ្ទាល់',
                    'ប្ដូរភាសាខ្មែរ / អង់គ្លេស (KM/EN)',
                    'រាប់ថយក្រោយដល់ថ្ងៃពិធី',
                    'សាកល្បងឈ្មោះភ្ញៀវ (?guest=)',
                ],
                'features_en' => [
                    'Preview all 12 invitation templates',
                    'Instant Khmer & English toggle',
                    'Live ceremony countdown timer',
                    'Test personalized ?guest= links',
                ],
            ],
            [
                'key' => 'essential',
                'name_km' => 'កញ្ចប់មូលដ្ឋាន',
                'name_en' => 'Essential Plan',
                'price_usd' => 19,
                'price_khr' => '76,000៛',
                'tagline_km' => 'ល្អឥតខ្ចោះសម្រាប់ពិធីសាមញ្ញ និងទាន់សម័យ',
                'tagline_en' => 'Perfect for simple celebrations with core features',
                'popular' => false,
                'cta_km' => 'ជ្រើសរើស Essential',
                'cta_en' => 'Choose Essential',
                'features_km' => [
                    'ជ្រើសរើសគំរូធៀបស្អាតៗ (រហូតដល់ $25)',
                    'ឈ្មោះភ្ញៀវផ្ទាល់ខ្លួននៅលើក្របធៀប',
                    'ផែនទី Google Maps & កម្មវិធីពិធី',
                    'រូបភាព Gallery ៦ សន្លឹក និងភ្លេង',
                ],
                'features_en' => [
                    'Access classic templates (up to $25)',
                    'Personalized guest cover screen',
                    'Google Maps link & ceremony timeline',
                    'Up to 6 gallery photos & background music',
                ],
            ],
            [
                'key' => 'professional',
                'name_km' => 'កញ្ចប់ពេញនិយម',
                'name_en' => 'Professional Plan',
                'price_usd' => 29,
                'price_khr' => '116,000៛',
                'tagline_km' => 'ដំណោះស្រាយពេញលេញ ជាមួយ RSVP & KHQR',
                'tagline_en' => 'Complete solution with live RSVP, Wishes & KHQR',
                'popular' => true,
                'cta_km' => 'កម្ម៉ង់កញ្ចប់នេះ',
                'cta_en' => 'Get Professional',
                'features_km' => [
                    'គ្រប់គំរូពេញនិយមទាំង ១២ ម៉ូត',
                    'ប្រព័ន្ធ RSVP & ពាក្យជូនពរផ្ទាល់ (AJAX)',
                    'បញ្ចូល Bakong KHQR ចងដៃឌីជីថល',
                    'នាំចូលឈ្មោះភ្ញៀវច្រើន និងចម្លងតំណ 1-Click',
                ],
                'features_en' => [
                    'Unlock popular wedding & engagement themes',
                    'Live AJAX RSVP & Guestbook wishes wall',
                    'Bakong KHQR digital blessing gift card',
                    'Bulk guest import & 1-click link copier',
                ],
            ],
            [
                'key' => 'vip',
                'name_km' => 'កញ្ចប់ប្រណីត VIP',
                'name_en' => 'Royal Prestige VIP',
                'price_usd' => 49,
                'price_khr' => '196,000៛',
                'tagline_km' => 'រៀបចំជូន១០០% ជាមួយគំរូពិសេសបំផុត',
                'tagline_en' => 'All-inclusive VIP themes with concierge setup',
                'popular' => false,
                'cta_km' => 'ជ្រើសរើស VIP',
                'cta_en' => 'Choose Royal VIP',
                'features_km' => [
                    'ប្រើប្រាស់គ្រប់គំរូ VIP (Golden Angkor, Sapphire)',
                    'រូបភាព Gallery មិនកំណត់ និងភ្លេងផ្ទាល់ខ្លួន',
                    'Custom URL Slug តាមតម្រូវការ',
                    'ជំនួយការរៀបចំទិន្នន័យ និងដាក់រូបភាព ២៤/៧',
                ],
                'features_en' => [
                    'All 12 templates including VIP editions',
                    'Unlimited gallery photos & custom audio',
                    'Priority custom invitation URL slug',
                    'Dedicated 24/7 concierge setup support',
                ],
            ],
        ];

        $comparisonRows = [
            ['label_km' => 'គំរូធៀបអាចប្រើប្រាស់បាន', 'label_en' => 'Available Templates', 'free' => 'Preview Only', 'essential' => 'Standard', 'professional' => '10+ Themes', 'vip' => 'All 12+ VIP'],
            ['label_km' => 'ឈ្មោះភ្ញៀវលើក្របធៀប (?guest=)', 'label_en' => 'Personalized Cover (?guest=)', 'free' => true, 'essential' => true, 'professional' => true, 'vip' => true],
            ['label_km' => 'ប្តូរភាសាខ្មែរ / អង់គ្លេស (KM/EN)', 'label_en' => 'Khmer & English Toggle', 'free' => true, 'essential' => true, 'professional' => true, 'vip' => true],
            ['label_km' => 'នាឡិការាប់ថយក្រោយផ្ទាល់', 'label_en' => 'Live JS Countdown Timer', 'free' => true, 'essential' => true, 'professional' => true, 'vip' => true],
            ['label_km' => 'កម្មវិធីពិធី និងទីតាំង Google Maps', 'label_en' => 'Schedule Timeline & Google Maps', 'free' => true, 'essential' => true, 'professional' => true, 'vip' => true],
            ['label_km' => 'កម្រងរូបភាព Gallery', 'label_en' => 'Pre-Wedding Photo Gallery', 'free' => 'Sample', 'essential' => '6 Photos', 'professional' => '20 Photos', 'vip' => 'Unlimited'],
            ['label_km' => 'ភ្លេងកំដរពិធីផ្ទាល់ខ្លួន', 'label_en' => 'Background Music Upload / URL', 'free' => 'Default', 'essential' => true, 'professional' => true, 'vip' => true],
            ['label_km' => 'ចងដៃតាមប្រព័ន្ធ Bakong KHQR', 'label_en' => 'Bakong KHQR Digital Gift Box', 'free' => false, 'essential' => false, 'professional' => true, 'vip' => true],
            ['label_km' => 'ប្រព័ន្ធ RSVP & ពាក្យជូនពរ AJAX', 'label_en' => 'AJAX RSVP & Guestbook Wall', 'free' => false, 'essential' => 'Basic', 'professional' => true, 'vip' => true],
            ['label_km' => 'បញ្ចូលឈ្មោះភ្ញៀវច្រើននាក់ (Bulk Import)', 'label_en' => 'Bulk Guest List Import', 'free' => false, 'essential' => false, 'professional' => true, 'vip' => true],
            ['label_km' => 'ប៊ូតុងចម្លងតំណភ្ញៀវ 1-Click', 'label_en' => '1-Click Personalized Link Copier', 'free' => false, 'essential' => true, 'professional' => true, 'vip' => true],
            ['label_km' => 'URL Slug ផ្ទាល់ខ្លួន', 'label_en' => 'Custom Invitation URL Slug', 'free' => false, 'essential' => true, 'professional' => true, 'vip' => 'Priority'],
            ['label_km' => 'គ្មានស្លាក E-Theap (White-label)', 'label_en' => 'White-Label / No Watermark', 'free' => false, 'essential' => false, 'professional' => false, 'vip' => true],
            ['label_km' => 'ជំនួយការរៀបចំ និងគាំទ្រ ២៤/៧', 'label_en' => 'Dedicated Setup & 24/7 Support', 'free' => false, 'essential' => 'Chat', 'professional' => 'Priority', 'vip' => 'Concierge'],
        ];

        $faqs = [
            [
                'q_km' => 'តើខ្ញុំត្រូវបង់ប្រាក់ម្តង ឬប្រចាំខែ?',
                'q_en' => 'Is this a one-time payment or a monthly subscription?',
                'a_km' => 'លោកអ្នកទូទាត់ត្រឹមតែម្តងគត់សម្រាប់កម្មវិធីនីមួយៗ ហើយធៀបរបស់អ្នកនឹងដំណើរការរហូតដល់ចប់កម្មវិធីដោយគ្មានថ្លៃបន្ថែម។',
                'a_en' => 'Every plan is a one-time payment per event. Once activated, your invitation stays online through your celebration with zero recurring fees.',
            ],
            [
                'q_km' => 'តើអាចដាក់ឈ្មោះភ្ញៀវម្នាក់ៗនៅលើក្របធៀបបានដោយរបៀបណា?',
                'q_en' => 'How do personalized guest links work?',
                'a_km' => 'នៅក្នុង Admin Panel អ្នកអាចបញ្ចូលឈ្មោះភ្ញៀវទាំងអស់ក្នុងពេលតែមួយ រួចចុចប៊ូតុង Copy Link ដើម្បីទទួលបានតំណ ?guest=ឈ្មោះភ្ញៀវ សម្រាប់ផ្ញើតាម Telegram ឬ Messenger។',
                'a_en' => 'In the Admin Dashboard, bulk-import your guest list and click Copy Link on any row to copy a unique ?guest=Name URL ready for Telegram, Messenger, or WhatsApp.',
            ],
            [
                'q_km' => 'តើភ្ញៀវអាចស្កេន KHQR និងបញ្ជាក់ RSVP ដោយមិនចាំបាច់ចុះឈ្មោះទេឬ?',
                'q_en' => 'Do guests need an account to RSVP or send KHQR gifts?',
                'a_km' => 'ទេ! ភ្ញៀវគ្រាន់តែបើកធៀប អាចមើល KHQR ចងដៃ បញ្ជាក់ការចូលរួម ចំនួននាក់ និងសរសេរពាក្យជូនពរបានភ្លាមៗ។',
                'a_en' => 'No login required. Guests simply open the invitation link, view or download your KHQR, confirm attendance & pax, and post a wish straight into your guestbook.',
            ],
            [
                'q_km' => 'តើអាចប្តូរគំរូធៀប ឬកែប្រែព័ត៌មានក្រោយពេលបង្កើតបានទេ?',
                'q_en' => 'Can I switch templates or update event details later?',
                'a_km' => 'បាន! លោកអ្នកអាចកែប្រែថ្ងៃមង្គលការ កាលវិភាគ រូបភាព Gallery ទីតាំងផែនទី ឬផ្លាស់ប្តូរគំរូធៀបទាំង ១២ បានគ្រប់ពេល។',
                'a_en' => 'Yes! You can edit event times, schedule items, gallery photos, map links, or switch between any of our 12 templates anytime from your Admin Panel.',
            ],
            [
                'q_km' => 'តើធៀបការដំណើរការល្អលើទូរស័ព្ទ និងកុំព្យូទ័រទេ?',
                'q_en' => 'Does it work smoothly on all smartphones and desktops?',
                'a_km' => 'បាទ/ចាស! ធៀបការត្រូវបានរចនាឡើងបែប Mobile-First 480px សម្រាប់ទូរស័ព្ទគ្រប់ប្រភេទ (iPhone/Android) និងបង្ហាញយ៉ាងស្អាតនៅលើ Tablet និង Desktop។',
                'a_en' => 'Yes. Invitations use a centered 480px mobile-first layout tuned for iOS, Android, and desktop browsers, while our Landing, Pricing, and Admin pages adapt across all screen widths.',
            ],
        ];

        return view('pricing', [
            'templatesCount' => $templatesCount,
            'featuredEvent' => $featuredEvent,
            'plans' => $plans,
            'comparisonRows' => $comparisonRows,
            'faqs' => $faqs,
        ]);
    }

    /**
     * Featured published event for live demos.
     */
    private function featuredEvent(): ?Event
    {
        return Event::with('template')
            ->where('is_published', true)
            ->latest('id')
            ->first();
    }

    /**
     * Count templates by category for filter pills.
     *
     * @param  \Illuminate\Support\Collection<int, Template>  $templates
     * @return array<string, int>
     */
    private function categoryCounts($templates): array
    {
        return [
            'all' => $templates->count(),
            'wedding' => $templates->where('category', 'wedding')->count(),
            'engagement' => $templates->where('category', 'engagement')->count(),
            'birthday' => $templates->where('category', 'birthday')->count(),
            'ceremony' => $templates->where('category', 'ceremony')->count(),
        ];
    }
}
