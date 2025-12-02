<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pet Shelter - Events</title>
    <link rel="stylesheet" href="../src/output.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    {{-- fallback tailwind inline yang tadi --}}
    <style>
        /* ... (biarkan isi <style> panjang kamu yang tadi, jangan dihapus) ... */
    </style>
    @endif
</head>

<body>
    {{-- NAVBAR --}}
    <nav class="bg-[#778873] grid grid-cols-3 items-center p-2">
        <div>
            <h1 class="text-[25px] font-bold text-[#F1F3E0] ml-10">Pet Shelter</h1>
        </div>

        <div class="flex justify-center gap-5">
            <a href="{{ route('home') }}" class="text-[#F1F3E0] hover:underline hover:text-[#D2DCB6]">Home</a>
            <a href="{{ route('donasi') }}" class="text-[#F1F3E0] hover:underline hover:text-[#D2DCB6]">Donasi</a>
            <a href="{{ route('event') }}" class="text-[#D2DCB6]">Events</a>
            <a href="{{ route('blog') }}" class="text-[#F1F3E0] hover:underline hover:text-[#D2DCB6]">Blogs</a>
        </div>

        <div class="flex justify-end mr-10">
            <a href="">
                <img
                    src="img/unduhan (10).jpeg"
                    alt="Profile"
                    class="w-[40px] h-[40px] rounded-full border-2 border-[#F1F3E0] object-cover cursor-pointer hover:scale-105 transition" />
            </a>
        </div>
    </nav>
    {{-- END NAV --}}

    {{-- HERO --}}
    <section class="bg-[#778873] h-[532px] pt-[150px]">
        <h1 class="text-center text-white text-[50px] font-bold">
            IKUTI KEGIATAN SERU PET SHELTER!!
        </h1>
        <p class="text-center text-[18px] text-[#D2DCB6]">
            Langsung scrol ke bawah ajah, dan ikutin keseruannya
        </p>
    </section>
    {{-- END HERO --}}

    {{-- GALERY STATIC (biarin dulu statis) --}}
    <h1 class="text-[#778873] mt-5 text-center text-[30px] font-bold mb-5">Galery of Event</h1>

    <div class="relative w-[900px] overflow-hidden mx-auto">
        <div id="carousel" class="flex transition-all duration-500">
            <img src="img/1.jpg" alt="" class="w-[300px] h-[300px] object-cover" />
            <img src="img/2.jpg" alt="" class="w-[300px] h-[300px] object-cover" />
            <img src="img/3.jpg" alt="" class="w-[300px] h-[300px] object-cover" />
            <img src="img/4.jpg" alt="" class="w-[300px] h-[300px] object-cover" />
            <img src="img/5.jpg" alt="" class="w-[300px] h-[300px] object-cover" />
            {{-- ... foto lain kalau mau --}}
        </div>

        <button id="prev" class="absolute top-1/2 left-2 -translate-y-1/2 bg-[#778873] text-white px-2 rounded">‹</button>
        <button id="next" class="absolute top-1/2 right-2 -translate-y-1/2 bg-[#778873] text-white px-2 rounded">›</button>
    </div>

    <script>
        const carousel = document.getElementById("carousel");
        const slideWidth = 300;
        const visibleSlides = 3;
        const totalSlides = carousel.children.length;
        let index = 0;

        function updateCarousel() {
            carousel.style.transform = `translateX(-${index * slideWidth}px)`;
        }

        document.getElementById("next").onclick = () => {
            index++;
            if (index > totalSlides - visibleSlides) index = 0;
            updateCarousel();
        };

        document.getElementById("prev").onclick = () => {
            index--;
            if (index < 0) index = totalSlides - visibleSlides;
            updateCarousel();
        };
    </script>

    {{-- EVENT LIST DARI DATABASE --}}
    <section class="mt-10">
        <div class="flex items-center justify-between px-[100px]">
            <h1 class="text-center text-[#778873] text-[30px] font-bold">Event</h1>

            {{-- tombol buat admin nambah event/postingan --}}
            @auth
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('posts.create') }}"
                class="bg-[#778873] text-[#F1F3E0] px-4 py-2 rounded-lg text-sm font-semibold hover:bg-[#667563] transition">
                + Tambah Event
            </a>
            @endif
            @endauth
        </div>

        <p class="text-lg font-semibold flex items-center gap-1 text-[#A1BC98] ml-[100px] mt-[50px]">
            Upcoming
            <span class="flex ml-1 space-x-1">
                <span class="dot text-[#A1BC98]">.</span>
                <span class="dot text-[#A1BC98]">.</span>
                <span class="dot text-[#A1BC98]">.</span>
            </span>
        </p>

        {{-- LIST EVENT DINAMIS --}}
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
                            {{-- judul sederhana: dari awal caption atau nama user --}}
                            Event by {{ $post->user->name ?? 'Admin' }}
                        </h1>

                        <p class="tracking-[1px] text-[#778873] text-sm">
                            Diposting {{ $post->created_at->diffForHumans() }}
                        </p>

                        <p class="text-[#778873]">
                            {{ $post->caption }}
                        </p>

                        {{-- tombol edit/hapus hanya muncul untuk admin yang buat postingan --}}
                        @auth
                        @if (auth()->user()->role === 'admin' && auth()->id() === $post->user_id)
                        <div class="flex gap-3 mt-3">
                            <a href="{{ route('posts.edit', $post) }}"
                                class="px-3 py-1 rounded bg-blue-500 text-white text-sm hover:bg-blue-600 transition">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $post) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin mau hapus event ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 rounded bg-red-500 text-white text-sm hover:bg-red-600 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                        @endif
                        @endauth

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

</body>

</html>