# TODO for Frontend Routes and Layout Structure

## Information Gathered
- Routes: Existing backend routes in web.php; no frontend routes yet.
- Views: Standalone Blade files in frontend/ with full HTML (header, content, footer).
- Layout: Existing frontend.blade.php is for different theme; need new one for Olga Sehat.
- Assets: In public/frontend/assets/; use {{ asset('frontend/assets/...') }} in views.
- Controller: New FrontendController for handling views and future backend integration.

## Plan Breakdown
- Create app/Http/Controllers/FrontendController.php with methods for each main page (home, club, venue, blogNews, community, etc.).
- Create resources/views/layout/frontend-olga.blade.php: Extract common header and footer from home.blade.php, include Tailwind, Font Awesome, olgasehat.js.
- Update main views to @extends('layout.frontend-olga') and @section('content') with page-specific body (remove duplicated header/footer).
- Add public routes in web.php: Route::get('/', [FrontendController::class, 'home'])->name('home'); etc.
- Dependent files: Controller (new), layout (new), multiple views (edits), routes/web.php (edit).
- Followup: Clear cache, run server, test pages at http://127.0.0.1:8000/.

## Steps
- [ ] Create FrontendController.php
- [ ] Create frontend-olga.blade.php layout
- [ ] Update home.blade.php
- [ ] Update club.blade.php
- [ ] Update venue.blade.php
- [ ] Update blog&news.blade.php
- [ ] Update community.blade.php
- [ ] Update daftar_pemilik.blade.php
- [ ] Update login_pemilik.blade.php
- [ ] Update payment.blade.php
- [ ] Update success.blade.php
- [ ] Update confirm.blade.php
- [ ] Add routes to web.php
- [ ] Test and verify
