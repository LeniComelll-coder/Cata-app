<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Diskusi
        </h2>


        <div class="py-12">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                    {{-- Form edit diskusi, kirim ke route update --}}
                    @include('discussions.partials.form', [
                        'action' => route('.discussions.update', $discussion),
                        'method' => 'PUT',
                        'discussion' => $discussion,
                    ])
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
