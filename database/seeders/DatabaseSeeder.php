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
                'phone' => '(214) 555-0230',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@joyrig.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0230',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@joyrig.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0230',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Joyrig Game Trucks',
            'company_phone' => '(214) 555-0230',
            'company_email' => 'hello@joyrig.example',
            'whatsapp' => '12145550230',
            'service_area' => 'Dallas, Fort Worth, Plano, Arlington & DFW Metroplex',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Trailer Alpha Console Kit', 'sku' => 'GT-KIT-A', 'category' => 'inventory', 'unit_cost' => 420, 'unit_price' => 0, 'stock_qty' => 6],
            ['name' => 'Trailer Bravo Console Kit', 'sku' => 'GT-KIT-B', 'category' => 'inventory', 'unit_cost' => 420, 'unit_price' => 0, 'stock_qty' => 6],
            ['name' => 'Controller Pack (8)', 'sku' => 'GT-CTRL-8', 'category' => 'inventory', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 14],
            ['name' => 'Generator Backup Unit', 'sku' => 'GT-GEN', 'category' => 'inventory', 'unit_cost' => 350, 'unit_price' => 0, 'stock_qty' => 4],
            ['name' => 'Birthday Truck 3hr', 'sku' => 'SVC-BDAY-3', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 449, 'stock_qty' => 999],
            ['name' => 'Corporate Block 2hr', 'sku' => 'SVC-CORP-2', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Twin Trailer Event', 'sku' => 'SVC-TWIN', 'category' => 'service', 'unit_cost' => 340, 'unit_price' => 899, 'stock_qty' => 999],
            ['name' => 'Extra Console Add-On', 'sku' => 'SVC-ADD-CON', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Benton', 'email' => 'ava@planobirthdays.example', 'phone' => '(214) 555-7701', 'company' => 'Plano Birthday Co', 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '6000 Windrose Ave'],
            ['name' => 'Marcus Reed', 'email' => 'marcus@fwcorporate.example', 'phone' => '(817) 555-7710', 'company' => 'Fort Worth Corp Events', 'city' => 'Fort Worth', 'state' => 'TX', 'zip' => '76102', 'address' => '201 Main St'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@arlingtonpta.example', 'phone' => '(817) 555-7722', 'company' => 'Arlington ISD PTA', 'city' => 'Arlington', 'state' => 'TX', 'zip' => '76010', 'address' => '1200 W Arkansas Ln'],
            ['name' => 'Noah Kim', 'email' => 'noah@dallasblock.example', 'phone' => '(214) 555-7733', 'company' => 'Dallas Block Parties', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75204', 'address' => '2800 Flora St'],
            ['name' => 'Elena Cruz', 'email' => 'elena@friscohosts.example', 'phone' => '(469) 555-7744', 'company' => 'Frisco Host Collective', 'city' => 'Frisco', 'state' => 'TX', 'zip' => '75034', 'address' => '8800 Gaylord Pkwy'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Birthday truck — Plano', 'service_type' => 'birthday', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 449],
            ['customer' => 1, 'title' => 'Corporate team — Fort Worth', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'School carnival — Arlington', 'service_type' => 'school', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Twin trailer — Dallas block', 'service_type' => 'twin', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 899, 'final_amount' => 899],
            ['customer' => 4, 'title' => 'Overnight hold — Frisco', 'service_type' => 'overnight', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 360, 'final_amount' => 360],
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
                    'notes' => 'Seeded demo job for Joyrig ERP.',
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
            ['title' => 'Pre-route check — Plano birthday'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Truck on-site — Fort Worth corp'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'event',
                'starts_at' => now()->addDays(2)->setTime(12, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Driveway Fit Photos Save Dispatch Day',
                'excerpt' => 'Parking is product.',
                'cover' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Joyrig asks for driveway photos before locking a route sheet so trailers are not turned away curbside.",
            ],
            [
                'title' => 'Console Kits That Survive Saturday',
                'excerpt' => 'Tagged controllers matter.',
                'cover' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every truck leaves with kit IDs so missing pads show up in inventory, not mid-party.",
            ],
            [
                'title' => 'Twin Trailers Without Double Chaos',
                'excerpt' => 'One job, two trucks.',
                'cover' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1200&q=80',
                'body' => "Parking plans and power notes share a coordinated booking for large guest counts.",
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
            ['category' => 'issues', 'title' => 'Truck cannot fit driveway', 'body' => "1. Review parking photos.
2. Offer street placement if permitted.
3. Reschedule or twin-split if needed.
4. Log CAPA on booking."],
            ['category' => 'issues', 'title' => 'Console offline mid-event', 'body' => "Swap from spare kit, log serial, continue play, update inventory after return."],
            ['category' => 'guides', 'title' => 'Prep checklist before dispatch', 'body' => "1. Confirm parking and power.
2. Pull console kit.
3. Fuel and AC check.
4. Print route sheet."],
            ['category' => 'guides', 'title' => 'From quote to truck on-site', 'body' => "Quote.
Deposit.
Assign truck.
Route sheet.
Event.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add host contacts.
2. Create a truck booking.
3. Schedule prep and on-site windows.
4. Track kits and generators.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, fleet inventory, invoices, scheduling.
Staff: kit notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Console kit shows checked out', 'body' => "Return kits from completed jobs. Scan tags after unload. Check twin events holding two kits."],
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
