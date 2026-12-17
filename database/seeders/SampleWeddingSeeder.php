<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleWeddingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@etheap.test'],
            [
                'name' => 'E-Theap Admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $template = Template::where('slug', 'royal-khmer')->firstOrFail();

        $event = Event::updateOrCreate(
            ['slug' => 'visal-weds-bopha'],
            [
                'user_id' => $admin->id,
                'template_id' => $template->id,
                'title_km' => 'សិរីសួស្តីពិធីមង្គលអាពាហ៍ពិពាហ៍',
                'title_en' => 'The Wedding Celebration of Visal & Bopha',
                'event_date' => '2027-02-14 17:00:00',
                'groom_name' => 'សុខ វិសាល',
                'bride_name' => 'លី បុប្ផា',
                'parents_json' => [
                    'groom_name_en' => 'Sok Visal',
                    'bride_name_en' => 'Ly Bopha',
                    'location_name_en' => 'The Premier Center Sen Sok (Hall A), Phnom Penh',
                    'groom_father_km' => 'លោក សុខ សម្បត្តិ',
                    'groom_father_en' => 'Mr. Sok Sambath',
                    'groom_mother_km' => 'លោកស្រី ចាន់ ម៉ាលី',
                    'groom_mother_en' => 'Mrs. Chan Mali',
                    'bride_father_km' => 'ឯកឧត្តម លី វណ្ណា',
                    'bride_father_en' => 'H.E. Ly Vanna',
                    'bride_mother_km' => 'លោកជំទាវ កែវ សុភា',
                    'bride_mother_en' => 'L.C. Keo Sophea',
                ],
                'schedule_json' => [
                    [
                        'time' => '06:30 AM',
                        'title_km' => 'ពិធីហែជំនួន (កំណត់)',
                        'title_en' => "Groom's Procession",
                        'desc_km' => 'ជួបជុំភ្ញៀវកិត្តិយស និងរៀបចំក្បួនហែជំនួន',
                        'desc_en' => 'Gathering of family & honorable guests for the traditional procession.',
                    ],
                    [
                        'time' => '07:30 AM',
                        'title_km' => 'ពិធីសូត្រមន្តចម្រើនព្រះបរិត្ត',
                        'title_en' => 'Monk Blessing Ceremony',
                        'desc_km' => 'ព្រះសង្ឃសូត្រមន្តប្រសិទ្ធពរជ័យជូនគូស្វាមីភរិយា',
                        'desc_en' => 'Sacred chanting and blessings for harmony and prosperity.',
                    ],
                    [
                        'time' => '09:00 AM',
                        'title_km' => 'ពិធីកាត់សក់បង្កក់សិរី',
                        'title_en' => 'Hair Cutting Ceremony',
                        'desc_km' => 'ពិធីកាត់សក់លាងជម្រះឧបទ្រពចង្រៃ និងបើកសិរីមង្គល',
                        'desc_en' => 'Symbolic purification marking a fresh start as husband and wife.',
                    ],
                    [
                        'time' => '10:30 AM',
                        'title_km' => 'ពិធីសំពះផ្ទឹម និងចងដៃ',
                        'title_en' => 'Knot Tying & Blessing',
                        'desc_km' => 'មាតាបិតា និងភ្ញៀវកិត្តិយសចងអំបោះសីមា និងជូនពរជ័យ',
                        'desc_en' => 'Parents and loved ones tie red blessing threads around the couple’s wrists.',
                    ],
                    [
                        'time' => '05:00 PM',
                        'title_km' => 'ពិធីពិសាភោជនាហារពេលល្ងាច',
                        'title_en' => 'Evening Wedding Banquet',
                        'desc_km' => 'ទទួលស្វាគមន៍ភ្ញៀវកិត្តិយស ពិសាភោជនាហារ និងរាំលេងកម្សាន្ត',
                        'desc_en' => 'Grand reception dinner, toasts, and celebration at Hall A.',
                    ],
                ],
                'location_name' => 'មជ្ឈមណ្ឌលសន្និបាត និងពិព័រណ៍ សែនសុខ (អគារ A) រាជធានីភ្នំពេញ',
                'map_url' => 'https://maps.google.com/?q=The+Premier+Center+Sen+Sok+Phnom+Penh',
                'music_url' => '/audio/khmer-wedding-melody.wav',
                'khqr_image' => '/images/sample/sample-khqr.svg',
                'gallery_json' => [
                    '/images/sample/gallery-1.svg',
                    '/images/sample/gallery-2.svg',
                    '/images/sample/gallery-3.svg',
                    '/images/sample/gallery-4.svg',
                ],
                'is_published' => true,
            ]
        );

        $sampleGuests = [
            [
                'name' => 'ឯកឧត្តម ស៊ុន ចាន់ថុល',
                'phone' => '012 888 999',
                'rsvp_status' => 'attending',
                'pax' => 2,
                'wish_message' => 'សូមជូនពរគូស្វាមីភរិយាថ្មី មានសុភមង្គល និងស្រឡាញ់គ្នាជារៀងរហូត!',
            ],
            [
                'name' => 'លោកជំទាវ ម៉ៅ សុផាន់ណា',
                'phone' => '017 555 222',
                'rsvp_status' => 'attending',
                'pax' => 2,
                'wish_message' => 'សូមអបអរសាទរក្មួយទាំងពីរ សូមរកស៊ីមានបាន និងជោគជ័យគ្រប់ភារកិច្ច។',
            ],
            [
                'name' => 'លោក ជា សុវណ្ណ និងភរិយា',
                'phone' => '092 333 444',
                'rsvp_status' => 'pending',
                'pax' => 2,
                'wish_message' => null,
            ],
            [
                'name' => 'Ms. Emily Chen',
                'phone' => '010 777 111',
                'rsvp_status' => 'attending',
                'pax' => 1,
                'wish_message' => 'Wishing Visal and Bopha a lifetime of joy, laughter, and endless love!',
            ],
            [
                'name' => 'លោក ពេជ្រ រតនា',
                'phone' => '089 666 777',
                'rsvp_status' => 'declined',
                'pax' => 0,
                'wish_message' => 'សូមអភ័យទោសមិនបានចូលរួមដោយសារបេសកកម្មក្រៅប្រទេស តែសូមជូនពរឱ្យមានសិរីសួស្តីជ័យមង្គល!',
            ],
            [
                'name' => 'លោកបងធ្មេញស្អាត Yen Vannon',
                'phone' => '012 777 888',
                'rsvp_status' => 'attending',
                'pax' => 2,
                'wish_message' => 'សូមជូនពរគូស្វាមីភរិយាថ្មី ស្រឡាញ់គ្នាដល់ចាស់កោងខ្នង និងមានសុភមង្គលជារៀងរហូត!',
            ],
        ];

        foreach ($sampleGuests as $guestData) {
            Guest::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'name' => $guestData['name'],
                ],
                $guestData
            );
        }
    }
}
