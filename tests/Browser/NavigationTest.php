<?php

declare(strict_types=1);

uses()->group('browser', 'navigation');

test('the navigation opens in a drawer on small screens', function () {
    signIn();

    $page = visit(route('admin.dashboard'))->on()->mobile();

    $page->assertMissing('[data-slot=drawer-content][data-open]')
        ->click('Open navigation')
        ->assertVisible('[data-slot=drawer-content][role=dialog]')
        ->assertSeeIn('[data-slot=drawer-content]', 'Dashboard')
        ->keys('[data-slot=drawer-content]', 'Escape')
        ->assertMissing('[data-slot=drawer-content][data-open]');

    $page->click('Open navigation')
        ->click('[data-slot=drawer-content] [data-tour=dashboard-search]')
        ->assertMissing('[data-slot=drawer-content][data-open]')
        ->assertVisible('[data-slot=dialog-content][aria-label=Search]')
        ->assertNoJavaScriptErrors();
});

test('the sidebar sits beside the page on large screens', function () {
    signIn();

    visit(route('admin.dashboard'))
        ->on()->desktop()
        ->assertDontSee('Open navigation')
        ->assertSee('Dashboard')
        ->assertNoJavaScriptErrors();
});
