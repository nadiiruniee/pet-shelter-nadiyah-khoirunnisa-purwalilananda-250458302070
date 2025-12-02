<section class="mt-10">
    <div class="flex items-center justify-between px-[100px]">
        <h1 class="text-center text-[#778873] text-[30px] font-bold">Event</h1>
    </div>

    <p class="text-lg font-semibold flex items-center gap-1 text-[#A1BC98] ml-[100px] mt-[50px]">
        Upcoming
        <span class="flex ml-1 space-x-1">
            <span class="dot text-[#A1BC98]">.</span>
            <span class="dot text-[#A1BC98]">.</span>
            <span class="dot text-[#A1BC98]">.</span>
        </span>
    </p>

    <div class="mt-[50px]">
        @forelse ($posts as $post)
        <div>
            <hr>
            <div class="flex gap-5 px-[100px] py-[100px]">
                {{-- TANGGAL --}}
                <div class="w-[60px] mt-[50px]">
                    <p class="text-[30px] text-center text-[#778873] font-bold">
                        {{ $post->created_at->format('M') }}
                    </p>
                    <hr class="w-2 mx-auto border-[#778873]" />
                    <p class="text-[50px] text-center text-[#778873] font-bold">
                        {{ $post->created_at->format('d') }}
                    </p>
                </div>

                {{-- GAMBAR --}}
                <div>
                    @if ($post->image_path)
                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="Event image"
                        class="w-[500px] h-[300px] object-cover rounded-lg">
                    @else
                    <div
                        class="w-[500px] h-[300px] bg-[#D2DCB6] flex items-center justify-center rounded-lg text-[#778873]">
                        Tidak ada gambar
                    </div>
                    @endif
                </div>

                {{-- ISI EVENT --}}
                <div class="flex flex-col gap-2">
                    <h1 class="text-[#778873] text-[25px] font-bold">
                        Event by {{ $post->user->name ?? 'Admin' }}
                    </h1>

                    <p class="tracking-[1px] text-[#778873] text-sm">
                        Diposting {{ $post->created_at->diffForHumans() }}
                    </p>

                    <p class="text-[#778873]">
                        {{ $post->caption }}
                    </p>

                    <hr class="mt-4">
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-[#778873] mt-10">
            Belum ada event yang diposting.
        </p>
        @endforelse
    </div>
</section>