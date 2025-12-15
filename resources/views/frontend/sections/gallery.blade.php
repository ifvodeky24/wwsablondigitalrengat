<section id="galeri" style="padding:90px 20px">
    <div style="text-align:center;margin-bottom:40px">
        <h2 style="font-size:30px;font-weight:800">
            Galeri Hasil Sablon
        </h2>
        <p style="color:#6b7280">
            <i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i>
            Klik gambar untuk melihat lebih jelas
        </p>
    </div>

    {{-- GRID GALERI --}}
    <div style="
        max-width:1200px;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
        gap:20px
    ">
        @foreach($gallery as $img)
            <figure
                onclick="openGallery('{{ $img->url }}')"
                style="
                    position:relative;
                    cursor:pointer;
                    overflow:hidden;
                    border-radius:16px;
                    box-shadow:0 10px 25px rgba(0,0,0,.12)
                "
            >
                <img
                    src="{{ $img->url }}"
                    alt="Hasil sablon kaos WW Sablon Digital"
                    loading="lazy"
                    style="
                        width:100%;
                        height:100%;
                        object-fit:cover;
                        display:block;
                        transition:transform .35s ease
                    "
                >
                <span
                    class="gallery-overlay"
                    aria-hidden="true"
                    style="
                        position:absolute;
                        inset:0;
                        background:rgba(0,0,0,.35);
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        opacity:0;
                        transition:.3s
                    "
                >
                    <i class="fa-solid fa-up-right-and-down-left-from-center"
                       style="color:white;font-size:26px;"></i>
                </span>
            </figure>
        @endforeach
    </div>

    {{-- VIDEO YOUTUBE --}}
    @foreach($gallery as $item)
        @if($item->video_url)
            <div style="max-width:900px; margin:50px auto 0; text-align:center;">
                <h3 style="font-size:24px; font-weight:700; margin-bottom:20px; color:#1e3a8a;">
                    Video Tutorial / Demo Sablon
                </h3>
                <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,.12);">
                    <iframe 
                        src="https://www.youtube.com/embed/{{ $item->video_url }}" 
                        title="Video Sablon WW Digital" 
                        style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        @endif
    @endforeach
</section>

{{-- LIGHTBOX MODAL --}}
<div id="lightbox"
     aria-hidden="true"
     style="
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.85);
        display:none;
        align-items:center;
        justify-content:center;
        z-index:9999;
     "
     onclick="closeGallery()"
>
    <button
        aria-label="Tutup galeri"
        onclick="closeGallery()"
        style="
            position:absolute;
            top:20px;
            right:20px;
            background:none;
            border:none;
            color:white;
            font-size:28px;
            cursor:pointer
        "
    >
        <i class="fa-solid fa-xmark"></i>
    </button>

    <img id="lightbox-img"
         src=""
         alt="Preview hasil sablon WW Sablon Digital"
         style="
            max-width:90%;
            max-height:85%;
            border-radius:14px;
            box-shadow:0 25px 60px rgba(0,0,0,.6)
         ">
</div>

@push('scripts')
<script>
function openGallery(src) {
    const lightbox = document.getElementById('lightbox')
    const img = document.getElementById('lightbox-img')

    img.src = src
    lightbox.style.display = 'flex'
    document.body.style.overflow = 'hidden'
}

function closeGallery() {
    const lightbox = document.getElementById('lightbox')
    const img = document.getElementById('lightbox-img')

    lightbox.style.display = 'none'
    img.src = ''
    document.body.style.overflow = ''
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeGallery()
})
</script>
@endpush
