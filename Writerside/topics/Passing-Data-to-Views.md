# Passing Data to Views

Passing data to Blade views — concise reference.

1. Brief: use any of these methods in `routes/web.php`, controllers or service providers. Below are short examples and Blade usage.

```php
<?php
// Examples: passing data to views (use in routes, controllers, or providers)

// 1) Associative array (route or controller)
return view('jobs.index', ['title' => 'Available Jobs', 'count' => 10]);

// 2) compact() helper (good in controllers)
$title = 'Available Jobs';
$count = 10;
return view('jobs.index', compact('title', 'count')); // same as above

// 3) ->with() fluent method (single or chained)
return view('jobs.create')->with('key', 'value');
return view('jobs.create')->with(['key' => 'value', 'flag' => true]);

// 4) Passing Eloquent model / route-model binding
// in controller method: public function show(Job $job) { return view('jobs.show', compact('job')); }

// 5) View::share (global value for every view)
// add to `App\Providers\AppServiceProvider::boot`
use Illuminate\Support\Facades\View;
public function boot()
{
    View::share('appName', 'My App');
}

// 6) View composer (attach data to specific views)
// add in `App\Providers\AppServiceProvider::boot` or a dedicated provider
use Illuminate\Support\Facades\View;
public function boot()
{
    View::composer('jobs.*', function ($view) {
        $view->with('sidebarCount', \App\Models\Job::count());
    });
}

// 7) Blade `@inject` (inject a service directly in a view)
// in Blade: @inject('settings', 'App\Services\SettingsService')
// then use: {{ $settings->get('site_name') }}

// 8) Passing data to components (Blade components)
$message = 'Saved';
return view('dashboard', compact('message'));
// in Blade component: <x-alert :message="$message" />

// Blade usage examples (in `resources/views/jobs/index.blade.php`):
// Display variable:
{{ '{' }}{{ $title }}{{ '}' }}
// Safe default:
{{ '{' }}{{ $title ?? 'Default title' }}{{ '}' }}
// Looping:
@foreach($jobs as $job)
    {{ '{' }}{{ $job->title }}{{ '}' }}
@endforeach
```

Notes: use associative array or `compact()` for controllers; use `View::share` for globals; use view composers for view-specific shared data; use `@inject` or components for service/component injection.
