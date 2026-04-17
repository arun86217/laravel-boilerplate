# Adding Business Logic to the Boilerplate

Step-by-step guide to add your custom features and business logic to the Laravel boilerplate.

---

## 🎯 Overview

The boilerplate handles:
- ✅ User authentication
- ✅ Security (CSRF, XSS, SQL injection prevention)
- ✅ Database connection
- ✅ Session management
- ✅ Logging and monitoring
- ✅ Error handling
- ✅ View layout

**You build:**
- Your data models
- Your features/routes
- Your business logic
- Your views

---

## 📚 Example: Blog Application

Let's walk through adding a complete blog feature to the boilerplate.

### Step 1: Plan Your Feature

**What you're building:** A blog where users can:
- Create blog posts
- Edit their own posts
- Delete their own posts
- View all posts
- See only their posts on dashboard

**Required database fields:**
- ID
- User ID (who wrote it)
- Title
- Content
- Published date
- Timestamps

---

### Step 2: Create the Database Migration

**File:** `database/migrations/2024_01_01_000000_create_posts_table.php`

```bash
php artisan make:migration create_posts_table
```

**Content:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->boolean('published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            
            // Add index for faster queries
            $table->index('user_id');
            $table->index('published_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
```

**Run it:**
```bash
php artisan migrate
```

---

### Step 3: Create the Model

**File:** `app/Models/Post.php`

```bash
php artisan make:model Post
```

**Content:**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = ['title', 'content', 'published', 'published_at'];
    
    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship: Post belongs to a User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Business logic: Check if post is published
    public function isPublished(): bool
    {
        return $this->published === true;
    }

    // Query scope: Get only published posts
    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    // Query scope: Get only user's posts
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
```

**Update User Model:**

Add to `app/Models/User.php`:
```php
public function posts()
{
    return $this->hasMany(Post::class);
}
```

---

### Step 4: Create Form Request (Validation)

**File:** `app/Http/Requests/StorePostRequest.php`

```bash
php artisan make:request StorePostRequest
```

**Content:**
```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check(); // User must be logged in
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'published' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Post title is required',
            'title.max' => 'Title cannot exceed 255 characters',
            'content.required' => 'Post content is required',
            'content.min' => 'Content must be at least 10 characters',
        ];
    }
}
```

**Create UpdatePostRequest (same as StorePostRequest):**
```bash
php artisan make:request UpdatePostRequest
```

---

### Step 5: Create the Controller

**File:** `app/Http/Controllers/PostController.php`

```bash
php artisan make:controller PostController --resource
```

**Content:**
```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    // Constructor: Apply auth middleware to all methods
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Show all user's posts (Dashboard)
    public function index(): View
    {
        $posts = auth()->user()->posts()->latest()->paginate(10);
        return view('posts.index', ['posts' => $posts]);
    }

    // Show create form
    public function create(): View
    {
        return view('posts.create');
    }

    // Store post in database
    public function store(StorePostRequest $request): RedirectResponse
    {
        // Validation already done by StorePostRequest
        $validated = $request->validated();

        // Add user ID
        $validated['user_id'] = auth()->id();

        // Create post
        auth()->user()->posts()->create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully!');
    }

    // Show single post
    public function show(Post $post): View
    {
        $this->authorize('view', $post); // Check authorization

        return view('posts.show', ['post' => $post]);
    }

    // Show edit form
    public function edit(Post $post): View
    {
        $this->authorize('update', $post); // Check authorization

        return view('posts.edit', ['post' => $post]);
    }

    // Update post
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post); // Check authorization

        $post->update($request->validated());

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully!');
    }

    // Delete post
    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post); // Check authorization

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }
}
```

---

### Step 6: Create Authorization Policy

**File:** `app/Policies/PostPolicy.php`

```bash
php artisan make:policy PostPolicy --model=Post
```

**Content:**
```php
<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;

class PostPolicy
{
    // Anyone can view published posts
    public function view(User $user, Post $post): bool
    {
        return $post->isPublished() || $user->id === $post->user_id;
    }

    // Only post author can edit
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    // Only post author can delete
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
```

---

### Step 7: Create Views

**File:** `resources/views/posts/index.blade.php` (Dashboard)

```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h1>My Posts</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                + New Post
            </a>
        </div>
    </div>

    @if($posts->count())
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>
                            <a href="{{ route('posts.show', $post) }}">
                                {{ $post->title }}
                            </a>
                        </td>
                        <td>
                            @if($post->isPublished())
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $post->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $posts->links() }}
    @else
        <p>You haven't written any posts yet.</p>
    @endif
</div>
@endsection
```

**File:** `resources/views/posts/create.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror"
                   id="title" name="title" value="{{ old('title') }}" required>
            @error('title')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="content">Content</label>
            <textarea class="form-control @error('content') is-invalid @enderror"
                      id="content" name="content" rows="10" required>{{ old('content') }}</textarea>
            @error('content')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="published" name="published" value="1">
            <label class="form-check-label" for="published">
                Publish immediately
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Create Post</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
```

**File:** `resources/views/posts/edit.blade.php` (Similar to create)

**File:** `resources/views/posts/show.blade.php` (Display single post)

---

### Step 8: Add Routes

**File:** `routes/web.php`

Add this to the `auth` middleware group:

```php
// Blog routes
Route::resource('posts', PostController::class);
```

---

### Step 9: Test Your Feature

```bash
# Start server
php artisan serve

# Visit http://localhost:8000/posts
# Create a post
# Edit a post
# Delete a post
```

---

## 🎓 Pattern for Any Feature

Follow this same pattern for any new feature:

1. **Plan** - What data do you need? What can users do?
2. **Migrate** - Create the database table
3. **Model** - Create the Eloquent model
4. **Request** - Create form requests for validation
5. **Controller** - Add CRUD methods
6. **Policy** - Add authorization rules
7. **Views** - Create the user interface
8. **Routes** - Add routes to web.php
9. **Test** - Verify everything works

---

## 💡 Common Business Logic Examples

### Add Soft Delete (Keep deleted records)

```php
// In migration
$table->softDeletes();

// In model
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model {
    use SoftDeletes;
}
```

### Add Slug (URL-friendly name)

```php
// In migration
$table->string('slug')->unique();

// In model
protected static function boot()
{
    parent::boot();
    static::creating(function ($model) {
        $model->slug = Str::slug($model->title);
    });
}

// In route
Route::get('/posts/{post:slug}', [PostController::class, 'show']);
```

### Add Comments to Posts

```php
// Model
class Post extends Model {
    public function comments() {
        return $this->hasMany(Comment::class);
    }
}

// Migration
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('post_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained();
    $table->text('content');
    $table->timestamps();
});
```

### Add Search

```php
// Controller
public function index(Request $request)
{
    $query = Post::byUser(auth()->id());
    
    if ($request->has('search')) {
        $query->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('content', 'like', '%' . $request->search . '%');
    }
    
    return view('posts.index', [
        'posts' => $query->paginate(10)
    ]);
}
```

### Add Filtering

```php
// Scope in model
public function scopePublished($query)
{
    return $query->where('published', true);
}

// Controller
public function index(Request $request)
{
    $posts = Post::byUser(auth()->id());
    
    if ($request->status === 'published') {
        $posts = $posts->published();
    }
    
    return view('posts.index', ['posts' => $posts->paginate()]);
}
```

---

## ✅ Checklist for Adding a Feature

- [ ] Created migration
- [ ] Ran migration successfully
- [ ] Created model with relationships
- [ ] Created form requests with validation
- [ ] Created controller with all CRUD methods
- [ ] Created/updated authorization policy
- [ ] Created all necessary views
- [ ] Added routes to routes/web.php
- [ ] Tested feature works
- [ ] Tested authorization (can't access others' data)
- [ ] Tested validation (error messages show)
- [ ] Tested database operations

---

## 🚀 Next Steps

Now that you understand the pattern, you can:

1. Create features for your specific business logic
2. Add relationships between models
3. Add advanced filtering and search
4. Add file uploads
5. Add notifications
6. Add API endpoints
7. Add scheduled tasks
8. Add real-time updates

All built on top of the secure, authenticated boilerplate foundation!

---

**The boilerplate is just the foundation. Your business logic is what makes your application unique and valuable!**
