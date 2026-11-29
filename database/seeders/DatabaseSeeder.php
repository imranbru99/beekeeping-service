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
                'phone' => '(828) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@combwright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@combwright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Combwright Apiary Care',
            'company_phone' => '(828) 555-0191',
            'company_email' => 'hello@combwright.example',
            'whatsapp' => '18285550191',
            'service_area' => 'Asheville, Hendersonville, Weaverville, Black Mountain & WNC',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hive Install Visit', 'sku' => 'BK-INST', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Seasonal Management Visit', 'sku' => 'BK-MGMT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Swarm Capture Call', 'sku' => 'BK-SWRM', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Nuc Colony', 'sku' => 'BK-NUC', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 220, 'stock_qty' => 18],
            ['name' => 'Langstroth Box Set', 'sku' => 'EQ-BOX', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 40],
            ['name' => 'Mite Treatment Kit', 'sku' => 'SUP-MITE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 36, 'stock_qty' => 70],
            ['name' => 'Smoker & Fuel Pack', 'sku' => 'EQ-SMK', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 25],
            ['name' => 'Pollination Drop Day', 'sku' => 'BK-POLL', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 210, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(828) 555-3301', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '12 Battery Park Ave'],
            ['name' => 'Liam Hart', 'email' => 'liam@blueridgeorchards.com', 'phone' => '(828) 555-3310', 'company' => 'Blue Ridge Orchards', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28739', 'address' => '400 Kanuga Rd'],
            ['name' => 'Nora Ellis', 'email' => 'ops@weavervillefarms.com', 'phone' => '(828) 555-3399', 'company' => 'Weaverville Farms', 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '90 Main St'],
            ['name' => 'Owen Park', 'email' => 'owen.park@example.com', 'phone' => '(828) 555-3188', 'company' => null, 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 Sutton Ave'],
            ['name' => 'Chloe Ng', 'email' => 'chloe@oakandpine.org', 'phone' => '(828) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '1800 Hendersonville Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Two-hive backyard install', 'service_type' => 'install', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 560],
            ['customer' => 1, 'title' => 'Seasonal management — orchard', 'service_type' => 'manage', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 1740],
            ['customer' => 2, 'title' => 'Swarm capture — downtown', 'service_type' => 'swarm', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 195],
            ['customer' => 3, 'title' => 'Pollination drop — berries', 'service_type' => 'pollinate', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 1680, 'final_amount' => 1650],
            ['customer' => 4, 'title' => 'Queen replacement — aggressive hive', 'service_type' => 'queen', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 145, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Combwright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Install consult — Brooks yard'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Mite check — Blue Ridge Orchards'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'manage',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When to Install New Hives in Western North Carolina',
                'excerpt' => 'Nectar timing and weather windows beat calendar myths.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "Combwright schedules installs when forage and temperature support orientation flights — not just when nucs are cheapest.",
            ],
            [
                'title' => 'Mite Plans That Homeowners Can Follow',
                'excerpt' => 'Treatment logs belong on the hive record, not a sticky note.',
                'cover' => 'https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document mite checks and products used so seasonal management stays auditable for the yard.",
            ],
            [
                'title' => 'Swarm Season: What Property Owners Should Do First',
                'excerpt' => 'Safety, photos, and access notes speed capture.',
                'cover' => 'https://images.unsplash.com/photo-1563974318767-a4de8559bc47?auto=format&fit=crop&w=1200&q=80',
                'body' => "Call Combwright with height, surface, and gate details so techs arrive ready — not guessing from the curb.",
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
            ['category' => 'issues', 'title' => 'Hive quiet after cold snap', 'body' => "1. Schedule an inspection.
2. Check stores and cluster.
3. Avoid unnecessary opening in freezes.
4. Plan emergency feed if indicated."],
            ['category' => 'issues', 'title' => 'Neighbors concerned about bees', 'body' => "Share setback notes, water source placement, and flight-path tips. Offer a mentoring visit if the homeowner is new."],
            ['category' => 'guides', 'title' => 'Backyard site checklist for two hives', 'body' => "1. Morning sun preferred.
2. Level stands.
3. Water source nearby.
4. Neighbor notification recommended."],
            ['category' => 'guides', 'title' => 'From install to first harvest window', 'body' => "Site check.
Install.
Mite plan.
Seasonal visits.
Harvest readiness."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a yard/hive job.
3. Schedule visits.
4. Track nucs and kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: yards, inventory, invoices, scheduling.
Staff: field-facing hive records."],
            ['category' => 'troubleshoot', 'title' => 'Nuc stock zero but invoices open', 'body' => "Confirm deliveries received. Adjust stock_qty after intake. Link nuc SKUs to install jobs."],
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
