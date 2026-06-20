<x-app-layout>
    <div class="container-x max-w-3xl space-y-6">
        <h1 class="text-2xl font-extrabold">Профиль</h1>

        <div class="card p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="card p-6">
            @include('profile.partials.update-password-form')
        </div>
        <div class="card p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
