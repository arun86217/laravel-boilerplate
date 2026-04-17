# Rate Limiting by IP Address

Complete guide to the IP-based rate limiting system included in the boilerplate.

---

## 🎯 What is Rate Limiting?

Rate limiting restricts the number of requests a user (identified by IP address) can make within a time period.

**Purpose:**
- Prevent brute force attacks
- Prevent DoS/DDoS attacks
- Protect server resources
- Prevent spam

---

## ⚙️ Default Configuration

**Location:** `app/Http/Middleware/RateLimiting.php`

**Default settings:**
- **100 requests per 60 seconds per IP**
- Returns HTTP 429 (Too Many Requests) when exceeded
- Automatically applied to all routes

---

## 📋 RateLimiting Middleware Code

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimiting
{
    protected $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Get client IP address
        $ip = $request->ip();
        
        // Create unique key for this IP
        $key = 'rate_limit:' . $ip;
        
        // Maximum requests allowed
        $maxRequests = 100;
        
        // Time period in seconds
        $decaySeconds = 60;

        // Check if IP exceeded limit
        if ($this->limiter->tooManyAttempts($key, $maxRequests)) {
            // Return 429 Too Many Requests
            return response()->json(
                [
                    'message' => 'Too many requests. Please try again later.',
                    'retry_after' => $this->limiter->availableIn($key),
                ],
                429
            );
        }

        // Increment the request count
        $this->limiter->hit($key, $decaySeconds);

        $response = $next($request);

        // Add rate limit headers to response
        return $response
            ->header('X-RateLimit-Limit', $maxRequests)
            ->header('X-RateLimit-Remaining', $maxRequests - $this->limiter->attempts($key))
            ->header('X-RateLimit-Reset', $this->limiter->resetAfter($key));
    }
}
```

---

## 📊 How It Works

### Request Flow

```
Request comes in (e.g., from IP: 192.168.1.100)
            ↓
Rate Limiting Middleware checks
            ↓
Get IP address: 192.168.1.100
            ↓
Create cache key: "rate_limit:192.168.1.100"
            ↓
Check cache: How many requests in last 60 seconds?
            ↓
Count <= 100? ✓ Allow request
Count > 100?  ✗ Return 429 Too Many Requests
            ↓
Increment counter
            ↓
Add headers to response
            ↓
Send response
```

---

## 🔧 Customization

### Change Global Limits

Edit `app/Http/Middleware/RateLimiting.php`:

```php
// Change to 200 requests per 60 seconds
$maxRequests = 200;
$decaySeconds = 60;

// Or: 50 requests per 300 seconds (5 minutes)
$maxRequests = 50;
$decaySeconds = 300;
```

### Different Limits for Different Routes

**File:** `routes/web.php`

```php
// Strict limit for login (prevent brute force)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 attempts per minute

// Normal limit for general routes
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('throttle:100,1'); // 100 per minute

// API endpoints
Route::group(['middleware' => 'throttle:60,1'], function () {
    Route::get('/api/posts', [ApiController::class, 'posts']);
});
```

### Exempt Certain IPs

Edit `app/Http/Middleware/RateLimiting.php`:

```php
public function handle(Request $request, Closure $next): Response
{
    // Whitelist certain IPs
    $whitelist = ['127.0.0.1', '192.168.1.1'];
    
    if (in_array($request->ip(), $whitelist)) {
        return $next($request);
    }

    // Rest of rate limiting code...
}
```

---

## 📈 Response Headers

When rate limited, you receive these headers:

```
X-RateLimit-Limit: 100          (Total allowed)
X-RateLimit-Remaining: 42       (Requests left)
X-RateLimit-Reset: 1234567890   (Unix timestamp when counter resets)
```

**Example response when limit exceeded:**

```json
HTTP/1.1 429 Too Many Requests

{
    "message": "Too many requests. Please try again later.",
    "retry_after": 45
}
```

---

## 🛡️ Security Benefits

### 1. Prevent Brute Force Login Attacks

```php
// Limit login attempts
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 tries per minute
```

**Prevents:** Attacker from trying 10,000 password combinations per minute

### 2. Prevent API Abuse

```php
// Limit API requests
Route::group(['prefix' => 'api', 'middleware' => 'throttle:60,1'], function () {
    Route::get('/users', [ApiController::class, 'users']);
});
```

**Prevents:** Automated scrapers from downloading entire database

### 3. Prevent Form Submission Spam

```php
// Limit form submissions
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:3,1'); // 3 submissions per minute per IP
```

**Prevents:** Bots from spam-submitting forms

### 4. DoS/DDoS Protection

Rate limiting by IP makes it harder for attackers to overwhelm the server with requests from a single IP address.

---

## 📊 Monitoring Rate Limits

### Check in Code

```php
public function store(Request $request)
{
    $ip = $request->ip();
    $remaining = Cache::get("rate_limit:$ip");
    
    Log::info('Request rate', [
        'ip' => $ip,
        'remaining' => $remaining,
    ]);
}
```

### View Rate Limit Logs

```bash
tail -f storage/logs/laravel.log | grep "429"
```

### Get Rate Limit Stats

```php
$ip = '192.168.1.100';
$key = "rate_limit:$ip";

