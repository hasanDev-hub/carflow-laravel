<section>
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="row">
            <div class="col-sm-6">
                <div class="fpb-7">
                    <x-input-label for="name" class="eForm-label" :value="__('Name')" />
                    <label for="name" class="eForm-label">{{ get_phrase('Name') }}</label>
                    <x-text-input id="name" name="name" type="text" class="form-control eForm-control" :value="old('name', $user->name)" autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>
        
                <div class="fpb-7">
                    <label for="email" class="eForm-label">{{ get_phrase('Email') }}</label>
                    <x-text-input id="email" name="email" type="email" class="form-control eForm-control" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
        
                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div>
                            <p class="text-sm mt-2 text-gray-800">
                                {{ __('Your email address is unverified.') }}
        
                                <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ __('Click here to re-send the verification email.') }}
                                </button>
                            </p>
        
                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-sm text-green-600">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="formFile" class="eForm-label"> {{get_phrase('Profile Image')}} </label>
                    <input class="form-control eForm-control-file" name="image" type="file" id="formFile">
                </div>
        
        
                <div class="flex items-center gap-4">
                    <x-primary-button class="btn-form mt-2" >{{ get_phrase('Save') }}</x-primary-button>
                </div>
            </div>
            <div class="col-sm-6">
                <img src="{{get_image('storage/profile/'.user('image'))}}" width="250" height="250" alt="">
            </div>
        </div>

    </form>
</section>
