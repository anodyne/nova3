<x-modal :size-class="$this->sizeClass()" :icon="$isReplying ? Tabler::MessageReply : Tabler::Message" :title="$isReplying ? 'Reply' : 'New message'">
    <x-form action="">
        <x-fieldset>
            <x-fieldset.group>
                @if (! $isReplying)
                    <x-field>
                        <x-field.label>To</x-field.label>

                        <x-select name="to" wire:model.live="recipients" multiple placeholder="Choose recipients">
                            @foreach ($users as $user)
                                <x-select.item value="{{ $user->id }}">{{ $user->name }}</x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>
                @endif

                <x-field>
                    <x-field.label>Subject</x-field.label>

                    @if ($isReplying)
                        <x-text>{{ $subject }}</x-text>
                    @else
                        <x-field.input name="subject" wire:model.live.debounce.500ms="subject" />
                    @endif
                </x-field>

                <x-field name="message" error="content">
                    <x-field.label>Message</x-field.label>
                    <x-input.textarea rows="7" wire:model.live.debounce.500ms="content" />
                </x-field>
            </x-fieldset.group>
        </x-fieldset>
    </x-form>

    <x-slot name="footer">
        @if ($isReplying)
            <x-button type="button" wire:click="reply" variant="primary">Reply</x-button>
        @else
            <x-button type="button" wire:click="submit" variant="primary">Submit</x-button>
        @endif

        <x-button type="button" wire:click="close" variant="ghost">Cancel</x-button>
    </x-slot>
</x-modal>
