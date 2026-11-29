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
                'phone' => '(206) 555-0525',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@secondstitch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0525',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@secondstitch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0525',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Secondstitch Consignment',
            'company_phone' => '(206) 555-0525',
            'company_email' => 'hello@secondstitch.example',
            'whatsapp' => '12065550525',
            'service_area' => 'Seattle, University District, Capitol Hill & Eastside drop-offs',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Consignment Intake Slot', 'sku' => 'SS-IN', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Curated Pull Hour', 'sku' => 'SS-PULL', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 40, 'stock_qty' => 999],
            ['name' => 'Seasonal Reset Labor', 'sku' => 'SS-RST', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Floor Apparel Tag', 'sku' => 'SS-TAG', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 400],
            ['name' => 'Premium Consign Tag', 'sku' => 'SS-PREM', 'category' => 'retail', 'unit_cost' => 12, 'unit_price' => 48, 'stock_qty' => 120],
            ['name' => 'Reseller Bulk Pull', 'sku' => 'SS-RES', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Hangtag Pack', 'sku' => 'SUP-TAG', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 500],
            ['name' => 'Steamer Station Kit', 'sku' => 'EQ-STM', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 4],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98105', 'address' => '4500 University Way NE'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@capitolstylists.example', 'phone' => '(206) 555-3310', 'company' => 'Capitol Stylists', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98122', 'address' => '600 E Pike St'],
            ['name' => 'Cam Reyes', 'email' => 'ops@eastsideresale.example', 'phone' => '(425) 555-3399', 'company' => 'Eastside Resale Co', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 106th Ave NE'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98102', 'address' => '200 E Thomas St'],
            ['name' => 'Priya Shah', 'email' => 'priya@uwcampus.example', 'phone' => '(206) 555-3177', 'company' => 'UW Campus Closet', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98195', 'address' => '1410 NE Campus Pkwy'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake — Morales wardrobe', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 28, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Floor pull — Capitol Stylists', 'service_type' => 'curate', 'status' => 'in_progress', 'sq_ft' => 15, 'quoted_amount' => 600],
            ['customer' => 2, 'title' => 'Reseller pull — Eastside Resale', 'service_type' => 'reseller', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 300],
            ['customer' => 3, 'title' => 'Seasonal reset — Kim donate assist', 'service_type' => 'seasonal', 'status' => 'completed', 'sq_ft' => 80, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Payout statement — UW Campus Closet', 'service_type' => 'payout', 'status' => 'invoiced', 'sq_ft' => 22, 'quoted_amount' => 410, 'final_amount' => 410],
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
                    'notes' => 'Seeded demo job for Secondstitch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Intake — Morales'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Curated pull — Capitol Stylists'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Appointments Protect the Floor',
                'excerpt' => 'Unlimited drop-offs create chaos racks.',
                'cover' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Secondstitch schedules intakes so curation stays intentional.",
            ],
            [
                'title' => 'Payout Clarity Builds Return Consignors',
                'excerpt' => 'Mystery splits kill trust.',
                'cover' => 'https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Statements show sold tags and rates on the account.",
            ],
            [
                'title' => 'Seasonal Resets Keep Thrift Feeling Fresh',
                'excerpt' => 'Dead winter coats in July help no one.',
                'cover' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track turn so resets match Seattle weather and campus calendars.",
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
            ['category' => 'issues', 'title' => 'Items not accepted at intake', 'body' => "Review current brand/condition guidelines before booking. Unaccepted items can be redirected to donor drop-off when appropriate."],
            ['category' => 'issues', 'title' => 'Payout lower than expected', 'body' => "Check sold tags vs still-on-floor items on your statement. Ask desk about split rate for your category."],
            ['category' => 'guides', 'title' => 'Prep for consignment intake', 'body' => "1. Clean garments.
2. Check for stains/tears.
3. Sort by season.
4. Bring ID for account setup."],
            ['category' => 'guides', 'title' => 'From intake to payout', 'body' => "Appointment.
Accept/decline.
Tag.
Floor time.
Sale.
Statement.
Payout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add consignors/shoppers.
2. Create intake jobs.
3. Schedule appointments.
4. Track tagged inventory.
5. Invoice pulls and record payouts/payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: intakes, inventory, invoices, scheduling.
Staff: intake notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Floor SKU count does not match tags', 'body' => "Run a rack count. Reconcile sold vs active tags. Adjust stock_qty."],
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
