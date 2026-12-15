{{--
    Nova's copy of the livewire-modal manager. It keeps the package's events (modal-open, modal-preload,
    modal-close, modal-close-all), its stack of loaded components and its history, but leaves the overlay,
    scroll lock, focus trap and Escape to the ui-sdk dialog or drawer each modal renders (x-modal,
    x-modal.slide-over and x-modal.bare). A modal's dialog opens while its component is the active one.

    Closing takes a modal out of the history straight away, so its dialog animates closed, and drops its
    component once the dialog says it has finished closing (forgetModalById), so the animation isn't cut short.
--}}
<div
    x-data="{
        modalOpen: $wire.entangle('open', false),
        modalComponents: $wire.entangle('components', false),
        modalHistory: [],
        get modalActiveId() {
            return this.modalHistory.length ? this.modalHistory[this.modalHistory.length - 1] : null;
        },
        get modalLastComponent() {
            return this.modalComponents.length ? this.modalComponents[this.modalComponents.length - 1] : null;
        },
        areModalComponentsEqual(a, b) {
            return a.component === b.component && a.stack === b.stack &&
                JSON.stringify(a.props) === JSON.stringify(b.props) &&
                JSON.stringify(a.params) === JSON.stringify(b.params);
        },
        generateModalId() {
            return Math.random().toString(36).substring(2, 7);
        },
        makeModalComponent(event) {
            return {
                component: event.detail?.modal ?? event.modal ?? event.detail?.component ?? event.component ?? null,
                props: event.detail?.props ?? event.props ?? [],
                params: event.detail?.params ?? event.params ?? [],
                stack: event.detail?.stack ?? event.stack ?? this.$wire.stack,
            };
        },
        getPreloadedModalComponent(eventComponent) {
            if (
                eventComponent &&
                this.modalLastComponent &&
                this.modalLastComponent.preloaded &&
                this.areModalComponentsEqual(eventComponent, this.modalLastComponent)
            ) {
                return this.modalLastComponent;
            }

            return null;
        },
        onPreloadModal(event) {
            const eventComponent = this.makeModalComponent(event);

            if (this.getPreloadedModalComponent(eventComponent)) {
                return;
            }

            eventComponent.id = this.generateModalId();
            eventComponent.preloaded = true;

            this.modalComponents.push(eventComponent);

            this.$wire.$refresh();
        },
        onOpenModal(event) {
            const eventComponent = this.makeModalComponent(event);
            const preloadedComponent = this.getPreloadedModalComponent(eventComponent);

            if (preloadedComponent) {
                preloadedComponent.preloaded = false;
                this.modalHistory.push(preloadedComponent.id);
                this.modalOpen = true;

                return;
            }

            eventComponent.id = this.generateModalId();
            eventComponent.preloaded = false;

            this.modalComponents.push(eventComponent);
            this.modalHistory.push(eventComponent.id);

            this.modalOpen = true;
            this.$wire.$refresh();
        },
        closeModalById(id) {
            if (! this.modalHistory.includes(id)) {
                return;
            }

            this.modalHistory = this.modalHistory.filter((item) => item !== id);
            this.modalOpen = this.modalHistory.length > 0;

            // A modal whose dialog never reports closing, like one without a dialog, is dropped anyway
            setTimeout(() => this.forgetModalById(id), 1000);
        },
        forgetModalById(id) {
            if (this.modalHistory.includes(id) || ! this.modalComponents.some((item) => item.id === id)) {
                return;
            }

            this.modalComponents = this.modalComponents.filter((item) => item.id !== id);
            this.$wire.$refresh();
        },
        onCloseModal(event) {
            const eventComponent = this.makeModalComponent(event ?? {});

            if (eventComponent.component) {
                this.modalComponents
                    .filter((item) => item.component === eventComponent.component)
                    .forEach((item) => this.closeModalById(item.id));
            } else if (this.modalActiveId) {
                this.closeModalById(this.modalActiveId);
            }
        },
        onCloseAllModal() {
            [...this.modalHistory].forEach((id) => this.closeModalById(id));
        },
    }"
    x-on:modal-open.window="onOpenModal"
    x-on:modal-preload.window="onPreloadModal"
    x-on:modal-close.window="onCloseModal"
    x-on:modal-close-all.window="onCloseAllModal"
>
    @foreach ($components as ['id' => $id, 'component' => $component, 'props' => $props])
        <div
            x-data="{
                get modalId() { return '{{ $id }}'; },
                get isModalActive() { return modalActiveId === this.modalId; },
            }"
            class="contents"
            wire:key="{{ $this->getId() }}.modalComponents.{{ $id }}"
        >
            @livewire($component, $props, key("{$this->getId()}.modalComponents.{$id}.component"))
        </div>
    @endforeach

    @include('livewire-modal::directive')
</div>
