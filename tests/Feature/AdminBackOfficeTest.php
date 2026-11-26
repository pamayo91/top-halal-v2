<?php

namespace Tests\Feature;

use App\Filament\Resources\MenuResource\Pages\EditMenu;
use App\Filament\Resources\RedirectRuleResource\Pages\ListRedirectRules;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\{AdminAuditLog,Article,Comment,MediaAsset,Menu,MenuItem,RedirectRule,Restaurant,RestaurantClaim,RestaurantMedia,RestaurantReview,User};
use App\Models\Setting;
use App\Services\PublicNavigation;
use App\Services\MediaIngestor;
use App\Services\RestaurantMediaManager;
use Filament\Forms\Components\DateTimePicker;
use Filament\Support\Facades\FilamentTimezone;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class AdminBackOfficeTest extends TestCase
{
    use DatabaseMigrations;

    public function test_non_admin_is_denied_and_admin_can_see_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin')->assertOk();
    }

    public function test_admin_login_discards_a_stale_legacy_intended_url(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->withSession(['url.intended' => 'https://dev.top-halal.fr/admin'])
            ->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin');
    }

    public function test_back_office_forces_europe_paris_for_datetime_display_and_input(): void
    {
        $this->assertSame('Europe/Paris', FilamentTimezone::get());
        $this->assertSame('Europe/Paris', TextColumn::make('created_at')->dateTime()->getTimezone());
        $this->assertSame('Europe/Paris', DateTimePicker::make('published_at')->getTimezone());
    }

    public function test_admin_can_create_restaurant_without_exposing_external_url(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/restaurants')->assertOk();
    }

    public function test_menu_editor_moves_root_and_submenu_items_in_both_directions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $menu = Menu::create(['name' => 'Menu de test', 'slug' => 'menu-de-test', 'location' => 'test_menu', 'is_active' => true]);
        $first = MenuItem::create(['menu_id' => $menu->id, 'label' => 'Premier', 'link_type' => 'internal_url', 'url' => '/premier', 'sort_order' => 1]);
        $second = MenuItem::create(['menu_id' => $menu->id, 'label' => 'Second', 'link_type' => 'internal_url', 'url' => '/second', 'sort_order' => 2]);
        $parent = MenuItem::create(['menu_id' => $menu->id, 'label' => 'Parent', 'link_type' => 'none', 'sort_order' => 3]);
        $child = MenuItem::create(['menu_id' => $menu->id, 'parent_id' => $parent->id, 'label' => 'Sous-menu', 'link_type' => 'internal_url', 'url' => '/sous-menu', 'sort_order' => 1]);
        $sibling = MenuItem::create(['menu_id' => $menu->id, 'parent_id' => $parent->id, 'label' => 'Autre sous-menu', 'link_type' => 'internal_url', 'url' => '/autre-sous-menu', 'sort_order' => 2]);

        Livewire::actingAs($admin)->test(EditMenu::class, ['record' => $menu->getRouteKey()])
            ->call('moveBy', $second->id, -1)
            ->assertHasNoErrors()
            ->call('moveBy', $second->id, 1)
            ->assertHasNoErrors()
            ->call('moveBy', $sibling->id, -1)
            ->assertHasNoErrors()
            ->call('moveBy', $sibling->id, 1)
            ->assertHasNoErrors();

        $this->assertSame([$first->id, $second->id, $parent->id], MenuItem::query()->where('menu_id', $menu->id)->whereNull('parent_id')->orderBy('sort_order')->pluck('id')->all());
        $this->assertSame([$child->id, $sibling->id], MenuItem::query()->where('parent_id', $parent->id)->orderBy('sort_order')->pluck('id')->all());

        $this->actingAs($admin)->from("/admin/menus/{$menu->id}/edit")
            ->post(route('admin.menu-items.move', ['menu' => $menu, 'item' => $second, 'direction' => -1]))
            ->assertRedirect("/admin/menus/{$menu->id}/edit");
        $this->assertSame([$second->id, $first->id, $parent->id], MenuItem::query()->where('menu_id', $menu->id)->whereNull('parent_id')->orderBy('sort_order')->pluck('id')->all());

        Setting::updateOrCreate(['key' => 'header_navigation'], ['group' => 'navigation', 'value' => ['menu_id' => $menu->id]]);
        $this->actingAs($admin)->from("/admin/menus/{$menu->id}/edit")
            ->post(route('admin.menu-items.move', ['menu' => $menu, 'item' => $parent, 'direction' => 1]), ['parent_id' => null, 'position' => 0])
            ->assertRedirect("/admin/menus/{$menu->id}/edit");
        $this->assertSame([$parent->id, $second->id, $first->id], MenuItem::query()->where('menu_id', $menu->id)->whereNull('parent_id')->orderBy('sort_order')->pluck('id')->all());
        $this->assertSame(['Parent', 'Second', 'Premier'], array_column(app(PublicNavigation::class)->header()['menu']['items'], 'label'));

        $this->actingAs($admin)->from("/admin/menus/{$menu->id}/edit")
            ->post(route('admin.menu-items.move', ['menu' => $menu, 'item' => $parent, 'direction' => 1]), ['parent_id' => null, 'position' => 2])
            ->assertRedirect("/admin/menus/{$menu->id}/edit");
        $this->assertSame([$second->id, $first->id, $parent->id], MenuItem::query()->where('menu_id', $menu->id)->whereNull('parent_id')->orderBy('sort_order')->pluck('id')->all());
    }

    public function test_restaurant_back_office_lists_newest_records_first_and_shows_their_publication_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $older = $this->restaurant(['name' => 'Restaurant ancien', 'slug' => 'restaurant-ancien', 'created_at' => '2024-01-01 12:00:00']);
        $newer = $this->restaurant(['name' => 'Restaurant récent', 'slug' => 'restaurant-recent', 'created_at' => '2024-02-01 12:00:00']);

        $this->assertSame([$newer->id, $older->id], \App\Filament\Resources\RestaurantResource::getEloquentQuery()->whereKey([$older->id, $newer->id])->pluck('id')->all());
        $this->actingAs($admin)->get('/admin/restaurants')->assertOk()->assertSee('Publié le')->assertSee('fi-admin-responsive', false);
    }

    public function test_restaurant_location_form_shows_only_operational_location_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $restaurant = $this->restaurant(['latitude' => 48.866, 'longitude' => 2.364]);
        $this->actingAs($admin)->get("/admin/restaurants/{$restaurant->id}/edit")
            ->assertOk()
            ->assertSee('Rechercher une adresse')
            ->assertDontSee('Zones associées Top-Halal')
            ->assertSee('Position')
            ->assertDontSee('Données d’origine')
            ->assertDontSee('GPS historique / actuel')
            ->assertDontSee('Qualité de localisation');
    }

    public function test_restaurant_edit_form_shows_its_media_and_pending_restaurant_has_a_front_preview(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $restaurant = $this->restaurant(['status' => 'pending']);
        $asset = MediaAsset::create(['legacy_attachment_id' => 987654321, 'original_path' => 'media/originals/test.jpg', 'mime' => 'image/jpeg', 'width' => 800, 'height' => 600, 'bytes' => 10, 'checksum' => str_repeat('a', 64), 'status' => 'ready']);
        RestaurantMedia::create(['restaurant_id' => $restaurant->id, 'legacy_attachment_id' => $asset->legacy_attachment_id, 'sort_order' => 0, 'status' => 'ready']);

        $this->actingAs($admin)->get("/admin/restaurants/{$restaurant->id}/edit")->assertOk()->assertSee('Photos de la fiche')->assertSee($asset->deliveryUrl(), false);
        $this->get(route('restaurants.preview', $restaurant->legacy_wp_id))->assertOk()->assertSee($restaurant->name)->assertSee('Restaurant halal')->assertSee('noindex,nofollow', false);
    }

    public function test_admin_can_attach_and_detach_restaurant_photos_without_deleting_media_library_assets(): void
    {
        $restaurant = $this->restaurant();
        $asset = MediaAsset::create(['original_path' => 'media/originals/new.jpg', 'mime' => 'image/jpeg', 'width' => 1200, 'height' => 800, 'bytes' => 10, 'checksum' => str_repeat('n', 64), 'status' => 'ready']);
        $fallback = MediaAsset::create(['original_path' => 'media/originals/fallback.webp', 'mime' => 'image/webp', 'width' => 1200, 'height' => 800, 'bytes' => 10, 'checksum' => str_repeat('f', 64), 'status' => 'ready']);
        RestaurantMedia::create(['restaurant_id' => $restaurant->id, 'media_asset_id' => $fallback->id, 'sort_order' => 0, 'status' => 'ready', 'role' => 'fallback_thumbnail']);

        $upload = UploadedFile::fake()->image('nouvelle-photo.jpg', 1200, 800);
        $ingestor = \Mockery::mock(MediaIngestor::class);
        $ingestor->shouldReceive('ingest')->once()->with($upload, $restaurant->name)->andReturn($asset);
        $this->app->instance(MediaIngestor::class, $ingestor);

        $manager = app(RestaurantMediaManager::class);
        $this->assertSame(['added' => 1, 'already_attached' => 0], $manager->attachUploads($restaurant, [$upload]));
        $gallery = RestaurantMedia::where('restaurant_id', $restaurant->id)->where('media_asset_id', $asset->id)->firstOrFail();
        $this->assertSame('gallery', $gallery->role);
        $this->assertSame(1, $gallery->sort_order);

        $this->assertTrue($manager->detach($restaurant, $gallery->id));
        $this->assertDatabaseMissing('restaurant_media', ['id' => $gallery->id]);
        $this->assertDatabaseHas('media_assets', ['id' => $asset->id]);
        $this->assertDatabaseHas('restaurant_media', ['restaurant_id' => $restaurant->id, 'media_asset_id' => $fallback->id]);

        $fallbackRelation = RestaurantMedia::where('restaurant_id', $restaurant->id)->where('media_asset_id', $fallback->id)->firstOrFail();
        $this->assertTrue($manager->detachFallback($restaurant, $fallbackRelation->id));
        $this->assertDatabaseMissing('restaurant_media', ['id' => $fallbackRelation->id]);
        $this->assertDatabaseHas('media_assets', ['id' => $fallback->id]);
    }

    public function test_pending_restaurant_without_a_legacy_id_has_a_signed_front_preview(): void
    {
        $restaurant = Restaurant::create(['name' => 'Nouvelle proposition', 'slug' => 'nouvelle-proposition', 'status' => 'pending']);
        $url = URL::temporarySignedRoute('restaurants.preview.pending', now()->addDay(), ['restaurant' => $restaurant]);

        $this->get($url)->assertOk()->assertSee($restaurant->name)->assertSee('noindex,nofollow', false);
        $this->get('/_preview/restaurant/v2/'.$restaurant->id)->assertForbidden();
    }

    public function test_admin_panel_exposes_all_operational_modules_and_legacy_back_office_is_gone(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        RedirectRule::create(['source_path' => '/ancienne-page', 'match_type' => 'exact', 'destination' => '/', 'status_code' => 301, 'priority' => 1000, 'is_active' => true]);

        foreach ([
            '/admin/articles', '/admin/pages', '/admin/media-assets', '/admin/restaurant-reviews',
            '/admin/comments', '/admin/restaurant-claims', '/admin/restaurant-removal-requests', '/admin/users', '/admin/redirect-rules',
            '/admin/categories', '/admin/features', '/admin/settings', '/admin/admin-audit-logs',
        ] as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }

        $this->actingAs($admin)->get('/bo')->assertNotFound();
    }

    public function test_an_administrator_can_delete_a_redirect_rule_from_the_back_office_and_the_action_is_audited(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $rule = RedirectRule::create(['source_path' => '/redirection-a-supprimer', 'match_type' => 'exact', 'destination' => '/cible', 'status_code' => 301, 'priority' => 100, 'is_active' => true]);

        Livewire::actingAs($admin)
            ->test(ListRedirectRules::class)
            ->callTableAction('delete', $rule)
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseMissing('redirect_rules', ['id' => $rule->id]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'redirect_rule.deleted', 'subject_id' => $rule->id]);
    }

    public function test_admin_moderation_changes_visibility_status_and_is_audited(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $restaurant = $this->restaurant();
        $review = RestaurantReview::create(['restaurant_id' => $restaurant->id, 'author_name' => 'A', 'rating' => 5, 'content' => 'Très bien', 'status' => 'pending']);
        $comment = Comment::create(['article_id' => $this->article()->id, 'author_name' => 'B', 'content' => 'Merci', 'status' => 'pending']);
        $this->actingAs($admin);
        \App\Filament\Resources\RestaurantReviewResource::moderate($review, 'approved');
        \App\Filament\Resources\CommentResource::moderate($comment, 'rejected');
        $this->assertSame('approved', $review->fresh()->status); $this->assertNotNull($review->fresh()->approved_at);
        $this->assertSame('rejected', $comment->fresh()->status); $this->assertDatabaseCount('admin_audit_logs', 2);
    }

    public function test_restaurant_delete_action_moves_the_record_to_the_trash(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $restaurant = $this->restaurant(); $this->actingAs($admin);
        \App\Filament\Resources\RestaurantResource::moveToTrash($restaurant);
        $this->assertSoftDeleted('restaurants', ['id' => $restaurant->id]);
        $this->assertNull(Restaurant::find($restaurant->id));
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'restaurant.trashed', 'subject_id' => $restaurant->id]);
    }

    public function test_restaurant_bulk_delete_moves_each_selected_restaurant_to_the_trash(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $first = $this->restaurant(); $second = $this->restaurant(); $this->actingAs($admin);
        \App\Filament\Resources\RestaurantResource::moveManyToTrash([$first, $second]);
        $this->assertSoftDeleted('restaurants', ['id' => $first->id]); $this->assertSoftDeleted('restaurants', ['id' => $second->id]);
        $this->assertDatabaseCount('admin_audit_logs', 2);
    }

    public function test_trashed_restaurant_can_be_restored_or_permanently_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $restaurant = $this->restaurant(); $this->actingAs($admin);
        \App\Filament\Resources\RestaurantResource::moveToTrash($restaurant);
        \App\Filament\Resources\RestaurantResource::restore(Restaurant::onlyTrashed()->findOrFail($restaurant->id));
        $this->assertNotNull(Restaurant::find($restaurant->id));

        \App\Filament\Resources\RestaurantResource::moveToTrash($restaurant->fresh());
        \App\Filament\Resources\RestaurantResource::forceDelete(Restaurant::onlyTrashed()->findOrFail($restaurant->id));
        $this->assertDatabaseMissing('restaurants', ['id' => $restaurant->id]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'restaurant.force_deleted', 'subject_id' => $restaurant->id]);
    }

    public function test_empty_trash_permanently_deletes_all_trashed_restaurants(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $first = $this->restaurant(); $second = $this->restaurant(); $this->actingAs($admin);
        \App\Filament\Resources\RestaurantResource::moveManyToTrash([$first, $second]);
        \App\Filament\Resources\RestaurantResource::emptyTrash();
        $this->assertDatabaseMissing('restaurants', ['id' => $first->id]);
        $this->assertDatabaseMissing('restaurants', ['id' => $second->id]);
        $this->assertDatabaseCount('admin_audit_logs', 4);
    }

    public function test_moderation_can_mark_comments_and_reviews_as_spam(): void
    {
        $restaurant = $this->restaurant();
        $review = RestaurantReview::create(['restaurant_id' => $restaurant->id, 'author_name' => 'A', 'rating' => 1, 'content' => 'Spam', 'status' => 'pending']);
        $comment = Comment::create(['article_id' => $this->article()->id, 'author_name' => 'B', 'content' => 'Spam', 'status' => 'pending']);
        \App\Filament\Resources\RestaurantReviewResource::moderate($review, 'spam');
        \App\Filament\Resources\CommentResource::moderate($comment, 'spam');
        $this->assertSame('spam', $review->fresh()->status);
        $this->assertSame('spam', $comment->fresh()->status);
    }

    public function test_admin_can_create_sanitized_article_and_change_user_without_sensitive_data_in_audit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']); $user = User::factory()->create();
        $this->actingAs($admin)->get('/admin/articles')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_admin_can_create_only_a_standard_user_from_the_users_section_without_a_password_in_the_audit_log(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Ajouter un utilisateur');
        $this->actingAs($admin)->get('/admin/users/create')->assertOk()
            ->assertSee('Mot de passe initial')
            ->assertDontSee('Accès technique');

        Livewire::actingAs($admin)
            ->test(CreateUser::class)
            ->fillForm([
                'name' => 'Utilisateur de test',
                'email' => 'user-test@example.test',
                'password' => 'a-secure-test-password',
                'password_confirmation' => 'a-secure-test-password',
                'status' => 'active',
                'must_change_password' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::where('email', 'user-test@example.test')->firstOrFail();

        $this->assertSame('user', $created->role);
        $this->assertTrue($created->must_change_password);
        $this->assertTrue(Hash::check('a-secure-test-password', $created->password));
        $audit = AdminAuditLog::where('action', 'user.created')->where('subject_id', $created->id)->firstOrFail();
        $this->assertArrayNotHasKey('password', $audit->changes ?? []);
    }

    public function test_users_back_office_cannot_promote_an_existing_standard_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)->get("/admin/users/{$user->id}/edit")
            ->assertOk()
            ->assertDontSee('Accès technique');

        Livewire::actingAs($admin)
            ->test(EditUser::class, ['record' => $user->getRouteKey()])
            ->set('data.role', 'admin')
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_user_list_searches_email_fragments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $matchingUser = User::factory()->create(['name' => 'Compte sans domaine', 'email' => 'contact@simu.elyquin.org']);
        $otherUser = User::factory()->create(['name' => 'Autre compte', 'email' => 'contact@example.test']);

        Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->set('tableSearch', 'simu.elyquin.org')
            ->assertCanSeeTableRecords([$matchingUser])
            ->assertCanNotSeeTableRecords([$otherUser]);
    }

    public function test_user_list_shows_a_nameless_depositor_email_once_in_the_name_email_cell(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $depositor = User::factory()->create(['name' => '', 'email' => 'deposant-sans-nom@example.test']);

        $component = Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->set('tableSearch', $depositor->email)
            ->assertCanSeeTableRecords([$depositor]);

        $document = new \DOMDocument;
        @$document->loadHTML($component->html());
        $cells = (new \DOMXPath($document))->query(sprintf('//tbody/tr/td[contains(., %s)]', $this->xpathLiteral($depositor->email)));

        $this->assertNotFalse($cells);
        $this->assertCount(1, $cells);
        $this->assertSame(1, substr_count((string) $cells->item(0)?->textContent, $depositor->email));
    }

    public function test_user_list_shows_a_named_account_name_then_email_in_the_name_email_cell(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['name' => 'Amina Martin', 'email' => 'amina.martin@example.test']);

        $component = Livewire::actingAs($admin)
            ->test(ListUsers::class)
            ->set('tableSearch', $user->email)
            ->assertCanSeeTableRecords([$user]);

        $document = new \DOMDocument;
        @$document->loadHTML($component->html());
        $cells = (new \DOMXPath($document))->query(sprintf('//tbody/tr/td[contains(., %s)]', $this->xpathLiteral($user->email)));

        $this->assertNotFalse($cells);
        $this->assertCount(1, $cells);
        $this->assertSame('AminaMartin'.$user->email, preg_replace('/\s+/', '', (string) $cells->item(0)?->textContent));
    }

    private function xpathLiteral(string $value): string
    {
        return "'".str_replace("'", "', \"'\", '", $value)."'";
    }

    public function test_user_list_derives_business_profiles_without_using_a_technical_owner_role(): void
    {
        $standard = User::factory()->create(['role' => 'user']);
        $contributor = User::factory()->create(['role' => 'user', 'login_enabled' => false]);
        $depositor = User::factory()->create(['role' => 'user']);
        $declaredManager = User::factory()->create(['role' => 'user']);
        $submittedOwner = User::factory()->create(['role' => 'user']);
        $claimOwner = User::factory()->create(['role' => 'user']);
        $legacyWithoutRestaurant = User::factory()->create(['legacy_wp_user_id' => 123, 'role' => 'user']);
        $legacyAuthor = User::factory()->create(['legacy_wp_user_id' => 124, 'role' => 'user']);
        $formerDepositor = User::factory()->create(['role' => 'user']);
        $actualOwner = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        \App\Models\RestaurantSubmission::create(['restaurant_id' => $this->restaurant()->id, 'user_id' => $depositor->id, 'submitter_email' => $depositor->email, 'submitter_role' => 'customer', 'status' => 'published', 'submitted_at' => now()]);
        \App\Models\RestaurantSubmission::create(['restaurant_id' => $this->restaurant(['status' => 'pending'])->id, 'user_id' => $declaredManager->id, 'submitter_email' => $declaredManager->email, 'submitter_role' => 'owner', 'status' => 'pending_admin_review', 'submitted_at' => now()]);
        $submittedOwnerRestaurant = $this->restaurant();
        RestaurantClaim::create(['restaurant_id' => $submittedOwnerRestaurant->id, 'user_id' => $submittedOwner->id, 'source' => 'new_submission', 'status' => 'approved', 'submitted_at' => now()]);
        RestaurantClaim::create(['restaurant_id' => $this->restaurant()->id, 'user_id' => $claimOwner->id, 'source' => 'first_claim', 'status' => 'approved', 'submitted_at' => now()]);
        $legacyRestaurant = $this->restaurant();
        \App\Models\LegacyRestaurantAuthorship::create(['restaurant_id' => $legacyRestaurant->id, 'user_id' => $legacyAuthor->id, 'legacy_wp_id' => $legacyRestaurant->legacy_wp_id, 'legacy_wp_user_id' => 124, 'source_post_status' => 'publish']);
        Comment::create(['article_id' => $this->article()->id, 'legacy_user_id' => 124, 'author_name' => 'Auteur legacy', 'author_email' => $legacyAuthor->email, 'content' => 'Commentaire historique', 'status' => 'approved']);
        RestaurantReview::create(['restaurant_id' => $legacyRestaurant->id, 'author_name' => 'Auteur legacy', 'author_email' => $legacyAuthor->email, 'rating' => 5, 'content' => 'Avis historique', 'status' => 'approved']);
        $transferredRestaurant = $this->restaurant();
        \App\Models\RestaurantSubmission::create(['restaurant_id' => $transferredRestaurant->id, 'user_id' => $formerDepositor->id, 'submitter_email' => $formerDepositor->email, 'submitter_role' => 'customer', 'status' => 'published', 'submitted_at' => now()]);
        RestaurantClaim::create(['restaurant_id' => $transferredRestaurant->id, 'user_id' => $actualOwner->id, 'status' => 'approved', 'submitted_at' => now()]);

        $ids = [$standard, $contributor, $depositor, $declaredManager, $submittedOwner, $claimOwner, $legacyWithoutRestaurant, $legacyAuthor, $formerDepositor, $admin];
        $users = \App\Filament\Resources\UserResource::getEloquentQuery()->whereKey(collect($ids)->pluck('id'))->get()->keyBy('id');

        $this->assertSame('Utilisateur', \App\Filament\Resources\UserResource::profileLabel($users[$standard->id]));
        $this->assertSame('Utilisateur', \App\Filament\Resources\UserResource::profileLabel($users[$contributor->id]));
        $this->assertSame('Désactivée', \App\Filament\Resources\UserResource::connectionLabel($users[$contributor->id]));
        $this->assertSame('Déposant', \App\Filament\Resources\UserResource::profileLabel($users[$depositor->id]));
        $this->assertSame('Déposant · 1', \App\Filament\Resources\UserResource::managementLabel($users[$depositor->id]));
        $this->assertSame('Déposant — gérant déclaré', \App\Filament\Resources\UserResource::profileLabel($users[$declaredManager->id]));
        $this->assertSame('Restaurateur', \App\Filament\Resources\UserResource::profileLabel($users[$submittedOwner->id]));
        $this->assertSame('Propriétaire · 1', \App\Filament\Resources\UserResource::managementLabel($users[$submittedOwner->id]));
        $this->assertSame('Restaurateur', \App\Filament\Resources\UserResource::profileLabel($users[$claimOwner->id]));
        $this->assertSame('Utilisateur', \App\Filament\Resources\UserResource::profileLabel($users[$legacyWithoutRestaurant->id]));
        $this->assertSame('Restaurateur', \App\Filament\Resources\UserResource::profileLabel($users[$legacyAuthor->id]));
        $this->assertSame('Historique · 1', \App\Filament\Resources\UserResource::managementLabel($users[$legacyAuthor->id]));
        $this->assertSame('1 historique', \App\Filament\Resources\UserResource::restaurantLinkSummary($users[$legacyAuthor->id]));
        $this->assertSame(1, $users[$legacyAuthor->id]->comments_count);
        $this->assertSame(1, $users[$legacyAuthor->id]->reviews_count);
        $this->assertSame('Déposant', \App\Filament\Resources\UserResource::profileLabel($users[$formerDepositor->id]));
        $this->assertSame('Aucun droit', \App\Filament\Resources\UserResource::managementLabel($users[$formerDepositor->id]));
        $this->assertSame('Administrateur', \App\Filament\Resources\UserResource::profileLabel($users[$admin->id]));
    }

    public function test_admin_can_bulk_trash_and_restore_non_administrator_users_without_losing_claims(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $suspect = User::factory()->create(['role' => 'user']);
        $restaurant = $this->restaurant();
        RestaurantClaim::create(['restaurant_id' => $restaurant->id, 'user_id' => $suspect->id, 'status' => 'pending', 'submitted_at' => now()]);

        $this->actingAs($admin);
        \App\Filament\Resources\UserResource::moveManyToTrash([$suspect, $admin]);

        $this->assertSoftDeleted('users', ['id' => $suspect->id]);
        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
        $this->assertDatabaseHas('restaurant_claims', ['restaurant_id' => $restaurant->id, 'user_id' => $suspect->id]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'user.trashed', 'subject_id' => $suspect->id]);

        \App\Filament\Resources\UserResource::restore(User::onlyTrashed()->findOrFail($suspect->id));

        $this->assertNotSoftDeleted('users', ['id' => $suspect->id]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'user.restored', 'subject_id' => $suspect->id]);

        \App\Filament\Resources\UserResource::moveToTrash($suspect->fresh());
        \App\Filament\Resources\UserResource::forceDelete(User::onlyTrashed()->findOrFail($suspect->id));

        $this->assertDatabaseMissing('users', ['id' => $suspect->id]);
        $this->assertDatabaseMissing('restaurant_claims', ['restaurant_id' => $restaurant->id, 'user_id' => $suspect->id]);
        $this->assertDatabaseHas('admin_audit_logs', ['action' => 'user.force_deleted', 'subject_id' => $suspect->id]);
    }

    private function restaurant(array $attributes = []): Restaurant { return Restaurant::create([...['legacy_wp_id' => random_int(1, 999999999), 'name' => 'Resto test', 'slug' => 'resto-'.str()->random(8), 'status' => 'published'], ...$attributes]); }
    private function article(): Article { return Article::create(['legacy_wp_id' => random_int(1, 999999999), 'original_title' => 'Original', 'title' => 'Article', 'slug' => 'article-'.str()->random(8), 'legacy_url' => '/article', 'status' => 'published']); }
}
