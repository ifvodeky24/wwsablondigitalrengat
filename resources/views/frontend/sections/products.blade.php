<style>
  dialog {
    margin: auto;
    border: none;
    border-radius: 16px;
    width: 90%;
    max-width: 480px;
    padding: 0;
  }

  dialog::backdrop {
    background: rgba(0,0,0,.55);
  }
</style>

<section id="produk" style="padding:80px 20px;background:#f8fafc">
  <div style="max-width:1200px;margin:auto">

    {{-- TITLE --}}
    <h2 style="text-align:center;font-size:28px;font-weight:bold;margin-bottom:40px">
      <i class="fa-solid fa-shirt" aria-hidden="true"></i>
      Produk Kami
    </h2>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px">

@foreach ($products as $product)
@php
  $productData = [];

  foreach ($product->colors as $c) {
    $sizes = [];

    foreach ($c->sizes as $s) {
      $sizes[$s->size] = [
        'stock' => $s->stock,
        'price' => $s->price,
        'measurements' => $s->measurements->map(fn($m) => [
          'name'  => $m->measurementType->name,
          'value' => $m->value,
          'unit'  => $m->measurementType->unit
        ])->values()
      ];
    }

    $productData[$c->color] = [
      'image' => $c->images->first()->image ?? '/no-image.png',
      'sizes' => $sizes
    ];
  }
@endphp

<div
  class="product-card"
  data-product='@json($productData)'
  style="
    background:white;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 10px 20px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    height:100%;
  "
>

  {{-- IMAGE --}}
  <img class="product-image"
       src="{{ collect($productData)->first()['image'] ?? '/no-image.png' }}"
       alt="Produk sablon {{ $product->name }}"
       loading="lazy"
       style="width:100%;height:220px;object-fit:cover">

  {{-- CONTENT --}}
  <div style="padding:16px;display:flex;flex-direction:column;flex:1">

    <h3 style="font-size:18px;font-weight:bold">
      {{ $product->name }}
    </h3>

    <p style="font-size:14px;color:#64748b;margin-bottom:10px">
      {{ $product->description }}
    </p>

    {{-- WARNA --}}
    <select class="color-select" style="width:100%;padding:8px;margin-bottom:8px">
      @foreach ($productData as $color => $v)
        <option value="{{ $color }}">{{ $color }}</option>
      @endforeach
    </select>

    {{-- SIZE --}}
    <select class="size-select" style="width:100%;padding:8px;margin-bottom:10px"></select>

    {{-- STOCK & PRICE --}}
    <div style="font-size:14px;margin-bottom:12px">
      <i class="fa-solid fa-box" aria-hidden="true"></i>
      Stock: <b class="stock-text">0</b><br>

      <i class="fa-solid fa-tag" aria-hidden="true"></i>
      Harga: <b class="price-text">Rp 0</b>
    </div>

    {{-- BUTTONS --}}
    <div style="display:flex;gap:8px;margin-top:auto">

      <button class="detail-btn"
        style="
          flex:1;
          padding:10px;
          border-radius:10px;
          border:1px solid #2563eb;
          background:white;
          color:#2563eb;
          cursor:pointer;
          display:flex;
          align-items:center;
          justify-content:center;
          gap:6px
        ">
        <i class="fa-solid fa-ruler-combined" aria-hidden="true"></i>
        <span>Detail</span>
      </button>

      <a class="wa-btn"
         target="_blank"
         style="
           flex:1;
           padding:10px;
           border-radius:10px;
           background:#16a34a;
           color:white;
           text-decoration:none;
           display:flex;
           align-items:center;
           justify-content:center;
           gap:6px
         ">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        <span>Pesan</span>
      </a>
    </div>
  </div>

  {{-- MODAL DETAIL --}}
  <dialog class="detail-modal">
    <div style="padding:20px">

      <h3 style="font-weight:bold;margin-bottom:12px">
        <i class="fa-solid fa-list-ul" aria-hidden="true"></i>
        Detail Ukuran
      </h3>

      <ul class="measurement-list"
          style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:14px">
      </ul>

      <button onclick="this.closest('dialog').close()"
              style="
                margin-top:20px;
                width:100%;
                padding:10px;
                border-radius:10px;
                background:#0f172a;
                color:white;
                border:none;
                cursor:pointer;
                display:flex;
                align-items:center;
                justify-content:center;
                gap:6px
              ">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        Tutup
      </button>
    </div>
  </dialog>

</div>
@endforeach

    </div>
  </div>
</section>

<script>
document.querySelectorAll('.product-card').forEach(card => {
  const data = JSON.parse(card.dataset.product)

  const colorSel = card.querySelector('.color-select')
  const sizeSel  = card.querySelector('.size-select')
  const img      = card.querySelector('.product-image')
  const stockTxt = card.querySelector('.stock-text')
  const priceTxt = card.querySelector('.price-text')
  const modal    = card.querySelector('.detail-modal')
  const list     = card.querySelector('.measurement-list')
  const waBtn    = card.querySelector('.wa-btn')

  // Ambil nomor WhatsApp dari Blade (settings)
  const whatsappNumber = @json($settings['whatsapp'] ?? '6281293177984');
  const productName = card.querySelector('h3').textContent.trim(); // nama produk

  function loadSizes() {
    sizeSel.innerHTML = ''
    const sizes = data[colorSel.value].sizes

    Object.keys(sizes).forEach(sz => {
      sizeSel.innerHTML += `<option value="${sz}">${sz}</option>`
    })

    updateInfo()
  }

  function updateInfo() {
    const info = data[colorSel.value].sizes[sizeSel.value]

    img.src = data[colorSel.value].image
    stockTxt.textContent = info.stock
    priceTxt.textContent = 'Rp ' + Number(info.price).toLocaleString('id-ID')

    list.innerHTML = ''
    info.measurements.forEach(m => {
      list.innerHTML += `
        <li>
          ${m.name}: <b>${m.value} ${m.unit}</b>
        </li>
      `
    })

    // Update WA link
    waBtn.href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(
      `Halo Admin WW Sablon, Saya ingin memesan ${productName} dengan warna ${colorSel.value} ukuran ${sizeSel.value}`
    )}`
  }

  colorSel.onchange = loadSizes
  sizeSel.onchange  = updateInfo

  card.querySelector('.detail-btn').onclick = () => modal.showModal()

  loadSizes()
})
</script>

