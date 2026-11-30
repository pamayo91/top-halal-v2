<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Page;
use App\Models\Restaurant;
use App\Models\RestaurantReview;
use App\Http\Controllers\PreviewCommentController;
use App\Http\Controllers\PreviewRestaurantReviewController;
use App\Http\Controllers\{AccountController, AccountEmailChangeController, AuthController, ClaimActivationController, ClaimIdentityDocumentController, ContributionVerificationController, EmailVerificationController, NewPasswordController, OwnerRestaurantController, PasswordChangeController, PasswordResetLinkController, PublicRestaurantSubmissionController, RestaurantClaimController, RestaurantRemovalRequestController, SubmissionActivationController};
use App\Http\Controllers\MediaController;
use App\Http\Controllers\RestaurantOutboundController;
use App\Http\Controllers\RestaurantSearchSuggestionController;
use App\Http\Controllers\AdminAddressAutocompleteController;
use App\Http\Controllers\AdminMenuItemOrderController;
use App\Http\Controllers\{PublicContentController, RobotsController, SitemapController};
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaviconController;

Route::get('/', [PublicContentController::class, 'home'])->name('home');

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'top-halal-v2',
    ]);
})->name('health');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/favicon.ico', [FaviconController::class, 'ico'])->name('favicons.ico');
Route::get('/site-icon.png', [FaviconController::class, 'siteIcon'])->name('favicons.site-icon');
Route::get('/site.webmanifest', [FaviconController::class, 'manifest'])->name('favicons.manifest');
Route::get('/_assets/favicon/{slot}/{version}', [FaviconController::class, 'show'])
    ->whereIn('slot', array_keys(\App\Services\FaviconSettings::SLOTS))
    ->where('version', '[a-f0-9]{64}')
    ->name('favicons.show');
Route::get('/media/{asset}/v/{version}/{width?}', [MediaController::class, 'show'])->whereNumber('asset')->where('version', '[a-f0-9]{64}')->whereNumber('width')->name('media.show');
Route::get('/media/{asset}/{width?}', [MediaController::class, 'legacy'])->whereNumber('asset')->whereNumber('width')->name('media.legacy');
Route::post('/sortie', RestaurantOutboundController::class)->name('restaurants.outbound');
Route::get('/admin/location/autocomplete', AdminAddressAutocompleteController::class)->middleware(['auth', 'admin', 'throttle:address-autocomplete'])->name('admin.location.autocomplete');
Route::post('/admin/menus/{menu}/items/{item}/move/{direction}', AdminMenuItemOrderController::class)->middleware(['auth', 'admin'])->whereIn('direction', ['-1', '1'])->name('admin.menu-items.move');
Route::get('/ajouter-un-restaurant', [PublicRestaurantSubmissionController::class, 'create'])->name('restaurant-submissions.create');
Route::get('/ajouter-un-restaurant/adresses', [PublicRestaurantSubmissionController::class, 'addressAutocomplete'])->middleware('throttle:public-address-autocomplete')->name('restaurant-submissions.addresses');
Route::get('/ajouter-un-restaurant/doublons', [PublicRestaurantSubmissionController::class, 'duplicates'])->middleware('throttle:restaurant-duplicate-check')->name('restaurant-submissions.duplicates');
Route::post('/ajouter-un-restaurant', [PublicRestaurantSubmissionController::class, 'store'])->middleware('throttle:restaurant-submission')->name('restaurant-submissions.store');
Route::get('/ajouter-un-restaurant/merci', [PublicRestaurantSubmissionController::class, 'thanks'])->name('restaurant-submissions.thanks');
Route::get('/ajouter-un-restaurant/verifier/{submission}/{token}', [PublicRestaurantSubmissionController::class, 'verify'])->name('restaurant-submissions.verify');
Route::post('/ajouter-un-restaurant/verifier/{submission}/{token}/renvoyer', [PublicRestaurantSubmissionController::class, 'resendVerification'])->middleware('throttle:expiring-link-resend')->name('restaurant-submissions.verify.resend');
Route::get('/ajouter-un-restaurant/activer/{submission}/{token}', [SubmissionActivationController::class, 'create'])->name('restaurant-submissions.activate');
Route::post('/ajouter-un-restaurant/activer/{submission}/{token}', [SubmissionActivationController::class, 'store'])->middleware('throttle:5,1')->name('restaurant-submissions.activate.store');
Route::post('/ajouter-un-restaurant/activer/{submission}/{token}/renvoyer', [SubmissionActivationController::class, 'resend'])->middleware('throttle:expiring-link-resend')->name('restaurant-submissions.activate.resend');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/restaurants/{restaurant}/claim', [RestaurantClaimController::class, 'create'])->name('claims.create');
Route::get('/restaurants/{restaurant}/claim/login', [RestaurantClaimController::class, 'login'])->name('claims.login');
// Preserve former claim-registration links without offering generic self-registration.
Route::get('/restaurants/{restaurant}/claim/register', [RestaurantClaimController::class, 'resume'])->name('claims.register');
Route::post('/restaurants/{restaurant}/claim', [RestaurantClaimController::class, 'store'])->middleware('throttle:5,1')->name('claims.store');
Route::get('/claims/recu', [RestaurantClaimController::class, 'received'])->name('claims.received');
Route::get('/claims/{claim}/verify/{token}', [RestaurantClaimController::class, 'verify'])->name('claims.verify');
Route::post('/claims/{claim}/verify/{token}/renvoyer', [RestaurantClaimController::class, 'resendVerification'])->middleware('throttle:expiring-link-resend')->name('claims.verify.resend');
Route::get('/claims/{claim}/activate/{token}', [ClaimActivationController::class, 'create'])->name('claims.activate');
Route::post('/claims/{claim}/activate/{token}', [ClaimActivationController::class, 'store'])->middleware('throttle:5,1')->name('claims.activate.store');
Route::post('/claims/{claim}/activate/{token}/renvoyer', [ClaimActivationController::class, 'resend'])->middleware('throttle:expiring-link-resend')->name('claims.activate.resend');
Route::get('/contributions/verifier/{verification}/{token}', ContributionVerificationController::class)->name('contributions.verify');
Route::post('/contributions/verifier/{verification}/{token}/renvoyer', [ContributionVerificationController::class, 'resend'])->middleware('throttle:expiring-link-resend')->name('contributions.verify.resend');

