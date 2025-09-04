<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Detail Review') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body space-y-4">
                                
                                {{-- Nama User --}}
                                {{-- <p><strong>Nama User:</strong> {{ $item->user->name }}</p> --}}
                                
                                {{-- Produk --}}
                                {{-- <p><strong>Produk:</strong> {{ optional($item->product)->name }}</p> --}}
                                
                                {{-- Rating dengan Bintang --}}
                                <p><strong>Rating:</strong>
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $item->rating)
                                            ⭐
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                    ({{ $item->rating }} / 5)
                                </p>

                                {{-- Review --}}
                                <div>
                                    <x-input-label for="description_review" :value="__('Description Review')" />
                                    <textarea id="description_review" cols="30" rows="10"
                                        class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"
                                        readonly>{{ $item->description_review }}</textarea>
                                </div>

                                {{-- Tombol Kembali --}}
                                <div class="mt-3">
                                    <a href="{{ route('reviews') }}"
                                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                        {{ __('Kembali') }}
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
