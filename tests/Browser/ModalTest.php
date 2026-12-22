<?php

declare(strict_types=1);

use Nova\Foundation\Nova;

uses()->group('browser', 'modals');

test('modals open as labelled dialogs and close with Escape', function () {
    signIn();

    $page = visit(route('admin.dashboard'));

    $page->click('Search')
        ->assertVisible('[data-slot=dialog-content][role=dialog][aria-label=Search]')
        ->keys('[data-slot=dialog-content]', 'Escape')
        ->assertMissing('[data-slot=dialog-content]')
        ->assertNoJavaScriptErrors();
});

test('slide-overs open as dialogs and close with Escape or their close button', function () {
    signIn(permissions: 'system.overview');

    $page = visit(route('admin.system-overview'));

    $page->click('Nova '.Nova::filesVersion())
        ->assertSee('Version history')
        ->assertAttribute('[data-slot=drawer-content][data-open]', 'role', 'dialog')
        ->keys('[data-slot=drawer-content][data-open]', 'Escape')
        ->assertDontSee('Version history');

    $page->click('Edit')
        ->assertSee('Environment settings')
        ->click('[data-slot=drawer-content][data-open] [aria-label=Close]')
        ->assertDontSee('Environment settings')
        ->assertNoJavaScriptErrors();
});
