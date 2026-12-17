<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Royal Khmer Gold',
                'slug' => 'royal-khmer',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.royal-khmer',
                'price' => 29.00,
                'badge' => 'Most Popular',
                'accent_color' => '#6B0F1A',
                'preview_image' => '/images/templates/royal-khmer.svg',
                'description_km' => 'រចនាបថក្បាច់ខ្មែរពណ៌ក្រហមមាស ស័ក្តិសមសម្រាប់ពិធីមង្គលការប្រពៃណី។',
                'description_en' => 'Signature royal crimson & gold Khmer heritage wedding design.',
            ],
            [
                'name' => 'Modern Emerald Floral',
                'slug' => 'modern-floral',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.modern-floral',
                'price' => 29.00,
                'badge' => 'Trending',
                'accent_color' => '#134E3A',
                'preview_image' => '/images/templates/modern-floral.svg',
                'description_km' => 'រចនាបថបៃតងស្រស់ថ្លា បែបសម័យទំនើប ជាមួយស៊ុមផ្កាដ៏ប្រណីត។',
                'description_en' => 'Fresh botanical emerald & ivory aesthetic with graceful arches.',
            ],
            [
                'name' => 'Golden Angkor Heritage',
                'slug' => 'golden-angkor',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.golden-angkor',
                'price' => 49.00,
                'badge' => 'VIP',
                'accent_color' => '#1C1823',
                'preview_image' => '/images/templates/golden-angkor.svg',
                'description_km' => 'ភាពប្រណីតខ្ពស់ពណ៌ខ្មៅមាសអង្គរ សម្រាប់ពិធីមង្គលការលំដាប់ VIP។',
                'description_en' => 'Ultra-luxury obsidian & Angkor gold edition for grand banquets.',
            ],
            [
                'name' => 'Lotus Rose Blush',
                'slug' => 'lotus-blush',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.lotus-blush',
                'price' => 25.00,
                'badge' => 'Romantic',
                'accent_color' => '#9D3C55',
                'preview_image' => '/images/templates/lotus-blush.svg',
                'description_km' => 'ពណ៌ផ្កាឈូកស្រទន់ ផ្អែមល្ហែម និងរ៉ូមែនទិកសម្រាប់គូស្វាមីភរិយា។',
                'description_en' => 'Soft romantic rose & lotus blossom tones for dreamy celebrations.',
            ],
            [
                'name' => 'Sapphire Royal Palace',
                'slug' => 'sapphire-palace',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.sapphire-palace',
                'price' => 39.00,
                'badge' => 'Royal',
                'accent_color' => '#0F2952',
                'preview_image' => '/images/templates/sapphire-palace.svg',
                'description_km' => 'ពណ៌ខៀវត្បូងកណ្តៀង រំលេចដោយខ្សែមាសដ៏ថ្លៃថ្នូរ។',
                'description_en' => 'Regal midnight sapphire blue paired with brushed gold framing.',
            ],
            [
                'name' => 'Ivory Minimalist Luxe',
                'slug' => 'ivory-minimal',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.ivory-minimal',
                'price' => 19.00,
                'badge' => 'Essential',
                'accent_color' => '#5C4738',
                'preview_image' => '/images/templates/ivory-minimal.svg',
                'description_km' => 'រចនាបថសាមញ្ញ ថ្លៃថ្នូរ ពណ៌ភ្លុកស្រទន់ ងាយស្រួលអាន។',
                'description_en' => 'Clean warm ivory editorial typography for timeless simplicity.',
            ],
            [
                'name' => 'Ruby Mandarin Prestige',
                'slug' => 'ruby-oriental',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.ruby-oriental',
                'price' => 39.00,
                'badge' => 'Khmer-Chinese',
                'accent_color' => '#9E1B1E',
                'preview_image' => '/images/templates/ruby-oriental.svg',
                'description_km' => 'រចនាបថមង្គលការខ្មែរ-ចិន ពណ៌ក្រហមជ្រៅ និងសិរីសួស្តី។',
                'description_en' => 'Auspicious ruby red & gold double-happiness heritage style.',
            ],
            [
                'name' => 'Lavender Pastel Garden',
                'slug' => 'pastel-garden',
                'category' => 'wedding',
                'blade_view' => 'invitations.templates.pastel-garden',
                'price' => 29.00,
                'badge' => 'Floral',
                'accent_color' => '#52437B',
                'preview_image' => '/images/templates/pastel-garden.svg',
                'description_km' => 'ពណ៌ស្វាយឡាវេនឌ័រស្រទន់ ដូចសួនផ្កាក្នុងក្តីសុបិន។',
                'description_en' => 'Soft lavender & pearl botanical garden theme for outdoor weddings.',
            ],
            [
                'name' => 'Peacock Teal Engagement',
                'slug' => 'peacock-teal',
                'category' => 'engagement',
                'blade_view' => 'invitations.templates.peacock-teal',
                'price' => 29.00,
                'badge' => 'New',
                'accent_color' => '#0F626A',
                'preview_image' => '/images/templates/peacock-teal.svg',
                'description_km' => 'រចនាបថពិធីភ្ជាប់ពាក្យពណ៌ខៀវបៃតងក្ងោក ទាន់សម័យ និងលេចធ្លោ។',
                'description_en' => 'Vibrant peacock teal & gold crafted for modern engagement parties.',
            ],
            [
                'name' => 'Champagne Silk Engagement',
                'slug' => 'champagne-sunset',
                'category' => 'engagement',
                'blade_view' => 'invitations.templates.champagne-sunset',
                'price' => 25.00,
                'badge' => 'Classic',
                'accent_color' => '#8C3B2B',
                'preview_image' => '/images/templates/champagne-sunset.svg',
                'description_km' => 'ពណ៌សូត្រសាំប៉ាញ និងទឹកក្រូចដី ស័ក្តិសមសម្រាប់ពិធីភ្ជាប់ពាក្យ។',
                'description_en' => 'Warm terracotta & champagne silk palette for intimate engagements.',
            ],
            [
                'name' => 'Starlight Gala Birthday',
                'slug' => 'starlight-birthday',
                'category' => 'birthday',
                'blade_view' => 'invitations.templates.starlight-birthday',
                'price' => 19.00,
                'badge' => 'Birthday',
                'accent_color' => '#262059',
                'preview_image' => '/images/templates/starlight-birthday.svg',
                'description_km' => 'សម្រាប់ពិធីខួបកំណើត និងពិធីជប់លៀងដ៏រីករាយក្រោមពន្លឺផ្កាយ។',
                'description_en' => 'Festive indigo starlight & gold celebration card for birthdays & galas.',
            ],
            [
                'name' => 'Saffron Blessing Ceremony',
                'slug' => 'saffron-ceremony',
                'category' => 'ceremony',
                'blade_view' => 'invitations.templates.saffron-ceremony',
                'price' => 19.00,
                'badge' => 'Ceremony',
                'accent_color' => '#8A4B08',
                'preview_image' => '/images/templates/saffron-ceremony.svg',
                'description_km' => 'ស័ក្តិសមសម្រាប់ពិធីឡើងផ្ទះ ពិធីបុណ្យកុសល និងសូត្រមន្តផ្សេងៗ។',
                'description_en' => 'Warm saffron & cream spiritual theme for housewarmings & blessings.',
            ],
        ];

        foreach ($templates as $template) {
            Template::updateOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }
    }
}
