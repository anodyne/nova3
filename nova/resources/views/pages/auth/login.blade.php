<x-auth-layout page-header="Sign in to your account">
    <flux:card size="lg">
        <flux:card.body>
            <x-form :action="route('login')">
                <x-fieldset>
                    <x-fieldset.group>
                        <x-field error="email">
                            <x-field.label>Email</x-field.label>
                            <x-input.email
                                name="email"
                                :value="old('email')"
                                placeholder="john@example.com"
                                autocomplete="email"
                            />
                        </x-field>

                        <x-field error="password">
                            <x-field.label>Password</x-field.label>
                            <x-input.password name="password" placeholder="Your password" />
                        </x-field>

                        <x-field data-variant="inline">
                            <x-switch name="remember" />
                            <x-field.label>Remember me</x-field.label>
                        </x-field>
                    </x-fieldset.group>
                </x-fieldset>

                <x-fieldset>
                    <x-fieldset.group>
                        <x-button type="submit" class="w-full" variant="primary">Sign in</x-button>
                    </x-fieldset.group>
                </x-fieldset>
            </x-form>
        </flux:card.body>

        <flux:card.footer>
            <x-button :href="route('password.request')" variant="subtle" inset="top">
                Forgot your password?
            </x-button>
        </flux:card.footer>
    </flux:card>
</x-auth-layout>
