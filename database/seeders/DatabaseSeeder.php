<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->seedUsers();
        $customers = $this->seedCustomers();
        $this->seedServices();
        $this->seedProducts();
        $this->seedProjects($customers);
        $this->seedTeam();
        $categories = $this->seedBlogCategories();
        $this->seedBlogPosts($categories);
        $this->seedMessages();
        $this->seedFeedback();
        $this->seedNewsletter();
    }

    private function seedUsers(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@globalspaceinfotech.com'],
            [
                'name' => 'GlobalSpace Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'phone' => '+977 9800000000',
                'bio' => 'Administrator of the GlobalSpaceInfotech demo website.',
                'email_verified_at' => now(),
            ]
        );

        $names = ['Aarav Sharma', 'Priya Thapa', 'Rohan Karki', 'Sneha Gurung', 'Bikash Adhikari'];

        foreach ($names as $index => $name) {
            User::updateOrCreate(
                ['email' => 'user'.($index + 1).'@example.com'],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'is_admin' => false,
                    'phone' => '+977 98100000'.($index + 1),
                    'bio' => 'GlobalSpaceInfotech community member and technology enthusiast.',
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function seedCustomers(): array
    {
        $data = [
            ['Himalayan Finance', 'https://www.himalayanfinance.com', 'A regional finance company modernising its customer onboarding experience.', 'Anisha Rai'],
            ['Everest Hospitality', 'https://www.everesthospitality.com', 'A hospitality group operating hotels and resorts across Nepal.', 'Kiran Shrestha'],
            ['Kathmandu Retail', 'https://www.kathmanduretail.com', 'A growing retail chain focused on omnichannel commerce.', 'Maya Joshi'],
            ['Nepal Logistics', 'https://www.nepallogistics.com', 'A logistics provider digitising fleet and warehouse operations.', 'Suman Basnet'],
            ['GreenLeaf Health', 'https://www.greenleafhealth.com', 'A healthcare network improving patient access through technology.', 'Dr. Rita Koirala'],
        ];

        $customers = [];

        foreach ($data as $index => [$company, $website, $description, $contact]) {
            $customers[] = Customer::updateOrCreate(
                ['company_name' => $company],
                [
                    'logo' => 'https://picsum.photos/seed/client-'.($index + 1).'/320/160',
                    'website' => $website,
                    'description' => $description,
                    'contact_person' => $contact,
                    'status' => true,
                ]
            );
        }

        return $customers;
    }

    private function seedServices(): void
    {
        $services = [
            ['Web Development', 'bi-code-slash', 'Fast, secure and responsive websites built with modern frameworks.', ['Custom Laravel applications', 'Responsive front-end development', 'API integrations', 'Performance optimisation']],
            ['Mobile App Development', 'bi-phone', 'Native and cross-platform mobile apps for iOS and Android.', ['Flutter and React Native', 'App Store deployment', 'Push notifications', 'Offline-first architecture']],
            ['Software Development', 'bi-diagram-3', 'Custom software that streamlines operations and unlocks growth.', ['Business process automation', 'Internal tools', 'Legacy system modernisation', 'Quality assurance']],
            ['UI/UX Design', 'bi-palette', 'Research-driven interfaces that are beautiful and easy to use.', ['User research', 'Wireframes and prototypes', 'Design systems', 'Usability testing']],
            ['Database Management', 'bi-database-check', 'Reliable database design, tuning and ongoing administration.', ['Schema design', 'Performance tuning', 'Backups and recovery', 'Data migration']],
            ['Cloud Computing', 'bi-cloud', 'Scalable cloud infrastructure with security and cost control.', ['AWS and Azure', 'CI/CD pipelines', 'Containerisation', 'Monitoring and alerts']],
            ['IT Consulting', 'bi-lightbulb', 'Practical technology advice aligned with your business goals.', ['Digital strategy', 'Architecture reviews', 'Technology roadmaps', 'Vendor selection']],
            ['Digital Marketing', 'bi-megaphone', 'Measureable campaigns that grow visibility and leads.', ['SEO and content', 'Social media', 'Paid advertising', 'Analytics and reporting']],
        ];

        foreach ($services as $index => [$title, $icon, $short, $features]) {
            Service::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'icon' => $icon,
                    'image' => 'https://picsum.photos/seed/service-'.($index + 1).'/900/650',
                    'short_description' => $short,
                    'full_description' => $short.' Our team combines discovery, design, engineering and quality assurance to deliver dependable solutions. We work in short, transparent cycles so you always know what is being built and why. '.fake()->paragraph(4),
                    'features' => implode("\n", $features),
                    'status' => true,
                ]
            );
        }
    }

    private function seedProducts(): void
    {
        $products = [
            ['GlobalSpace CRM', 249, 'A clean customer relationship platform for growing teams.', ['Contact and deal pipeline', 'Task reminders', 'Role-based access', 'CSV import and export']],
            ['GlobalSpace Invoice', 149, 'Simple invoicing, estimates and payment tracking.', ['Recurring invoices', 'PDF templates', 'Payment reminders', 'Financial dashboard']],
            ['GlobalSpace CMS', 199, 'A flexible content platform for marketing websites and blogs.', ['Block editor', 'SEO fields', 'Media library', 'Scheduled publishing']],
            ['GlobalSpace Helpdesk', 299, 'Support ticketing with SLAs and a shared inbox.', ['Email to ticket', 'SLA tracking', 'Canned replies', 'Customer portal']],
            ['GlobalSpace Analytics', 399, 'Privacy-friendly analytics for product and marketing teams.', ['Event tracking', 'Funnels', 'Custom reports', 'Team dashboards']],
            ['GlobalSpace HR', 499, 'Leave, attendance and employee records in one place.', ['Leave requests', 'Attendance logs', 'Payroll export', 'Employee directory']],
        ];

        foreach ($products as $index => [$name, $price, $short, $features]) {
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'image' => 'https://picsum.photos/seed/product-'.($index + 1).'/900/650',
                    'short_description' => $short,
                    'full_description' => $short.' Built by GlobalSpaceInfotech with security, accessibility and clean workflows in mind. '.fake()->paragraph(3),
                    'features' => implode("\n", $features),
                    'price' => $price,
                    'status' => true,
                ]
            );
        }
    }

    private function seedProjects(array $customers): void
    {
        $projects = [
            ['Digital Banking Portal', 'Web Application', 'Laravel, Vue.js, MySQL', 0],
            ['Resort Booking Platform', 'E-Commerce', 'Laravel, Stripe, Bootstrap', 1],
            ['Retail Inventory Suite', 'Enterprise Software', 'Laravel, Livewire, SQLite', 2],
            ['Fleet Tracking Dashboard', 'Web Application', 'React, Node.js, PostgreSQL', 3],
            ['Patient Appointment App', 'Mobile App', 'Flutter, Firebase, REST API', 4],
            ['Brand Experience Redesign', 'UI/UX Design', 'Figma, Design System', 1],
            ['Cloud Migration Programme', 'Cloud Platform', 'AWS, Docker, Terraform', 0],
            ['Customer Loyalty Platform', 'E-Commerce', 'Laravel, Redis, Stripe', 2],
        ];

        foreach ($projects as $index => [$name, $category, $tech, $customerIndex]) {
            Project::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => fake()->paragraph(3).' The engagement covered discovery, design, delivery and post-launch support with a measurable focus on performance and usability.',
                    'image' => 'https://picsum.photos/seed/project-'.($index + 1).'/1000/700',
                    'category' => $category,
                    'technologies' => $tech,
                    'customer_id' => $customers[$customerIndex]->id,
                    'project_url' => $index % 3 === 0 ? null : 'https://example.com/case-study/'.Str::slug($name),
                    'completion_date' => now()->subMonths($index + 1),
                    'status' => true,
                ]
            );
        }
    }

    private function seedTeam(): void
    {
        $team = [
            ['Rabin Shrestha', 'Chief Executive Officer', 'Technology leader with 14 years of experience building products and teams.', 'Strategy, Leadership, Product'],
            ['Sujata Karki', 'Lead Laravel Developer', 'Full-stack engineer focused on clean architecture and reliable delivery.', 'Laravel, PHP, MySQL, Testing'],
            ['Niraj Bhandari', 'UI/UX Designer', 'Designer who turns complex workflows into simple, accessible experiences.', 'Figma, Design Systems, User Research'],
            ['Pooja Maharjan', 'Project Manager', 'Keeps projects moving with clear plans, honest communication and calm delivery.', 'Agile, Communication, Planning'],
            ['Anil Tamang', 'DevOps Engineer', 'Automates infrastructure and builds secure, observable deployment pipelines.', 'AWS, Docker, CI/CD, Linux'],
            ['Sushmita Rai', 'Digital Marketing Lead', 'Connects products with the right audience through content and measurable campaigns.', 'SEO, Content, Analytics, Ads'],
        ];

        foreach ($team as $index => [$name, $position, $bio, $skills]) {
            TeamMember::updateOrCreate(
                ['email' => 'team'.($index + 1).'@globalspaceinfotech.com'],
                [
                    'name' => $name,
                    'position' => $position,
                    'photo' => 'https://i.pravatar.cc/500?img='.($index + 12),
                    'biography' => $bio,
                    'skills' => $skills,
                    'facebook' => 'https://facebook.com/globalspaceinfotech',
                    'twitter' => 'https://twitter.com/globalspaceinfotech',
                    'linkedin' => 'https://linkedin.com/company/globalspaceinfotech',
                    'github' => 'https://github.com/globalspaceinfotech',
                    'status' => true,
                ]
            );
        }
    }

    private function seedBlogCategories(): array
    {
        $categories = [
            ['Web Development', 'Practical articles about building modern web applications.'],
            ['Mobile Apps', 'Ideas and lessons from shipping mobile products.'],
            ['Cloud & DevOps', 'Reliable infrastructure, automation and security.'],
            ['UI/UX Design', 'Design decisions that improve real user outcomes.'],
            ['Business Technology', 'How technology creates measurable business value.'],
        ];

        $models = [];

        foreach ($categories as [$name, $description]) {
            $models[] = BlogCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'status' => true]
            );
        }

        return $models;
    }

    private function seedBlogPosts(array $categories): void
    {
        $posts = [
            ['How Laravel Helps Teams Ship Reliable Software Faster', 0],
            ['A Practical Checklist for Launching a New Website', 0],
            ['What to Consider Before Building a Mobile App', 1],
            ['Designing Forms That People Actually Enjoy Using', 3],
            ['A Simple Guide to Moving Your App to the Cloud', 2],
            ['Why Accessibility Belongs in Your First Design Review', 3],
            ['Using Data to Prioritise Product Improvements', 4],
            ['Five Signs Your Internal Tools Need a Rebuild', 4],
            ['Securing Laravel Applications: A Developer Checklist', 0],
            ['From Idea to Launch: A Realistic Project Timeline', 4],
        ];

        foreach ($posts as $index => [$title, $categoryIndex]) {
            BlogPost::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'blog_category_id' => $categories[$categoryIndex]->id,
                    'title' => $title,
                    'featured_image' => 'https://picsum.photos/seed/post-'.($index + 1).'/1000/650',
                    'excerpt' => fake()->sentence(24),
                    'content' => implode("\n\n", [
                        fake()->paragraph(4),
                        fake()->paragraph(5),
                        fake()->paragraph(4),
                        fake()->paragraph(3),
                    ]),
                    'author' => ['Rabin Shrestha', 'Sujata Karki', 'Niraj Bhandari', 'Pooja Maharjan'][$index % 4],
                    'status' => true,
                    'published_at' => now()->subDays(($index + 1) * 4),
                ]
            );
        }
    }

    private function seedMessages(): void
    {
        ContactMessage::factory()->count(6)->create();
    }

    private function seedFeedback(): void
    {
        Feedback::factory()->count(10)->create();
    }

    private function seedNewsletter(): void
    {
        NewsletterSubscriber::factory()->count(10)->create();
    }
}