Route::get('/_preview/{type}/{legacyId}', function (string $type, int $legacyId) {
    $model = $type === 'post' ? Article::class : ($type === 'page' ? Page::class : abort(404));
    $content = $model::where('legacy_wp_id', $legacyId)->firstOrFail();
    $comments = Comment::query()
        ->where($type === 'post' ? 'article_id' : 'page_id', $content->id)
        ->where('status', 'approved')
        ->latest('created_at')
        ->get();
    return view('content-preview', compact('content', 'comments', 'type', 'legacyId'));
})->whereIn('type', ['post', 'page']);

Route::post('/_preview/{type}/{legacyId}/comments', [PreviewCommentController::class, 'store'])
    ->middleware('throttle:contribution')
    ->whereIn('type', ['post', 'page']);

Route::get('/_preview/restaurant/{legacyId}', function (int $legacyId) {
    $restaurant = Restaurant::with(['categories', 'features', 'openingHours', 'media.asset.variants'])->where('legacy_wp_id', $legacyId)->firstOrFail();
    $reviews = $restaurant->reviews()->where('status', 'approved')->latest('created_at')->get();
    return view('public.restaurant', ['restaurant' => $restaurant, 'reviews' => $reviews, 'preview' => true, 'previewUrl' => route('restaurants.preview', $legacyId)]);
})->name('restaurants.preview');
Route::get('/_preview/restaurant/v2/{restaurant}', function (Restaurant $restaurant) {
    abort_unless($restaurant->status === 'pending' && $restaurant->submission?->status !== 'rejected', 404);
    $restaurant->load(['categories', 'features', 'openingHours', 'media.asset.variants']);
    $reviews = $restaurant->reviews()->where('status', 'approved')->latest('created_at')->get();
    return view('public.restaurant', ['restaurant' => $restaurant, 'reviews' => $reviews, 'preview' => true, 'previewUrl' => request()->fullUrl()]);
})->middleware('signed')->name('restaurants.preview.pending');
Route::post('/_preview/restaurant/{legacyId}/reviews', [PreviewRestaurantReviewController::class, 'store'])->middleware('throttle:contribution');

