# Digital Creative Value - Implementation Action Plan

## Quick Reference: Issues Found

**Total Issues:** 45
- **Critical:** 8 issues - Must fix before any use
- **High:** 12 issues - Fix before production
- **Medium:** 15 issues - Fix in next phase
- **Low:** 10 issues - Quality improvements

---

## 🚨 CRITICAL FIXES (Do These First)

### Fix #1: Enable Authentication Middleware

**File:** `app/Http/Middleware/Authenticate.php`

**Current** (BROKEN):
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);  // ❌ Does nothing!
    }
}
```

**Fixed:**
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected $guards = [];

    public function handle($request, Closure $next, ...$guards)
    {
        if (!$this->authenticate($request, $guards)) {
            return response()->view('errors.unauthorized', [], 401);
        }
        return $next($request);
    }

    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            return route('login');
        }
    }
}
```

---

### Fix #2: Enable CSRF Protection Middleware

**File:** `app/Http/Middleware/VerifyCsrfToken.php`

**Current** (BROKEN):
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyCsrfToken
{
    protected $except = [];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);  // ❌ Does nothing!
    }
}
```

**Fixed:**
```php
<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/*',  // Exempts all API routes (will use token auth instead)
    ];
}
```

---

### Fix #3: Disable APP_DEBUG in .env

**File:** `.env`

**Current**:
```env
APP_DEBUG=true  # ❌ DANGEROUS
```

**Fixed**:
```env
APP_DEBUG=false
APP_ENV=production  # Even if local, set to production for security
```

Note: For local development only:
```env
APP_ENV=local
APP_DEBUG=true  # Only in truly local environment
```

---

### Fix #4: Move Hardcoded Phone to .env

**File:** `.env`

Add:
```env
WHATSAPP_PHONE=62895343346237
```

**File:** `app/Helpers/WhatsAppHelper.php`

**Current**:
```php
<?php

namespace App\Helpers;

class WhatsAppHelper
{
    const PHONE = '62895343346237';  # ❌ Hardcoded
    const BASE_URL = 'https://wa.me/';
```

**Fixed**:
```php
<?php

namespace App\Helpers;

class WhatsAppHelper
{
    const BASE_URL = 'https://wa.me/';

    public static function buildMessage(array $data): string
    {
        $service     = $data['service']     ?? 'Belum dipilih';
        $package     = $data['package']     ?? 'Belum dipilih';
        $budget      = $data['budget']      ?? 'Belum ditentukan';
        $description = $data['description'] ?? '-';
        $name        = $data['name']        ?? 'Kak';

        return "Halo kak 👋\n"
            . "Saya *{$name}* tertarik dengan layanan Digital Creative Value.\n\n"
            . "📋 *Detail Pesanan:*\n"
            . "• Layanan   : {$service}\n"
            . "• Paket     : {$package}\n"
            . "• Budget    : {$budget}\n"
            . "• Deskripsi : {$description}\n\n"
            . "Mohon info lebih lanjut ya kak 🙏";
    }

    public static function buildUrl(array $data): string
    {
        $message = self::buildMessage($data);
        return self::BASE_URL . env('WHATSAPP_PHONE') . '?text=' . rawurlencode($message);
    }

    public static function quickUrl(string $text = ''): string
    {
        $msg = $text ?: "Halo kak 👋 Saya ingin konsultasi tentang layanan Digital Creative Value.";
        return self::BASE_URL . env('WHATSAPP_PHONE') . '?text=' . rawurlencode($msg);
    }
}
```

---

### Fix #5: Add Authorization Policies

**Step 1:** Create policies
```bash
php artisan make:policy LeadPolicy --model=Lead
php artisan make:policy ServicePolicy --model=Service
php artisan make:policy PackagePolicy --model=Package
php artisan make:policy PortfolioPolicy --model=Portfolio
php artisan make:policy TestimonialPolicy --model=Testimonial
```

**File:** `app/Policies/LeadPolicy.php`

```php
<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return true;  // All authenticated users can view list
    }

    public function view(User $user, Lead $lead): bool
    {
        return true;  // All authenticated users can view
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');  // Only admins can create
    }

    public function update(User $user, Lead $lead): bool
    {
        return $user->hasRole('admin');  // Only admins can update
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->hasRole('admin');  // Only admins can delete
    }

    public function restore(User $user, Lead $lead): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Lead $lead): bool
    {
        return $user->hasRole('super-admin');
    }
}
```

**File:** `app/Policies/ServicePolicy.php`

```php
<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Service $service): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'content-manager']);
    }

    public function update(User $user, Service $service): bool
    {
        return $user->hasRole(['admin', 'content-manager']);
    }

    public function delete(User $user, Service $service): bool
    {
        return $user->hasRole('admin');
    }
}
```

**Step 2:** Register policies in `app/Providers/AuthServiceProvider.php`

```php
<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Lead;
use App\Models\Service;
use App\Policies\LeadPolicy;
use App\Policies\ServicePolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Lead::class => LeadPolicy::class,
        Service::class => ServicePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
```

**Step 3:** Update Filament to use policies

**File:** `app/Filament/Resources/LeadResource.php`

Add to class:
```php
public static function canCreate(): bool
{
    return auth()->user()?->hasRole('admin') ?? false;
}

public static function canEdit($record): bool
{
    return auth()->user()?->hasRole('admin') ?? false;
}

public static function canDelete($record): bool
{
    return auth()->user()?->hasRole('admin') ?? false;
}

public static function canDeleteAny(): bool
{
    return auth()->user()?->hasRole('admin') ?? false;
}
```

---

### Fix #6: Add Rate Limiting to Contact Form

**File:** `routes/web.php`

**Current**:
```php
Route::post('/kontak', [LeadController::class, 'store'])->name('contact.store');
```

**Fixed**:
```php
Route::post('/kontak', [LeadController::class, 'store'])
    ->name('contact.store')
    ->middleware('throttle:contact');  # Custom rate limit
```

**File:** `app/Providers/RouteServiceProvider.php` (create if doesn't exist or use AppServiceProvider)

```php
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

public function boot(): void
{
    RateLimiter::for('contact', function (Request $request) {
        return Limit::perMinute(3)
            ->by($request->ip())
            ->response(function (Request $request, array $headers) {
                return response()->json([
                    'message' => 'Terlalu banyak permintaan. Coba lagi dalam beberapa menit.',
                ], 429, $headers);
            });
    });
}
```

---

### Fix #7: Improve Input Validation

**File:** `app/Http/Controllers/LeadController.php`

**Current** (WEAK):
```php
$validated = $request->validate([
    'name'        => 'required|string|max:100',
    'email'       => 'nullable|email|max:150',
    'phone'       => 'nullable|string|max:20',
    'university'  => 'nullable|string|max:150',
    'service_id'  => 'nullable|exists:services,id',
    'package_id'  => 'nullable|exists:packages,id',
    'budget'      => 'nullable|string|max:100',
    'description' => 'nullable|string|max:2000',
]);
```

**Fixed**:
```php
$validated = $request->validate([
    'name'        => [
        'required',
        'string',
        'max:100',
        'regex:/^[a-zA-Z\s\.\-\']+$/i',
    ],
    'email'       => [
        'required',
        'email',
        'max:150',
        'unique:leads,email',  # Prevent duplicate submissions
    ],
    'phone'       => [
        'required',
        'regex:/^(\+?62|0)[0-9]{9,12}$/',  # Indonesian phone format
    ],
    'university'  => 'nullable|string|max:150',
    'service_id'  => [
        'nullable',
        'exists:services,id',
    ],
    'package_id'  => [
        'nullable',
        'exists:packages,id',
        'required_with:service_id',  # If package selected, service must be too
    ],
    'budget'      => 'nullable|regex:/^[0-9.,\s\-IDRrp]+$/i',
    'description' => [
        'nullable',
        'string',
        'max:2000',
        'min:10',  # Minimum meaningful description
    ],
]);
```

---

### Fix #8: Disable Admin Access by Default

**File:** `app/Filament/AdminPanelProvider.php`

**Add authentication redirect:**
```php
public function panel(Panel $panel): Panel
{
    return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->login()  # ✓ Already enabled - good
        ->colors([
            'primary' => Color::Violet,
        ])
        ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
        ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
        ->pages([
            \App\Filament\Pages\Dashboard::class,
        ])
        ->middleware([
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,  # ✓ Now enforced
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Filament\Http\Middleware\Authenticate::class,  # ✓ Filament auth enforced
        ]);
}
```

Verify no users exist initially:
```bash
php artisan tinker
>>> User::count()  # Should be 0
```

---

## 🔧 HIGH PRIORITY FIXES (Week 1)

### Fix #9: Create Form Request Class

**Command:**
```bash
php artisan make:request StoreLeadRequest
```

**File:** `app/Http/Requests/StoreLeadRequest.php`

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  # Public form
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s\.\-\']+$/i'],
            'email'       => ['required', 'email', 'max:150', 'unique:leads,email'],
            'phone'       => ['required', 'regex:/^(\+?62|0)[0-9]{9,12}$/'],
            'university'  => ['nullable', 'string', 'max:150'],
            'service_id'  => ['nullable', 'exists:services,id'],
            'package_id'  => ['nullable', 'exists:packages,id', 'required_with:service_id'],
            'budget'      => ['nullable', 'regex:/^[0-9.,\s\-IDRrp]+$/i'],
            'description' => ['nullable', 'string', 'max:2000', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama harus diisi.',
            'name.regex' => 'Nama hanya boleh berisi huruf, titik, garis, dan apostrof.',
            'email.required' => 'Email harus diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon harus diisi.',
            'phone.regex' => 'Nomor telepon tidak valid. Gunakan format Indonesian (0wxxx atau +62xxx).',
            'package_id.required_with' => 'Jika memilih paket, layanan harus dipilih juga.',
        ];
    }
}
```

**File:** `app/Http/Controllers/LeadController.php`

**Update:**
```php
<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Service;
use App\Helpers\WhatsAppHelper;
use App\Http\Requests\StoreLeadRequest;  # Use form request
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function create(): View
    {
        $services = Service::active()->with('packages')->get();
        return view('contact', compact('services'));
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        # Form validation already done by StoreLeadRequest
        $lead = Lead::create($request->validated() + ['source' => 'contact_form']);

        # Build WhatsApp data
        $service = $lead->service?->name ?? 'Belum dipilih';
        $package = $lead->package?->name ?? 'Belum dipilih';

        $waUrl = WhatsAppHelper::buildUrl([
            'name'        => $lead->name,
            'service'     => $service,
            'package'     => $package,
            'budget'      => $lead->budget,
            'description' => $lead->description,
        ]);

        return redirect()->away($waUrl);
    }
}
```

---

### Fix #10: Add Migration for Users with Roles

**Command:**
```bash
php artisan make:migration add_role_to_users_table
```

**File:** `database/migrations/YYYY_MM_DD_HHMMSS_add_role_to_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'content-manager', 'admin', 'super-admin'])
                ->default('user')
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
```

**File:** `app/Models/User.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',  # Add role
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    # Helper methods for roles
    public function hasRole($roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($this->role, $roles);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super-admin']);
    }
}
```

---

### Fix #11: Add Soft Deletes to Important Models

**File:** `app/Models/Lead.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;  # Add soft deletes

    protected $fillable = [
        'name', 'email', 'phone', 'university',
        'service_id', 'package_id', 'budget',
        'description', 'source', 'status', 'notes',
        'contacted_at',
    ];

    protected $casts = [
        'contacted_at' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeContacted($query)
    {
        return $query->where('status', 'contacted');
    }
}
```

**Create migration:**
```bash
php artisan make:migration add_soft_deletes_to_leads_table
```

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
```

Do the same for Service, Portfolio, Testimonial, and Package models.

---

### Fix #12: Add Email Notification System

**Command:**
```bash
php artisan make:mailable LeadCreatedNotification
php artisan make:event LeadCreated
php artisan make:listener SendLeadCreatedNotification --event=LeadCreated
```

**File:** `app/Mail/LeadCreatedNotification.php`

```php
<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadCreatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Lead Baru - ' . $this->lead->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.lead-created',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
```

**File:** `app/Events/LeadCreated.php`

```php
<?php

namespace App\Events;

use App\Models\Lead;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeadCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public Lead $lead)
    {
    }
}
```

**File:** `app/Listeners/SendLeadCreatedNotification.php`

```php
<?php

namespace App\Listeners;

use App\Events\LeadCreated;
use App\Mail\LeadCreatedNotification;
use Illuminate\Support\Facades\Mail;

class SendLeadCreatedNotification
{
    public function handle(LeadCreated $event): void
    {
        # Send to admin
        Mail::to(config('mail.from.address'))
            ->queue(new LeadCreatedNotification($event->lead));

        # Send confirmation to lead (if email valid)
        if ($event->lead->email) {
            Mail::to($event->lead->email)
                ->queue(new LeadConfirmation($event->lead));
        }
    }
}
```

**Update Lead model to dispatch event:**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Events\LeadCreated;

class Lead extends Model
{
    protected $dispatchesEvents = [
        'created' => LeadCreated::class,
    ];
}
```

---

## 📋 MEDIUM PRIORITY (Phase 2)

### Summary of Medium Fixes

| # | Issue | File | Effort |
|---|-------|------|--------|
| 13 | Add database indexes | migrations | 30 min |
| 14 | Fix package price (decimal) | migrations | 15 min |
| 15 | Add slug auto-generation | models | 20 min |
| 16 | Implement caching | controllers | 1 hour |
| 17 | Fix AppServiceProvider | providers | 45 min |
| 18 | Add comprehensive logging | config/logging.php | 30 min |
| 19 | Add SMS/backup contact | models | 1 hour |
| 20 | Configure queue worker | .env, config | 1 hour |
| 21 | Add monitoring/health check | routes | 45 min |
| 22 | Create API versioning | routes/api | 30 min |

---

## ✅ Verification Checklist

After implementing critical fixes, verify:

```bash
# 1. Test authentication
php artisan tinker
>>> auth('sanctum')->check()
>>> User::count()  # Should be at least 1

# 2. Test CSRF
curl -X POST http://localhost:8000/kontak \
  -H "Content-Type: application/json" \
  -d '{"name":"Test"}' 
# Should return 419 or 422 error (CSRF token missing)

# 3. Test rate limiting
for i in {1..5}; do 
  curl -X POST http://localhost:8000/kontak \
    -H "X-CSRF-TOKEN: xxx" \
    -d "name=Test&email=test@example.com&phone=081234567890"
done
# After 3 requests, should get 429 (Too Many Requests)

# 4. Test authorization
php artisan tinker
>>> $user = User::find(1)
>>> auth()->login($user)
>>> auth()->check()  # true
>>> Gate::allows('create', \App\Models\Lead::class)  # true if admin

# 5. Test database
php artisan migrate --fresh --seed

# 6. Test email
php artisan tinker
>>> Mail::fake()
>>> event(new \App\Events\LeadCreated(\App\Models\Lead::first()))
>>> Mail::assertQueued(\App\Mail\LeadCreatedNotification::class)
```

---

## 📚 Testing Commands

```bash
# Run Laravel tests (after setup)
php artisan test

# Check code style
./vendor/bin/pint --test

# Security check
composer audit

# Database analysis
php artisan tinker
>>> DB::statement("ANALYZE TABLE leads")
>>> DB::statement("SHOW INDEX FROM leads")

# Performance check
laravel-telescope available at /telescope

# API testing
curl -X POST http://localhost:8000/kontak \
  -H "Content-Type: application/json" \
  -d '{...}'
```

---

## 🚀 Deployment Pre-Checklist

- [ ] All 8 critical issues fixed
- [ ] All 12 high-priority issues fixed
- [ ] APP_DEBUG = false
- [ ] CSRF protection enabled
- [ ] Authentication working
- [ ] Authorization policies in place
- [ ] Rate limiting configured
- [ ] Email notifications working
- [ ] Database indexes created
- [ ] Soft deletes implemented
- [ ] Error handling customized
- [ ] Security headers configured
- [ ] HTTPS enabled
- [ ] Backup system configured
- [ ] Monitoring/logging enabled
- [ ] Load testing completed
- [ ] Security audit passed
- [ ] Documentation updated

---

## 📞 Support & Next Steps

For detailed implementation of each fix, refer to `SECURITY_AND_ISSUES_ANALYSIS.md` which contains:
- Full code examples
- Security implications
- Performance considerations
- Testing procedures
- Best practice references

**Estimated Time to Fix All Critical Issues:** 4-6 hours  
**Estimated Time to Fix All High-Priority Issues:** 16-20 hours  
**Estimated Time for Full Implementation:** 40-50 hours

