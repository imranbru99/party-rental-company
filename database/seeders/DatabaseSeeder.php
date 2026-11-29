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
                'phone' => '(214) 555-0133',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@festkit.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0133',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'warehouse@festkit.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0133',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Festkit Rentals',
            'company_phone' => '(214) 555-0133',
            'company_email' => 'hello@festkit.example',
            'whatsapp' => '12145550133',
            'service_area' => 'Dallas, Plano, Fort Worth & North Texas venues',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '60in Round Table', 'sku' => 'PR-TBL-60', 'category' => 'tables', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 200],
            ['name' => 'Folding Chair', 'sku' => 'PR-CHR-FOLD', 'category' => 'chairs', 'unit_cost' => 1.5, 'unit_price' => 3.5, 'stock_qty' => 800],
            ['name' => '20x30 Frame Tent', 'sku' => 'PR-TENT-2030', 'category' => 'tents', 'unit_cost' => 180, 'unit_price' => 450, 'stock_qty' => 12],
            ['name' => 'Lounge Sofa Pair', 'sku' => 'PR-LOUNGE-2', 'category' => 'lounge', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 24],
            ['name' => 'Linen Cloth Pack (10)', 'sku' => 'PR-LINEN-10', 'category' => 'linens', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 60],
            ['name' => 'Patio Heater', 'sku' => 'PR-HEAT-1', 'category' => 'climate', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 30],
            ['name' => 'Delivery Crew Hour', 'sku' => 'PR-CREW-HR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 100],
            ['name' => 'Cocktail High-Top', 'sku' => 'PR-HIGH-1', 'category' => 'tables', 'unit_cost' => 10, 'unit_price' => 22, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Taylor Brooks', 'email' => 'taylor@deepellumplans.example', 'phone' => '(214) 555-3301', 'company' => 'Deep Ellum Plans', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75226', 'address' => '2900 Commerce St'],
            ['name' => 'Priya Shah', 'email' => 'priya@planoevents.example', 'phone' => '(972) 555-3310', 'company' => 'Plano Events Co', 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '6000 Legacy Dr'],
            ['name' => 'Marcus Cole', 'email' => 'marcus@fortworthgalas.example', 'phone' => '(817) 555-3399', 'company' => 'Fort Worth Galas', 'city' => 'Fort Worth', 'state' => 'TX', 'zip' => '76102', 'address' => '200 Main St'],
            ['name' => 'Elena Diaz', 'email' => 'elena.diaz@example.com', 'phone' => '(214) 555-3388', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75201', 'address' => '1717 Main St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah@northtexascater.example', 'phone' => '(214) 555-3377', 'company' => 'North Texas Cater', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75219', 'address' => '3500 Oak Lawn Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Tent + tables — Deep Ellum Plans', 'service_type' => 'tent', 'status' => 'scheduled', 'sq_ft' => 180, 'quoted_amount' => 3200],
            ['customer' => 1, 'title' => 'Lounge set — Plano Events', 'service_type' => 'lounge', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 1400],
            ['customer' => 2, 'title' => 'Linens — Fort Worth Galas', 'service_type' => 'linen', 'status' => 'quoted', 'sq_ft' => 120, 'quoted_amount' => 880],
            ['customer' => 3, 'title' => 'Tables & chairs — Diaz', 'service_type' => 'tables', 'status' => 'completed', 'sq_ft' => 100, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Delivery setup — North Texas Cater', 'service_type' => 'setup', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 760, 'final_amount' => 760],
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
                    'notes' => 'Seeded demo job for Festkit ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Site measure — Deep Ellum'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery — Plano Events'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Chair Counts That Survive Load-Out',
                'excerpt' => 'Scan before the truck.',
                'cover' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Festkit inventories seats against the order so planners are not short at doors.",
            ],
            [
                'title' => 'Tent Kits With Weight Notes',
                'excerpt' => 'Wind days need ballast.',
                'cover' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tent packages publish stake and weight plans before trucks leave.",
            ],
            [
                'title' => 'Delivery Windows Venues Can Keep',
                'excerpt' => 'Access times on the job.',
                'cover' => 'https://images.unsplash.com/photo-1478144592103-25e218a04889?auto=format&fit=crop&w=1200&q=80',
                'body' => "Crews arrive against published windows so loading docks are not a surprise.",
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
            ['category' => 'issues', 'title' => 'Venue short on loading dock time', 'body' => "1. Confirm published window.
2. Split delivery if needed.
3. Prioritize tent first.
4. Log the change on the rental."],
            ['category' => 'issues', 'title' => 'Linen color mismatch on site', 'body' => "Photograph, swap from truck stock if available, then adjust inventory and invoice notes."],
            ['category' => 'guides', 'title' => 'Prep for a Festkit rental', 'body' => "1. Share guest count.
2. Send venue map.
3. Confirm delivery window.
4. Note power for climate units."],
            ['category' => 'guides', 'title' => 'From quote to strike', 'body' => "Quote.
Deposit.
Pull.
Deliver.
Event.
Strike.
Return.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a rental.
3. Schedule delivery.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: delivery notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Chair inventory shows zero', 'body' => "Return chairs after strike. Adjust after count. Check open rentals holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
