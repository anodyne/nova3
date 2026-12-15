<?php

declare(strict_types=1);

use Nova\Media\Livewire\AvatarEditor;
use Nova\Search\Livewire\GlobalSearch;
use Nova\Stories\Livewire\PostAuthorsEditor;
use Nova\Stories\Livewire\PostSummaryEditor;

use function Pest\Livewire\livewire;

uses()->group('foundation', 'modals');

describe('modal chrome', function () {
    it('renders a modal as a dialog named by its title', function () {
        livewire(AvatarEditor::class)
            ->assertOk()
            ->assertSeeHtml('<ui-dialog')
            ->assertSeeHtml('<ui-dialog-content')
            ->assertSeeHtml('<ui-dialog-title');
    });

    it('renders a slide over as a drawer from the trailing edge', function () {
        livewire(PostSummaryEditor::class, ['summary' => null])
            ->assertOk()
            ->assertSeeHtml('<ui-drawer')
            ->assertSeeHtml('side="end"')
            ->assertSeeHtml('<ui-drawer-title');
    });

    it('renders a chrome-less modal as a dialog with its own label', function () {
        livewire(GlobalSearch::class)
            ->assertOk()
            ->assertSeeHtml('<ui-dialog')
            ->assertSeeHtml('aria-label="Search"');
    });

    it('opens global search without a search term', function () {
        // The search driver rejects a null phrase, so an unsearched modal must
        // not reach the engine at all.
        livewire(GlobalSearch::class)
            ->assertOk()
            ->assertSet('search', null)
            ->assertViewHas('numberOfResults', 0);
    });

    it('applies the declared size to the overlay', function () {
        livewire(PostAuthorsEditor::class, ['characterAuthors' => [], 'userAuthors' => []])
            ->assertOk()
            ->assertSeeHtml('max-w-3xl');
    });

    it('applies the default size when none is declared', function () {
        livewire(AvatarEditor::class)
            ->assertOk()
            ->assertSeeHtml('max-w-lg');
    });

    it('renders a slide over full height so it spans the trailing edge', function () {
        livewire(PostSummaryEditor::class, ['summary' => null])
            ->assertOk()
            ->assertSeeHtml('h-dvh');
    });

    it('renders a close control that closes the dialog', function () {
        livewire(AvatarEditor::class)
            ->assertOk()
            ->assertSeeHtml('<ui-dialog-close>');
    });
});
