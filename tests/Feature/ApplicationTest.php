<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Feedback;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): User
    {
        return User::where('is_admin', true)->firstOrFail();
    }

    private function fakePng(int $width = 300, int $height = 200): UploadedFile
    {
        $chunk = function (string $type, string $data): string {
            return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
        };

        $ihdr = pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0);
        $raw = str_repeat("\x00".str_repeat("\xff", $width * 3), $height);
        $png = "\x89PNG\r\n\x1a\n".$chunk('IHDR', $ihdr).$chunk('IDAT', gzcompress($raw)).$chunk('IEND', '');

        $path = tempnam(sys_get_temp_dir(), 'globalspace-png');
        file_put_contents($path, $png);

        return new UploadedFile($path, 'test.png', 'image/png', null, true);
    }

    public function test_public_pages_load_successfully(): void
    {
        $routes = [
            route('home'),
            route('about'),
            route('services.index'),
            route('services.show', Service::first()),
            route('products.index'),
            route('products.show', Product::first()),
            route('projects.index'),
            route('projects.show', Project::first()),
            route('customers.index'),
            route('team.index'),
            route('blog.index'),
            route('blog.show', BlogPost::first()),
            route('contact.index'),
            route('feedback.index'),
            route('login'),
            route('register'),
            route('search', ['q' => 'globalspace']),
            route('privacy'),
            route('terms'),
            route('sitemap'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_guest_is_redirected_from_admin_area(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.services.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_users_receive_forbidden_response(): void
    {
        $user = User::where('is_admin', false)->firstOrFail();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_access_all_management_pages(): void
    {
        $this->actingAs($this->admin());

        $urls = [
            route('admin.dashboard'),
            route('admin.services.index'),
            route('admin.services.create'),
            route('admin.services.show', Service::first()),
            route('admin.services.edit', Service::first()),
            route('admin.products.index'),
            route('admin.products.create'),
            route('admin.products.show', Product::first()),
            route('admin.products.edit', Product::first()),
            route('admin.projects.index'),
            route('admin.projects.create'),
            route('admin.projects.show', Project::first()),
            route('admin.projects.edit', Project::first()),
            route('admin.customers.index'),
            route('admin.customers.create'),
            route('admin.customers.show', Customer::first()),
            route('admin.customers.edit', Customer::first()),
            route('admin.team.index'),
            route('admin.team.create'),
            route('admin.team.show', TeamMember::first()),
            route('admin.team.edit', TeamMember::first()),
            route('admin.blog-posts.index'),
            route('admin.blog-posts.create'),
            route('admin.blog-posts.show', BlogPost::first()),
            route('admin.blog-posts.edit', BlogPost::first()),
            route('admin.blog-categories.index'),
            route('admin.blog-categories.create'),
            route('admin.blog-categories.show', BlogCategory::first()),
            route('admin.blog-categories.edit', BlogCategory::first()),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.users.show', User::first()),
            route('admin.users.edit', User::first()),
            route('admin.messages.index'),
            route('admin.messages.show', ContactMessage::first()),
            route('admin.feedback.index'),
            route('admin.feedback.show', Feedback::first()),
            route('admin.newsletter.index'),
            route('admin.newsletter.show', NewsletterSubscriber::first()),
            route('profile.edit'),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_contact_form_persists_message(): void
    {
        $before = ContactMessage::count();

        $response = $this->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'phone' => '+977 9800000000',
            'subject' => 'Project enquiry',
            'message' => 'We would like to discuss a new web application.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertSame($before + 1, ContactMessage::count());
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'visitor@example.com',
            'status' => 'new',
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->from(route('contact.index'))
            ->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_feedback_is_pending_and_only_approved_feedback_is_public(): void
    {
        $response = $this->post(route('feedback.store'), [
            'name' => 'Happy Client',
            'email' => 'client@example.com',
            'rating' => 5,
            'message' => 'Outstanding delivery and communication throughout the project.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('feedback', [
            'email' => 'client@example.com',
            'status' => 'pending',
        ]);

        $this->get(route('feedback.index'))
            ->assertOk()
            ->assertDontSee('Outstanding delivery and communication throughout the project.');

        $approved = Feedback::where('status', 'approved')->firstOrFail();

        $this->get(route('feedback.index'))
            ->assertOk()
            ->assertSee(e($approved->message));
    }

    public function test_feedback_rating_is_validated(): void
    {
        $this->from(route('feedback.index'))
            ->post(route('feedback.store'), [
                'name' => 'Bad Rating',
                'email' => 'bad@example.com',
                'rating' => 9,
                'message' => 'Invalid rating should be rejected.',
            ])
            ->assertSessionHasErrors('rating');
    }

    public function test_newsletter_prevents_duplicate_subscriptions(): void
    {
        $email = 'subscriber-test@example.com';

        $this->post(route('newsletter.store'), ['email' => $email])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, NewsletterSubscriber::where('email', $email)->count());

        $this->from(route('home'))
            ->post(route('newsletter.store'), ['email' => $email])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, NewsletterSubscriber::where('email', $email)->count());
    }

    public function test_admin_can_create_update_and_delete_service_with_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $response = $this->post(route('admin.services.store'), [
            'title' => 'QA Automation',
            'short_description' => 'Automated testing for reliable releases.',
            'full_description' => 'We build maintainable automated test suites.',
            'features' => "End-to-end tests\nRegression suites",
            'icon' => 'bi-bug',
            'status' => '1',
            'image' => $this->fakePng(),
        ]);

        $response->assertRedirect(route('admin.services.index'));
        $response->assertSessionHasNoErrors();

        $service = Service::where('title', 'QA Automation')->firstOrFail();

        $this->assertSame('qa-automation', $service->slug);
        $this->assertNotNull($service->image);
        Storage::disk('public')->assertExists($service->image);

        $originalImage = $service->image;

        $this->put(route('admin.services.update', $service), [
            'title' => 'QA Automation Studio',
            'short_description' => 'Updated description.',
            'full_description' => 'Updated body copy.',
            'status' => '0',
        ])->assertRedirect(route('admin.services.index'));

        $service->refresh();

        $this->assertSame('QA Automation Studio', $service->title);
        $this->assertFalse((bool) $service->status);
        $this->assertSame($originalImage, $service->image);

        $this->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($originalImage);
    }

    public function test_admin_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->from(route('admin.services.create'))
            ->post(route('admin.services.store'), [
                'title' => 'Malicious Upload',
                'status' => '1',
                'image' => UploadedFile::fake()->create('payload.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('services', ['title' => 'Malicious Upload']);
    }

    public function test_admin_can_moderate_feedback(): void
    {
        $this->actingAs($this->admin());

        $feedback = Feedback::where('status', 'pending')->first()
            ?? Feedback::firstOrFail();

        $this->patch(route('admin.feedback.status', $feedback), ['status' => 'approved'])
            ->assertRedirect();

        $this->assertSame('approved', $feedback->fresh()->status);

        $this->patch(route('admin.feedback.status', $feedback), ['status' => 'rejected'])
            ->assertRedirect();

        $this->assertSame('rejected', $feedback->fresh()->status);
    }

    public function test_global_search_finds_content(): void
    {
        $this->get(route('search', ['q' => 'Laravel']))
            ->assertOk()
            ->assertSee('How Laravel Helps Teams Ship Reliable Software Faster');
    }

    public function test_unknown_pages_return_custom_404(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertStatus(404)
            ->assertSee('We could not find that page');
    }

    public function test_registration_creates_and_authenticates_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Member',
            'email' => 'member@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'member@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_profile_can_be_updated(): void
    {
        $user = User::where('is_admin', false)->firstOrFail();
        $this->actingAs($user);

        $this->from(route('profile.edit'))->put(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated-profile@example.com',
            'phone' => '+977 9812345678',
            'bio' => 'Updated bio.',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated-profile@example.com',
        ]);
    }

    public function test_admin_can_create_and_delete_records_in_every_module(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $category = BlogCategory::firstOrFail();
        $customer = Customer::firstOrFail();

        $cases = [
            ['admin.products', Product::class, 'name', 'CRUD Test Product', [
                'name' => 'CRUD Test Product', 'price' => '99.50', 'status' => '1',
            ]],
            ['admin.projects', Project::class, 'name', 'CRUD Test Project', [
                'name' => 'CRUD Test Project', 'category' => 'Web Application',
                'customer_id' => $customer->id, 'status' => '1',
            ]],
            ['admin.customers', Customer::class, 'company_name', 'CRUD Test Customer', [
                'company_name' => 'CRUD Test Customer', 'website' => 'https://crud.example.com', 'status' => '1',
            ]],
            ['admin.team', TeamMember::class, 'name', 'CRUD Test Member', [
                'name' => 'CRUD Test Member', 'position' => 'Engineer', 'status' => '1',
            ]],
            ['admin.blog-posts', BlogPost::class, 'title', 'CRUD Test Post', [
                'title' => 'CRUD Test Post', 'blog_category_id' => $category->id, 'status' => '1',
            ]],
            ['admin.blog-categories', BlogCategory::class, 'name', 'CRUD Test Category', [
                'name' => 'CRUD Test Category', 'status' => '1',
            ]],
            ['admin.users', User::class, 'name', 'CRUD Test User', [
                'name' => 'CRUD Test User', 'email' => 'crud-user@example.com',
                'password' => 'password123', 'password_confirmation' => 'password123', 'is_admin' => '0',
            ]],
        ];

        foreach ($cases as [$prefix, $model, $field, $value, $payload]) {
            $this->post(route($prefix.'.store'), $payload)
                ->assertRedirect(route($prefix.'.index'))
                ->assertSessionHasNoErrors();

            $record = $model::where($field, $value)->first();
            $this->assertNotNull($record, "Failed to create a record for {$prefix}.");

            $this->delete(route($prefix.'.destroy', $record))
                ->assertRedirect(route($prefix.'.index'));

            $this->assertDatabaseMissing($model::make()->getTable(), ['id' => $record->id]);
        }
    }

    public function test_admin_can_manage_messages_newsletter_and_statuses(): void
    {
        $this->actingAs($this->admin());

        $message = ContactMessage::firstOrFail();
        $this->patch(route('admin.messages.status', $message), ['status' => 'archived'])
            ->assertRedirect();
        $this->assertSame('archived', $message->fresh()->status);

        $subscriber = NewsletterSubscriber::firstOrFail();
        $originalStatus = (bool) $subscriber->status;

        $this->patch(route('admin.newsletter.toggle', $subscriber))->assertRedirect();
        $this->assertSame(! $originalStatus, (bool) $subscriber->fresh()->status);

        $this->delete(route('admin.newsletter.destroy', $subscriber))
            ->assertRedirect(route('admin.newsletter.index'));
        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $subscriber->id]);

        $this->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
