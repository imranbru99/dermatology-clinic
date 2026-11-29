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
                'phone' => '(858) 555-0156',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearhavenderm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(858) 555-0156',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@clearhavenderm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(858) 555-0156',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearhaven Dermatology',
            'company_phone' => '(858) 555-0156',
            'company_email' => 'hello@clearhavenderm.example',
            'whatsapp' => '18585550156',
            'service_area' => 'San Diego, La Jolla, Del Mar, Chula Vista & coastal North County',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full Skin Check', 'sku' => 'DE-CHK', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Acne Program Visit', 'sku' => 'DE-ACN', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Lesion Biopsy', 'sku' => 'DE-BIO', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Cryotherapy Session', 'sku' => 'DE-CRY', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Light Therapy Session', 'sku' => 'DE-LIT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Cryogen Canister', 'sku' => 'SUP-CRY', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Biopsy Kit Pack', 'sku' => 'SUP-BIO', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Cosmetic Consult', 'sku' => 'DE-COS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Marisol Vega', 'email' => 'marisol@example.com', 'phone' => '(858) 555-3301', 'company' => null, 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92121', 'address' => '9800 Genesee Ave'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan@lajollawellness.example', 'phone' => '(858) 555-3310', 'company' => 'La Jolla Wellness Group', 'city' => 'La Jolla', 'state' => 'CA', 'zip' => '92037', 'address' => '7800 Girard'],
            ['name' => 'Priya Das', 'email' => 'ops@delmarfamilies.example', 'phone' => '(858) 555-3399', 'company' => 'Del Mar Families Clinic', 'city' => 'Del Mar', 'state' => 'CA', 'zip' => '92014', 'address' => '1400 Camino Del Mar'],
            ['name' => 'Lucas Ortiz', 'email' => 'lucas.ortiz@example.com', 'phone' => '(619) 555-3188', 'company' => null, 'city' => 'Chula Vista', 'state' => 'CA', 'zip' => '91910', 'address' => '300 Third Ave'],
            ['name' => 'Amelia Chen', 'email' => 'amelia@oakandpine.org', 'phone' => '(858) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92101', 'address' => '600 B St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full skin check — Vega', 'service_type' => 'skin_check', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 175],
            ['customer' => 1, 'title' => 'Acne program — La Jolla Wellness', 'service_type' => 'acne', 'status' => 'in_progress', 'sq_ft' => 30, 'quoted_amount' => 280],
            ['customer' => 2, 'title' => 'Biopsy arm lesion — Del Mar', 'service_type' => 'biopsy', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 320],
            ['customer' => 3, 'title' => 'Cryotherapy — Ortiz', 'service_type' => 'cryo', 'status' => 'completed', 'sq_ft' => 20, 'quoted_amount' => 125, 'final_amount' => 125],
            ['customer' => 4, 'title' => 'Light therapy course — Chen', 'service_type' => 'light', 'status' => 'invoiced', 'sq_ft' => 30, 'quoted_amount' => 480, 'final_amount' => 470],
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
                    'notes' => 'Seeded demo job for Clearhaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2) : 0,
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
            ['title' => 'Skin check — Marisol Vega'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Biopsy — Del Mar Families'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'procedure',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Annual Skin Checks Need Photo Notes',
                'excerpt' => 'Memory is a weak lesion tracker.',
                'cover' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearhaven stores site photos so next year's exam compares the same landmarks.",
            ],
            [
                'title' => 'Acne Plans That Survive Refill Gaps',
                'excerpt' => 'Regimen changes should be visible.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log product swaps so flares are not mysterious at follow-up.",
            ],
            [
                'title' => 'Procedure Days Start With Inventory',
                'excerpt' => 'Cryo and biopsy kits should not be a scramble.',
                'cover' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP-linked supplies keep Wednesday/Friday blocks ready.",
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
            ['category' => 'issues', 'title' => 'Biopsy site still oozing day three', 'body' => "1. Keep the site clean and covered as directed.
2. Avoid soaking.
3. Call if redness spreads or fever appears.
4. Keep the result callback."],
            ['category' => 'issues', 'title' => 'Acne purge after new regimen', 'body' => "Document week-by-week photos; contact us before stopping prescribed therapy abruptly."],
            ['category' => 'guides', 'title' => 'Prep for a full-body skin check', 'body' => "1. Remove nail polish if nail concerns.
2. Note new or changing spots.
3. Bring prior pathology reports.
4. Arrive with clean skin (no heavy makeup)."],
            ['category' => 'guides', 'title' => 'From consult to pathology callback', 'body' => "Exam.
Procedure if needed.
Specimen logged.
Result call.
Follow-up plan.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create visit/procedure jobs.
3. Schedule procedure blocks.
4. Track cryo/biopsy kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: clinic-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Cryogen canister shows in stock but empty', 'body' => "Physical count after each procedure day. Adjust stock. Re-link canisters to cryo sessions."],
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