// The former Blade back-office has been removed. Keep its reserved prefix
// outside public editorial routing and legacy redirects.
Route::any('/bo/{path?}', fn () => abort(404))->where('path', '.*');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:authentication')->name('login.store');
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:authentication')->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:authentication')->name('password.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/change-password', [PasswordChangeController::class, 'edit'])->name('password.change');
    Route::put('/change-password', [PasswordChangeController::class, 'update'])->name('password.change.store');
    Route::get('/verify-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verify-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])->middleware('throttle:6,1')->name('verification.send');

    Route::middleware('password.change.required')->group(function (): void {
        Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
        Route::get('/account/email', [AccountEmailChangeController::class, 'edit'])->name('account.email-change.edit');
        Route::post('/account/email', [AccountEmailChangeController::class, 'store'])->middleware('throttle:account-email-change')->name('account.email-change.store');
        Route::get('/claims/{claim}', [RestaurantClaimController::class, 'show'])->name('claims.show');
        Route::get('/claims/{claim}/identity-document', ClaimIdentityDocumentController::class)->middleware('admin')->name('claims.identity-document');
        Route::get('/account/restaurants/{restaurant}/edit', [OwnerRestaurantController::class, 'edit'])->name('owner.restaurants.edit');
        Route::get('/account/restaurants/{restaurant}/gestion-indisponible', [OwnerRestaurantController::class, 'managementUnavailable'])->name('owner.restaurants.management-unavailable');
        Route::put('/account/restaurants/{restaurant}', [OwnerRestaurantController::class, 'update'])->name('owner.restaurants.update');
        Route::get('/account/restaurants/{restaurant}/demander-suppression', [RestaurantRemovalRequestController::class, 'create'])->name('owner.restaurants.removal.create');
        Route::post('/account/restaurants/{restaurant}/demander-suppression', [RestaurantRemovalRequestController::class, 'store'])->name('owner.restaurants.removal.store');
    });
});

Route::get('/account/email/confirmation/{change}/{token}', [AccountEmailChangeController::class, 'confirm'])
    ->middleware('throttle:6,1')
    ->name('account.email-change.confirm');


Route::get('/blog', [PublicContentController::class, 'blog'])->name('blog.index');
Route::get('/muslim-gourmet', [PublicContentController::class, 'muslimGourmet'])->name('blog.muslim-gourmet');
Route::get('/restaurants', [PublicContentController::class, 'index'])->name('restaurants.index');
Route::get('/restaurants/recherche', [PublicContentController::class, 'search'])->name('restaurants.search');
Route::get('/restaurants/recherche/villes', [RestaurantSearchSuggestionController::class, 'cities'])->middleware('throttle:60,1')->name('restaurants.search.cities');
Route::get('/restaurants/recherche/suggestions', [RestaurantSearchSuggestionController::class, 'suggestions'])->middleware('throttle:60,1')->name('restaurants.search.suggestions');
Route::post('/restaurants/autour-de-moi', [PublicContentController::class, 'nearMe'])->middleware('throttle:20,1')->name('restaurants.near-me');
Route::get('/resto/{slug}', [PublicContentController::class, 'restaurant'])->name('restaurants.show');
Route::post('/resto/{slug}/avis', [PublicContentController::class, 'storeReview'])->middleware('throttle:contribution')->name('restaurants.reviews.store');
Route::post('/resto/{slug}/signaler-une-erreur', [PublicContentController::class, 'storeRestaurantReport'])->middleware('throttle:contribution')->name('restaurants.reports.store');
Route::get('/restos/{city}/{facet}', [PublicContentController::class, 'cityFacet'])->name('city-specialties.show');
Route::get('/restos/{slug}', [PublicContentController::class, 'location'])->name('cities.show');
Route::get('/specialites/{slug}', [PublicContentController::class, 'category'])->name('categories.show');
Route::get('/service/{slug}', [PublicContentController::class, 'feature'])->name('features.show');
Route::post('/{slug}/commentaires', [PublicContentController::class, 'storeComment'])->middleware('throttle:contribution')->where('slug', '[a-z0-9-]+')->name('editorial.comments.store');
Route::post('/{slug}/signaler-une-erreur', [PublicContentController::class, 'storeEditorialReport'])->middleware('throttle:contribution')->where('slug', '[a-z0-9-]+')->name('editorial.reports.store');
Route::get('/{slug}', [PublicContentController::class, 'editorial'])->where('slug', '[a-z0-9-]+')->name('editorial.show');
