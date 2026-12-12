<?php

use App\Mail\ContactMessage;
use App\Models\Testimonial;
use App\Support\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'stories' => Testimonial::published()->get()->map->toCard()->all(),
    ]);
})->name('home');

Route::view('/about-us', 'about')->name('about');

Route::view('/contact-us', 'contact')->name('contact');

Route::get('/blog', function () {
    return view('blog', [
        'posts' => config('blog.posts'),
    ]);
})->name('blog');

Route::get('/{slug}', function (string $slug) {
    $posts = config('blog.posts');
    $post = collect($posts)->firstWhere('slug', $slug);
    abort_unless($post, 404);

    return view('blog.show', [
        'post' => $post,
        'related' => collect($posts)->firstWhere('sticky', true),
        'shareUrl' => rtrim(url('/'), '/').'/'.$post['slug'].'/',
        'seo' => [
            'path' => '/'.$post['slug'],
            'title' => $post['title'].' - LP Executives',
            'type' => 'article',
            'image' => $post['image'],
        ],
    ]);
})->whereIn('slug', [
    'why-sales-outsourcing-can-boost-your-business-growth',
    'the-future-of-sales-outsourcing-trends-to-watch',
    'common-sales-outsourcing-mistakes-and-how-to-avoid-them',
    'the-role-of-technology-in-sales-outsourcing',
    'how-to-choose-the-right-sales-outsourcing-partner',
])->name('blog.show');

Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nDisallow:\n\nSitemap: ".rtrim(url('/'), '/')."/sitemap.xml\n",
        200,
        ['Content-Type' => 'text/plain; charset=UTF-8'],
    );
});

Route::get('/sitemap.xml', function () {
    $base = rtrim(url('/'), '/');
    $urls = collect(config('seo.pages'))
        ->map(function (array $page) use ($base) {
            $path = $page['path'];
            $loc = $path === '/' ? $base.'/' : $base.'/'.trim($path, '/').'/';

            return '    <url><loc>'.e($loc).'</loc></url>';
        })
        ->implode("\n");

    return response(
        "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$urls}\n</urlset>\n",
        200,
        ['Content-Type' => 'application/xml; charset=UTF-8'],
    );
});

Route::post('/contact', function (Request $request) {
    if ($request->filled('website')) {
        return back()->with('contact_status', 'sent');
    }

    $request->validate([
        'name' => ['required', 'string', 'max:400'],
        'email' => ['required', 'email', 'max:400'],
        'company' => ['nullable', 'string', 'max:400'],
        'phone' => ['nullable', 'string', 'max:400'],
        'message' => ['nullable', 'string', 'max:2000'],
    ], [
        'name.required' => 'Please fill out this field.',
        'email.required' => 'Please fill out this field.',
        'email.email' => 'Please enter an email address.',
    ]);

    if (! Turnstile::passes($request)) {
        return back()->withInput()->with('contact_status', 'failed');
    }

    try {
        Mail::to(config('mail.contact_to'))->send(new ContactMessage(
            senderName: $request->string('name')->toString(),
            senderEmail: $request->string('email')->toString(),
            company: $request->string('company')->toString() ?: null,
            phone: $request->string('phone')->toString() ?: null,
            messageBody: $request->string('message')->toString() ?: null,
            siteUrl: url('/'),
        ));
    } catch (Throwable $exception) {
        report($exception);

        return back()->withInput()->with('contact_status', 'failed');
    }

    return back()->with('contact_status', 'sent');
})->middleware('throttle:5,1')->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
