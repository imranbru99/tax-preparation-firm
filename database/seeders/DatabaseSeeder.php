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
                'phone' => '(602) 555-0413',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fileroottax.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0413',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'intake@fileroottax.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0413',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fileroot Tax',
            'company_phone' => '(602) 555-0413',
            'company_email' => 'hello@fileroottax.example',
            'whatsapp' => '16025550413',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Individual Return — Standard', 'sku' => 'TAX-IND', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Individual Return — Itemized+', 'sku' => 'TAX-IND+', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 495, 'stock_qty' => 999],
            ['name' => 'LLC / Partnership Return', 'sku' => 'TAX-LLC', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 950, 'stock_qty' => 999],
            ['name' => 'S-Corp Return', 'sku' => 'TAX-SC', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 1250, 'stock_qty' => 999],
            ['name' => 'Quarterly Estimate Review', 'sku' => 'TAX-EST', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Amended Return', 'sku' => 'TAX-AMD', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'IRS Notice Response', 'sku' => 'TAX-NTC', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Document Scanner Pack', 'sku' => 'SUP-DOC', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@example.com', 'phone' => '(602) 555-3301', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2400 E Camelback'],
            ['name' => 'Sofia Reyes', 'email' => 'sofia@desertcraft.studio', 'phone' => '(480) 555-3310', 'company' => 'Desert Craft Studio', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Indian School'],
            ['name' => 'Omar Patel', 'email' => 'ops@tempebites.org', 'phone' => '(480) 555-3399', 'company' => 'Tempe Bites Catering', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 S Mill Ave'],
            ['name' => 'Lena Brooks', 'email' => 'lena.brooks@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '100 W Main St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@eastvalleyhvac.example', 'phone' => '(480) 555-3177', 'company' => 'East Valley HVAC', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85210', 'address' => '400 S Country Club'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '1040 — Hale household', 'service_type' => 'individual', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 295],
            ['customer' => 1, 'title' => 'S-corp — Desert Craft Studio', 'service_type' => 'business', 'status' => 'in_progress', 'sq_ft' => 14, 'quoted_amount' => 1250],
            ['customer' => 2, 'title' => 'Estimates Q2 — Tempe Bites', 'service_type' => 'estimate', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 175],
            ['customer' => 3, 'title' => '1040-X — Brooks prior W-2', 'service_type' => 'amend', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 450, 'final_amount' => 450],
            ['customer' => 4, 'title' => 'Notice CP2000 — East Valley HVAC', 'service_type' => 'notice', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 275, 'final_amount' => 275],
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
                    'notes' => 'Seeded demo job for Fileroot ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Intake — Hale 1040'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'S-corp review — Desert Craft'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Bring the Checklist, Not a Shoebox',
                'excerpt' => 'Missing docs delay e-file more than math.',
                'cover' => 'https://images.unsplash.com/photo-1586486855514-8c633cc6fd38?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fileroot intakes show green/red document status so Phoenix clients know what still blocks filing.",
            ],
            [
                'title' => 'Estimates When Freelance Income Spikes',
                'excerpt' => 'Safe harbor is not always enough.',
                'cover' => 'https://images.unsplash.com/photo-1554224311-beee4ece2c0e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We refresh projections mid-year so vouchers match what you actually earn.",
            ],
            [
                'title' => 'IRS Notices Need Deadlines on the Board',
                'excerpt' => 'Letters without owners get lost.',
                'cover' => 'https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Notice jobs store due dates and drafts so responses leave on time.",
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
            ['category' => 'issues', 'title' => 'Missing 1099 delaying e-file', 'body' => "1. Mark doc incomplete.
2. Request issuer copy.
3. Use substitute if allowed.
4. Re-queue e-file."],
            ['category' => 'issues', 'title' => 'Estimate payment bounced', 'body' => "Confirm voucher amount, reissue payment instructions, and log the new confirmation."],
            ['category' => 'guides', 'title' => 'First tax intake with Fileroot', 'body' => "1. Upload ID and prior return.
2. Complete the checklist.
3. Book intake.
4. Review draft before e-file."],
            ['category' => 'guides', 'title' => 'From intake to acknowledgment', 'body' => "Checklist.
Prep.
Review.
E-file.
Ack.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create return jobs.
3. Schedule intakes.
4. Track document packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: returns, inventory, invoices, scheduling.
Staff: intake-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Return stuck waiting on docs', 'body' => "Filter incomplete checklist items. Message the client. Do not e-file until required docs clear."],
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
