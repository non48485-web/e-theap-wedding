<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ETheapApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_page_renders_templates_pricing_and_preview_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Royal Khmer Gold');
        $response->assertSee('Modern Emerald Floral');
        $response->assertSee('Golden Angkor Heritage');
        $response->assertSee('/templates/modern-floral/preview');
        $response->assertSee('$19');
        $response->assertSee('$29');
        $response->assertSee('$49');
    }

    public function test_template_preview_route_renders_requested_template(): void
    {
        $response = $this->get('/templates/modern-floral/preview');

        $response->assertOk();
        $response->assertSee('Modern Emerald Floral');
        $response->assertSee('max-w-[480px]', false);
    }

    public function test_pricing_page_renders_four_plans_comparison_and_faqs(): void
    {
        $response = $this->get('/price');

        $response->assertOk();
        $response->assertSee('$0');
        $response->assertSee('$19');
        $response->assertSee('$29');
        $response->assertSee('$49');
        $response->assertSee('Professional ($29)');
    }

    public function test_templates_catalog_renders_all_twelve_templates_and_each_preview_works(): void
    {
        $templates = Template::all();
        $this->assertCount(12, $templates);

        $catalogResponse = $this->get('/templates');
        $catalogResponse->assertOk();

        foreach ($templates as $template) {
            $catalogResponse->assertSee($template->name);
            $previewResponse = $this->get('/templates/' . $template->slug . '/preview');
            $previewResponse->assertOk();
            $previewResponse->assertSee($template->name);
            $previewResponse->assertSee('max-w-[480px]', false);
        }
    }

    public function test_public_invitation_renders_personalized_guest_and_all_sections(): void
    {
        $response = $this->get('/visal-weds-bopha?guest=' . rawurlencode('លោក សុខា'));

        $response->assertOk();
        $response->assertSee('max-w-[480px]', false);
        $response->assertSee('លោក សុខា');
        $response->assertSee('សុខ វិសាល');
        $response->assertSee('លី បុប្ផា');
        $response->assertSee('លោក សុខ សម្បត្តិ');
        $response->assertSee('ពិធីហែជំនួន');
        $response->assertSee('https://maps.google.com/?q=The+Premier+Center+Sen+Sok+Phnom+Penh', false);
        $response->assertSee('/images/sample/sample-khqr.svg', false);
        $response->assertSee('/audio/khmer-wedding-melody.wav', false);
    }

    public function test_ajax_rsvp_creates_guest_and_updates_pending_guest(): void
    {
        $event = Event::where('slug', 'visal-weds-bopha')->firstOrFail();

        // New visitor RSVP
        $createRes = $this->postJson('/invitations/' . $event->slug . '/rsvp', [
            'name' => 'Mr. Sokha Mean',
            'phone' => '012 999 000',
            'rsvp_status' => 'attending',
            'pax' => 3,
            'wish_message' => 'Congratulations to both of you!',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('guest.name', 'Mr. Sokha Mean')
            ->assertJsonPath('guest.pax', 3);

        $this->assertDatabaseHas('guests', [
            'event_id' => $event->id,
            'name' => 'Mr. Sokha Mean',
            'rsvp_status' => 'attending',
            'pax' => 3,
            'wish_message' => 'Congratulations to both of you!',
        ]);

        // Pre-imported pending guest submits RSVP
        $pendingGuest = Guest::where('event_id', $event->id)
            ->where('rsvp_status', 'pending')
            ->firstOrFail();

        $updateRes = $this->postJson('/invitations/' . $event->slug . '/rsvp', [
            'guest_id' => $pendingGuest->id,
            'name' => $pendingGuest->name,
            'rsvp_status' => 'declined',
            'pax' => 2,
            'wish_message' => 'Sending warm blessings from afar!',
        ]);

        $updateRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('guest.id', $pendingGuest->id)
            ->assertJsonPath('guest.rsvp_status', 'declined')
            ->assertJsonPath('guest.pax', 0);

        $this->assertDatabaseHas('guests', [
            'id' => $pendingGuest->id,
            'rsvp_status' => 'declined',
            'pax' => 0,
            'wish_message' => 'Sending warm blessings from afar!',
        ]);
    }

    public function test_unpublished_event_is_hidden_from_public_but_visible_to_owner(): void
    {
        $event = Event::where('slug', 'visal-weds-bopha')->firstOrFail();
        $event->update(['is_published' => false]);

        $this->get('/' . $event->slug)->assertNotFound();

        $owner = User::findOrFail($event->user_id);
        $this->actingAs($owner)->get('/' . $event->slug)->assertOk();
    }

    public function test_admin_authentication_and_event_crud_with_uploads_and_guest_import(): void
    {
        Storage::fake('public');

        // Unauthenticated redirect
        $this->get('/admin')->assertRedirect('/login');

        $admin = User::where('email', 'admin@etheap.test')->firstOrFail();
        $template = Template::where('slug', 'golden-angkor')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('visal-weds-bopha');

        // Create event with KHQR & Gallery files
        $khqr = UploadedFile::fake()->create('khqr.svg', 10, 'image/svg+xml');
        $photo1 = UploadedFile::fake()->create('photo1.png', 20, 'image/png');
        $photo2 = UploadedFile::fake()->create('photo2.png', 20, 'image/png');

        $storeRes = $this->actingAs($admin)->post('/admin/events', [
            'template_id' => $template->id,
            'slug' => 'dara-weds-kanha',
            'title_km' => 'សិរីមង្គលអាពាហ៍ពិពាហ៍',
            'title_en' => 'Wedding of Dara & Kanha',
            'event_date' => '2027-05-20 17:00:00',
            'groom_name' => 'នី តារា',
            'bride_name' => 'កែវ កញ្ញា',
            'location_name' => 'កោះពេជ្រ ភ្នំពេញ',
            'map_url' => 'https://maps.google.com/?q=Koh+Pich',
            'music_url' => '/audio/khmer-wedding-melody.wav',
            'is_published' => '1',
            'parents' => [
                'groom_name_en' => 'Ny Dara',
                'bride_name_en' => 'Keo Kanha',
                'groom_father_km' => 'លោក នី សុខុម',
                'groom_mother_km' => 'លោកស្រី មាស ដាវី',
                'bride_father_km' => 'លោក កែវ ប៊ុនណា',
                'bride_mother_km' => 'លោកស្រី លឹម ស្រីមុំ',
            ],
            'schedule' => [
                [
                    'time' => '07:00 AM',
                    'title_km' => 'ពិធីហែជំនួន',
                    'title_en' => "Groom's Procession",
                    'desc_km' => 'ជួបជុំ',
                    'desc_en' => 'Gathering',
                ],
            ],
            'khqr_upload' => $khqr,
            'gallery_uploads' => [$photo1, $photo2],
        ]);

        $createdEvent = Event::where('slug', 'dara-weds-kanha')->firstOrFail();
        $storeRes->assertRedirect(route('admin.events.edit', $createdEvent));

        $this->assertNotNull($createdEvent->khqr_image);
        Storage::disk('public')->assertExists($createdEvent->khqr_image);
        $this->assertCount(2, $createdEvent->gallery_json);
        foreach ($createdEvent->gallery_json as $path) {
            Storage::disk('public')->assertExists($path);
        }

        // Bulk import guest names
        $importRes = $this->actingAs($admin)->post(route('admin.events.guests.import', $createdEvent), [
            'guest_lines' => "លោក សុខ សំណាង\nលោកស្រី ចាន់ នី, 012 111 222\n\nលោក សុខ សំណាង",
        ]);

        $importRes->assertRedirect(route('admin.events.guests.index', $createdEvent));
        $this->assertCount(2, $createdEvent->guests()->get());

        // Guests admin view contains path-based personalized link
        $this->actingAs($admin)
            ->get(route('admin.events.guests.index', $createdEvent))
            ->assertOk()
            ->assertSee('dara-weds-kanha/' . rawurlencode('លោក_សុខ_សំណាង'), false);
    }

    public function test_path_based_root_and_event_guest_urls_and_link_generator_work(): void
    {
        $rootGuestRes = $this->get('/' . rawurlencode('លោកបងធ្មេញស្អាត_Yen_Vannon'));
        $rootGuestRes->assertOk();
        $rootGuestRes->assertSee('លោកបងធ្មេញស្អាត Yen Vannon');
        $rootGuestRes->assertSee('សុខ វិសាល');

        $eventGuestRes = $this->get('/visal-weds-bopha/' . rawurlencode('លោកបងធ្មេញស្អាត_Yen_Vannon'));
        $eventGuestRes->assertOk();
        $eventGuestRes->assertSee('លោកបងធ្មេញស្អាត Yen Vannon');

        $this->get('/generate')->assertOk()->assertSee('Guest Link Generator');
    }

    public function test_locale_switch_updates_session_locale(): void
    {
        $this->get('/lang/en')->assertRedirect();
        $this->assertSame('en', session('locale'));

        $this->getJson('/lang/km')
            ->assertOk()
            ->assertJson(['success' => true, 'locale' => 'km']);
        $this->assertSame('km', session('locale'));
    }
}
