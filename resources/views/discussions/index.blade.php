<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Semua Diskusi
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                {{-- Flash message jika ada --}}
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Daftar diskusi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($discussions as $discussion)
                        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                            <img src="{{ $discussion->image_url ?? asset('gambar_diskusi.jpg') }}"
                                class="w-full h-40 object-cover rounded mb-3" alt="Gambar Diskusi">

                            <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-300">
                                {{ $discussion->title }}
                            </h3>

                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                <i class="bi bi-person-circle"></i> {{ $discussion->user->name ?? 'Anonim' }} ·
                                <i class="bi bi-clock"></i> {{ $discussion->created_at->diffForHumans() }}
                            </p>

                            <a href="{{ route('discussions.show', $discussion->id) }}"
                                class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                <i class="bi bi-box-arrow-in-right"></i> Lihat Diskusi
                            </a>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">Belum ada diskusi yang tersedia.</p>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-6 flex justify-center">
                    {{ $discussions->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>
