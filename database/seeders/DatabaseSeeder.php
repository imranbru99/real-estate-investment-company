<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(404) 555-0715',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brickyield.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0715',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@brickyield.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0715',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brickyield Capital',
            'company_phone' => '(404) 555-0715',
            'company_email' => 'hello@brickyield.example',
            'whatsapp' => '14045550715',
            'service_area' => 'Atlanta, Midtown, Buckhead, Decatur & metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Deal Intake Screen', 'sku' => 'BY-INT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Underwriting Package', 'sku' => 'BY-UW', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1500, 'stock_qty' => 999],
            ['name' => 'Acquisition Diligence Desk', 'sku' => 'BY-ACQ', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 2200, 'stock_qty' => 999],
            ['name' => 'Capex Project Management', 'sku' => 'BY-CAP', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Hold Review Quarter', 'sku' => 'BY-HOLD', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Disposition Prep Packet', 'sku' => 'BY-DISP', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Market Rent Comp Kit', 'sku' => 'BY-COMP', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Site Diligence Binder', 'sku' => 'BY-BIND', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 25],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Victor Lang', 'email' => 'victor@midtownlp.example', 'phone' => '(404) 555-6601', 'company' => 'Midtown LP Partners', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '900 Peachtree St NE'],
            ['name' => 'Naomi Grant', 'email' => 'naomi@buckheadholdco.example', 'phone' => '(404) 555-6610', 'company' => 'Buckhead HoldCo', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30305', 'address' => '3340 Peachtree Rd NE'],
            ['name' => 'Sam Okonkwo', 'email' => 'ops@decatursmf.example', 'phone' => '(404) 555-6699', 'company' => 'Decatur SMF Group', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '100 Clairemont Ave'],
            ['name' => 'Emily Torres', 'email' => 'emily.torres@example.com', 'phone' => '(404) 555-6188', 'company' => null, 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30303', 'address' => '191 Peachtree St NE'],
            ['name' => 'Ryan Blake', 'email' => 'ryan@atlantainfill.example', 'phone' => '(404) 555-6177', 'company' => 'Atlanta Infill LLC', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30318', 'address' => '1200 Marietta Blvd NW'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Underwrite — Midtown 8-door', 'service_type' => 'underwrite', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 1500],
            ['customer' => 1, 'title' => 'Capex kitchen turn — Buckhead HoldCo', 'service_type' => 'capex', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Deal intake — Decatur SMF', 'service_type' => 'sourcing', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 250],
            ['customer' => 3, 'title' => 'Hold review — Torres duplex', 'service_type' => 'hold', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Disposition prep — Atlanta Infill', 'service_type' => 'dispose', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 1200, 'final_amount' => 1200],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Brickyield ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'IC underwrite review — Midtown LP'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Capex walk — Buckhead HoldCo'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Underwriting Memos Beat Slack Threads',
                'excerpt' => 'Assumptions need a home.',
                'cover' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brickyield versions memos on the deal so IC debates the same numbers.",
            ],
            [
                'title' => 'Capex Tickets Stop Open-Ended Spend',
                'excerpt' => 'Renovations are projects.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Budgets, vendors, and closeouts live on the ticket.",
            ],
            [
                'title' => 'Hold Reviews Make Exits Intentional',
                'excerpt' => 'Drift is expensive.',
                'cover' => 'https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=1200&q=80',
                'body' => "Quarterly calendars force a hold/exit note.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Capex over budget mid-reno', 'body' => "1. Open the capex ticket.
2. Compare change orders.
3. Freeze non-critical spend.
4. Update IC notes."],
            ['category' => 'issues', 'title' => 'Deal intake stalled without go/no-go', 'body' => "Assign an analyst, set a 48h screen deadline, and log the decision."],
            ['category' => 'guides', 'title' => 'Submitting a deal for intake', 'body' => "1. Share ask and unit mix.
2. Attach rent roll if available.
3. Note deferred maintenance.
4. Await screen decision."],
            ['category' => 'guides', 'title' => 'From underwrite to close', 'body' => "Memo.
IC.
Diligence.
Loan.
Title.
Fund.
Asset onboard."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add partners/contacts.
2. Create a deal/asset job.
3. Schedule reviews.
4. Track diligence binders.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: deals, inventory, invoices, scheduling.
Staff: review notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Pipeline AUM looks stale', 'body' => "Close dead intake tickets. Update deal values. Confirm completed acquisitions."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
