<!-- MODAL -->
<div id="gopay" class="fixed inset-0 bg-black bg-opacity-10 hidden items-center justify-center">
    <section class="flex grow justify-center items-center p-6">
        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center gap-5 w-[350px]">
            <!-- ICON -->
            <div class="text-[40px] text-[#778873]">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>

            <!-- Title -->
            <h3 class="text-[#778873] text-[22px] font-semibold">Gopay</h3>

            <!-- List -->
            <ol class="list-decimal text-[#A1BC98] space-y-1">
                <li>Masukan Nama</li>
                <li>Transfer ke nomor yang tersedia</li>
                <li>Upload bukti transfer</li>
                <li>Klik tombol "Kirim Donasi"</li>
                <li>Tunggu konfirmasi dari admin</li>
            </ol>

            <!-- Buttons -->
            <div class="flex flex-col w-full gap-3 mt-3">
                <!-- tombol lanjut (ganti href sesuai kebutuhanmu) -->
                <a
                    href="{{ route('formdana-gopay') }}"
                    class="bg-[#778873] hover:bg-[#647462] transition text-white w-full py-2 rounded-lg font-semibold text-center">
                    Lanjut
                </a>

                <!-- tombol tutup (panggil fungsi close modal) -->
                <button
                    type="button"
                    onclick="closeGopay()"
                    class="border border-[#778873] text-[#778873] hover:bg-[#f3f6f1] transition w-full py-2 rounded-lg font-semibold text-center">
                    Tutup
                </button>
            </div>
        </div>
    </section>

</div>

<!-- SCRIPT -->
<script>
    function openGopay() {
        const modal = document.getElementById("gopay");
        modal.classList.remove("hidden");
        modal.classList.add("flex"); // biar items-center & justify-center kepake
    }

    function closeGopay() {
        const modal = document.getElementById("gopay");
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }

    // Tutup kalau klik area gelap di luar card
    window.addEventListener("click", function(e) {
        const modal = document.getElementById("gopay");
        if (e.target === modal) {
            closeGopay();
        }
    });
</script>