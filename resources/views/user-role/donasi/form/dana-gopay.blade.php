<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pet Shelter - Donasi</title>

    <!-- Tailwind output -->
    <link rel="stylesheet" href="../src/output.css" />

    <!-- Font Awesome -->
    <link
        rel="stylesheet" cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <style>
        /* tailwind fallback dari Laravel */
        /*! tailwindcss v4.0.7 */
        /* ... (style default panjangmu di sini) ... */
    </style>
    @endif
</head>

<body class="min-h-screen flex flex-col bg-[#F1F3E0]">

    <!-- MAIN CONTENT -->
    <main class="flex justify-center items-center grow px-4">
        <form
            action="{{ route('donasi.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center gap-5
           w-full max-w-[320px] md:max-w-[380px]">
            @csrf


            <!-- ICON -->
            <div class="text-[40px] text-[#778873]">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>

            <!-- TITLE -->
            <h2 class="text-[#556b4e] text-[22px] font-semibold text-center">
                Form Donasi
            </h2>

            <!-- INPUT NAMA -->
            <div class="w-full">
                <label for="nama" class="block text-sm font-medium text-[#556b4e] mb-1">
                    Nama Donatur
                </label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    placeholder="Masukkan Nama"
                    class="w-full p-2 rounded-lg border border-gray-300 focus:outline-none 
                           focus:ring-2 focus:ring-[#778873] text-gray-600"
                    required />
            </div>

            <!-- INFO REKENING -->
            <div class="text-center w-full bg-[#F1F3E0] rounded-lg py-3">
                <p class="text-[#778873] font-medium text-sm">Nomor Telepon</p>
                <p class="text-[#556b4e] font-bold text-[18px] tracking-wider">
                    08123456789
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    a.n. Pet Shelter Peduli Hewan
                </p>
            </div>

            <!-- INPUT FILE -->
            <div class="flex flex-col gap-2 w-full">
                <label
                    for="image_proof"
                    class="text-[#556b4e] font-semibold text-sm">
                    Upload Bukti Transfer
                </label>
                <input
                    id="bukti_transfer"
                    name="image_proof"
                    type="file"
                    class="block w-full text-sm text-gray-600
                           file:mr-4 file:py-2 file:px-4
                           file:rounded-lg file:border-0
                           file:text-sm file:font-semibold
                           file:bg-[#778873] file:text-white
                           hover:file:bg-[#647462] cursor-pointer"
                    required />
            </div>

            <!-- CHECKBOX ANONIM -->
            <div class="w-full">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                    <input
                        id="anonim"
                        name="anonimus"
                        type="checkbox"
                        class="accent-[#778873]" />
                    <span> Sembunyikan nama (donasi anonim) </span>
                </label>
            </div>

            <!-- SUBMIT BUTTON -->
            <button

                type="submit"
                class="bg-[#778873] hover:bg-[#647462] transition text-white w-full 
                       py-2 rounded-lg font-semibold cursor-pointer mt-2">
                Kirim Donasi
            </button>

            <a
                href="{{ route('home') }}"
                class="w-full text-center border border-[#778873] text-[#778873]
        hover:bg-[#778873] hover:text-white transition
        py-2 rounded-lg font-semibold cursor-pointer mt-1 block">
                Ga jadi
            </a>


        </form>
    </main>
</body>

</html>