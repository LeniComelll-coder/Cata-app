<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>


        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-4 text-green-600 font-semibold">
                        {{ session('success') }}
                    </div>
                @endif
                @auth
                    <h2 class="text-xl font-bold mb-6 text-gray-900 dark:text-gray-100">
                        <i class="bi bi-person-badge"></i> Halo, {{ Auth::user()->name }}
                    </h2>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.discussions.create') }}"
                            class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 mb-6">
                            <i class="bi bi-plus-circle"></i> Buat Diskusi Baru
                        </a>


                        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow mb-6">
                            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-2">
                                <i class="bi bi-bar-chart-line-fill"></i> Statistik
                            </h3>
                            <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                                <li><i class="bi bi-people-fill"></i> Total Pengguna:
                                    {{ $adminDashboardData['totalUsers'] }}
                                </li>
                                <li><i class="bi bi-chat-left-text-fill"></i> Total Diskusi:
                                    {{ $adminDashboardData['totalDiscussions'] }}</li>
                                <li><i class="bi bi-exclamation-triangle-fill"></i> Laporan Pending:
                                    {{ $adminDashboardData['pendingReports'] }}</li>
                            </ul>
                        </div>
                    @endif

                    {{-- Diskusi Terbaru --}}
                    @if (@isset($latestDiscussions))
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                            <i class="bi bi-pin-angle-fill"></i> Diskusi Terbaru
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                            @forelse ($latestDiscussions as $discussion)
                                @php
                                    $image = $discussion->image_url ?: asset('gambar_diskusi.jpg');
                                @endphp
                                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                                    @if ($discussion->image_url)
                                        <img src="{{ $discussion->image_url }}"
                                            class="w-full h-40 object-cover rounded mb-3" alt="Gambar Diskusi">
                                    @else
                                        <img src="{{ asset('gambar_diskusi.jpg') }}"
                                            class="w-full h-40 object-cover rounded mb-3" alt="Gambar Default">
                                    @endif
                                    <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-300">
                                        {{ $discussion->title }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                        <i class="bi bi-person-circle"></i> {{ $discussion->user->name }} ·
                                        <i class="bi bi-clock"></i> {{ $discussion->created_at->diffForHumans() }}
                                    </p>
                                    <a href="{{ route('discussions.show', $discussion->id) }}"
                                        class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                        <i class="bi bi-box-arrow-in-right"></i> Join Diskusi
                                    </a>
                                </div>
                            @empty
                                <p class="text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-info-circle"></i> Belum ada diskusi terbaru.
                                </p>
                            @endforelse
                        </div>
                    @endif


                    {{-- Semua Diskusi --}}
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">📚 Semua Diskusi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($discussions as $discussion)
                            @php
                                $joined = $discussion->comments->where('user_id', Auth::id())->count() > 0;
                                $image = $discussion->image_url ?: asset('gambar_diskusi.jpg');
                            @endphp

                            <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                                @if ($discussion->image_url)
                                    <img src="{{ $discussion->image_url }}" class="w-full h-40 object-cover rounded mb-3"
                                        alt="Gambar Diskusi">
                                @else
                                    <img src="{{ asset('gambar_diskusi.jpg') }}"
                                        class="w-full h-40 object-cover rounded mb-3" alt="Gambar Default">
                                @endif
                                <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-300">
                                    {{ $discussion->title }}
                                </h3>

                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                    <i class="bi bi-person-circle"></i> {{ $discussion->user->name }} ·
                                    <i class="bi bi-clock"></i> {{ $discussion->created_at->diffForHumans() }}
                                </p>

                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                    <i class="bi bi-chat-dots"></i> {{ $discussion->comments->count() }} komentar
                                </p>

                                @if ($joined)
                                    <span class="text-success text-sm"><i class="bi bi-check-circle-fill"></i> Sudah
                                        Bergabung</span>
                                @endif

                                <a href="{{ route('discussions.show', $discussion->id) }}"
                                    class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                    <i class="bi bi-box-arrow-in-right"></i> Join Diskusi
                                </a>

                                @if (Auth::user()->role === 'admin')
                                    <div class="flex gap-2 mt-3">
                                        <a href="{{ route('admin.discussions.edit', $discussion->id) }}"
                                            class="text-warning text-sm hover:underline">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.discussions.destroy', $discussion->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin mau hapus diskusi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-danger text-sm hover:underline">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400">Belum ada diskusi nih.</p>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6 flex justify-center">
                        {{ $discussions->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <p class="text-red-500">Login dulu yaa </p>
                @endauth
            </div>
        </div>
    </x-slot>
</x-app-layout>
