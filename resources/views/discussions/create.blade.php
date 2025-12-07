<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Buat Diskusi Baru') }}
        </h2>


        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        {{-- Tarik partial form --}}
                        @include('discussions.partials.form', [
                            'action' => route('admin.discussions.store'),
                            'method' => 'POST',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
