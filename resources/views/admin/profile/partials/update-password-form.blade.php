<section>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="fpb-7">
            <label for="description" class="eForm-label">{{ get_phrase('Current Password') }}</label>
            <x-text-input id="current_password" name="current_password" type="password" class="form-control eForm-control" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="fpb-7">
            <label for="description" class="eForm-label">{{ get_phrase('New Password') }}</label>
            <x-text-input id="password" name="password" type="password" class="form-control eForm-control" autocomplete="new-password" />
        </div>

        <div class="fpb-7">
            <label for="description" class="eForm-label">{{ get_phrase('Confirm Password') }}</label>
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="form-control eForm-control" autocomplete="new-password" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="btn-form mt-2">{{ get_phrase('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ get_phrase('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
