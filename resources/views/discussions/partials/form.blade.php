<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <!-- Judul diskusi -->
    <div class="mt-4">
        <x-input-label for="title" :value="__('Judul')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $discussion->title ?? '')" required
            autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <!-- Isi diskusi -->
    <div class="mt-4">
        <x-input-label for="body" :value="__('Isi Diskusi')" />
        <textarea id="body" name="body" rows="5"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white">
            {{ old('body', $discussion->body ?? '') }}
        </textarea>
        <x-input-error :messages="$errors->get('body')" class="mt-2" />
    </div>

    <!-- link Gambar Diskusi -->
    <div class="mt-4">
        <x-input-label for="image_url" :value="__('URL Gambar (Opsional)')" />
        <x-text-input id="image_url" name="image_url" type="text" class="mt-1 block w-full" :value="old('image_url', $discussion->image_url ?? '')" />
        <x-input-error :messages="$errors->get('image_url')" class="mt-2" />
    </div>

    <!-- Tombol submit -->
    <div class="flex items-center justify-end mt-4">
        <x-primary-button>
            {{ $method === 'POST' ? __('Buat') : __('Update') }}
        </x-primary-button>
    </div>
</form>
