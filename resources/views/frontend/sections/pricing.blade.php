<section id="harga" style="padding:80px 20px; background:#ffffff">

    {{-- HEADER --}}
    <header style="text-align:center; max-width:760px; margin:0 auto 40px">
        <h2 style="font-size:28px; font-weight:800;">
            <i class="fa-solid fa-tags" aria-hidden="true"></i>
            Daftar Harga Sablon DTF
        </h2>

        <p style="color:#6b7280; margin-top:10px; font-size:16px;">
            Harga sablon DTF berdasarkan ukuran area cetak.
            Lihat brosur resmi dan tabel harga di bawah.
        </p>
    </header>

    {{-- BROSUR (TENGAH) --}}
    @if($pricingSetting?->brochure_image)
        <div style="display:flex; justify-content:center; margin-bottom:40px">
            <figure style="text-align:center">
                <img
                    src="{{ asset($pricingSetting->brochure_image) }}"
                    alt="Brosur harga sablon DTF WW Sablon Digital"
                    loading="lazy"
                    onclick="openPricingBrosur('{{ asset($pricingSetting->brochure_image) }}')"
                    style="
                        width:100%;
                        max-width:360px;
                        border-radius:16px;
                        cursor:pointer;
                        box-shadow:0 15px 35px rgba(0,0,0,.18)
                    "
                >
                <figcaption style="margin-top:10px; font-size:14px; color:#6b7280">
                    <i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i>
                    Klik brosur untuk memperbesar
                </figcaption>
            </figure>
        </div>
    @endif

    {{-- TABLE HARGA (DI BAWAH BROSUR) --}}
    <div style="overflow-x:auto">
        <table
            style="
                max-width:620px;
                margin:0 auto;
                width:100%;
                border-collapse:collapse;
                background:#ffffff;
                border-radius:14px;
                overflow:hidden;
                box-shadow:0 10px 30px rgba(0,0,0,.08)
            "
        >
            <thead>
                <tr style="background:#f1f5f9">
                    <th style="padding:14px; text-align:left;">
                        <i class="fa-solid fa-ruler-combined" aria-hidden="true"></i>
                        Ukuran Cetak
                    </th>
                    <th style="padding:14px; text-align:right;">
                        <i class="fa-solid fa-rupiah-sign" aria-hidden="true"></i>
                        Harga
                    </th>
                </tr>
            </thead>

            <tbody>
                @foreach($prices as $p)
                    <tr style="border-top:1px solid #e5e7eb">
                        <td style="padding:14px; font-weight:500;">
                            {{ $p->size }}
                        </td>
                        <td style="padding:14px; text-align:right; font-weight:700;">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</section>

{{-- MODAL BROSUR --}}
<dialog id="pricingBrosurModal"
        style="border:none; border-radius:16px; width:90%; max-width:500px; padding:0">
    <img id="pricingBrosurImg" style="width:100%; border-radius:16px">
</dialog>

<script>
function openPricingBrosur(src) {
    const modal = document.getElementById('pricingBrosurModal')
    const img = document.getElementById('pricingBrosurImg')
    img.src = src
    modal.showModal()
    modal.onclick = () => modal.close()
}
</script>