// Get current count
$attempts = Cache::get($key, 0);

// Get remaining
$remaining = 100 - $attempts;

echo "IP: $ip | Attempts: $attempts | Remaining: $remaining";
```

---

## 🎯 Best Practices

### 1. Set Stricter Limits for Sensitive Operations

```php
// Loose for public API
Route::get('/posts', [PostController::class, 'index'])
    ->middleware('throttle:200,1');

// Strict for login (prevent brute force)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Medium for resource creation
Route::post('/posts', [PostController::class, 'store'])
    ->middleware('throttle:30,1');
```

### 2. Inform Users

When rate limited, provide helpful message:

```blade
@if($errors->has('rate_limit'))
    <div class="alert alert-warning">
        You've exceeded the rate limit. 
        Please wait {{ $retry_after }} seconds before trying again.
    </div>
@endif
```

### 3. Log Rate Limit Events

```php
if ($this->limiter->tooManyAttempts($key, $maxRequests)) {
    Log::warning('Rate limit exceeded', [
        'ip' => $request->ip(),
        'path' => $request->path(),
        'method' => $request->method(),
    ]);
}
```

### 4. Adjust Based on Monitoring

Monitor your logs and adjust limits based on legitimate user patterns:

- Too strict? → Legitimate users get blocked
- Too loose? → Doesn't prevent abuse

---

## 🔍 Testing Rate Limits

### Test with curl

```bash
# Send 6 requests (limit is 5 per minute for login)
for i in {1..6}; do
    curl -X POST http://localhost:8000/login \
         -d "email=test@example.com&password=pass" \
         -w "\nStatus: %{http_code}\n"
    sleep 1
done

# Last request returns 429
```

### Test in PHP

```php
// Simulate 101 requests from same IP
for ($i = 0; $i < 101; $i++) {
    $request = Request::create('/');
    $request->server->set('REMOTE_ADDR', '192.168.1.100');
    
    if ($this->limiter->tooManyAttempts('rate_limit:192.168.1.100', 100)) {
        echo "Rate limit hit on request $i";
        break;
    }
    
    $this->limiter->hit('rate_limit:192.168.1.100', 60);
}
```

---

## 🚨 Common Issues

### Issue: Legitimate users getting blocked

**Solution:** Increase the limit
```php
$maxRequests = 200; // Instead of 100
```

### Issue: Automated attacks still succeeding

**Solution:** Decrease the limit and time window
```php
$maxRequests = 20;     // Reduce from 100
$decaySeconds = 300;   // Increase from 60
```

### Issue: API clients getting throttled

**Solution:** Use API key-based limiting instead of IP
```php
$key = 'rate_limit:' . $request->bearerToken(); // Use API key
```

### Issue: Multiple IPs behind proxy/CDN

**Solution:** Use trusted proxies
```php
// In middleware
$ip = $request->ip(); // Uses X-Forwarded-For if trusted
```

---

## 📋 Default Limits by Feature

Recommended limits for different features:

| Feature | Limit | Reason |
|---------|-------|--------|
| Login | 5/min | Prevent brute force |
| Register | 3/min | Prevent account spam |
| Form Submit | 3/min | Prevent spam |
| API Search | 30/min | Prevent scraping |
| API Get | 100/min | Normal API usage |
| File Upload | 5/min | Prevent server overload |
| Contact Form | 1/hour | Prevent spam |

---

## ✅ Verification Checklist

After setup, verify:

- [ ] Rate limiting middleware active
- [ ] Headers returned in responses
- [ ] Exceeding limit returns 429
- [ ] Different IPs tracked separately
- [ ] Counter resets after time period
- [ ] Sensitive endpoints have stricter limits
- [ ] Legitimate traffic not affected

---

## 🎓 Example: Blog with Rate Limiting

```php
// routes/web.php

// Blog routes with different rate limits
Route::group(['middleware' => ['auth']], function () {
    // Viewing posts (loose limit)
    Route::get('/posts', [PostController::class, 'index'])
        ->middleware('throttle:100,1'); // 100/min
    
    // Creating posts (medium limit)
    Route::post('/posts', [PostController::class, 'store'])
        ->middleware('throttle:20,1'); // 20/min
    
    // Editing posts (medium limit)
    Route::put('/posts/{post}', [PostController::class, 'update'])
        ->middleware('throttle:20,1'); // 20/min
    
    // Deleting posts (strict limit)
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
        ->middleware('throttle:10,1'); // 10/min
});

// Login route (very strict)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5/min
```

---

## 🎉 Summary

The boilerplate includes:
- ✅ IP-based rate limiting
- ✅ Configurable requests and time period
- ✅ 429 response on limit exceeded
- ✅ Response headers with limit info
- ✅ Easy to customize per route
- ✅ Prevents brute force and DDoS attacks

**Your app is protected by default!**
