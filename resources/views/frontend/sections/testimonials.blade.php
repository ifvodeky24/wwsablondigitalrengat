<section id="testimoni" style="padding:80px 20px; background:#f8fafc">

    {{-- HEADING --}}
    <header style="text-align:center; margin-bottom:20px">
        <h2 style="font-size:28px; font-weight:800; margin-bottom:8px;">
            <i class="fa-solid fa-comments" aria-hidden="true"></i>
            Kata Pelanggan WW Sablon
        </h2>

        <p style="color:#6b7280; font-size:16px; max-width:600px; margin:auto">
            Testimoni asli pelanggan yang telah mempercayakan kebutuhan sablon kaos
            kepada <strong>WW Sablon Digital</strong>
        </p>
    </header>

    {{-- CAROUSEL --}}
    <div class="testimonial-carousel"
         style="max-width:900px; margin:40px auto 0;
                overflow:hidden; position:relative; height:400px;">

        <div class="testimonial-track"
             style="display:flex; gap:20px;
                    transition: transform 0.5s ease;
                    height:100%;">

            @foreach($testimonials as $t)
                <article class="testimonial-card"
                         style="
                            flex:0 0 250px;
                            background:white;
                            padding:36px 20px;
                            border-radius:18px;
                            box-shadow:0 10px 25px rgba(0,0,0,0.08);
                            text-align:center;
                            height:350px;
                            position:relative;
                         ">

                    {{-- QUOTE ICON --}}
                    <i class="fa-solid fa-quote-left"
                       aria-hidden="true"
                       style="
                        position:absolute;
                        top:16px;
                        left:16px;
                        font-size:22px;
                        color:#e5e7eb;
                       ">
                    </i>

                    {{-- AVATAR --}}
                    @if($t->image)
                        <img src="{{ $t->image }}"
                             alt="Testimoni {{ $t->name }} pelanggan WW Sablon"
                             loading="lazy"
                             style="
                                width:80px;
                                height:80px;
                                object-fit:cover;
                                border-radius:50%;
                                margin-bottom:14px;
                             ">
                    @else
                        <div style="
                            width:80px;
                            height:80px;
                            border-radius:50%;
                            margin:0 auto 14px;
                            background:#e0e7ff;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:28px;
                            color:#1e3a8a;
                        ">
                            <i class="fa-solid fa-user" aria-hidden="true"></i>
                        </div>
                    @endif

                    {{-- NAME --}}
                    <strong style="display:block; font-size:17px; margin-bottom:6px;">
                        {{ $t->name }}
                    </strong>

                    {{-- STAR RATING (STATIC TRUST SIGNAL) --}}
                    <div aria-hidden="true" style="margin-bottom:10px; color:#f59e0b;">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>

                    {{-- CONTENT --}}
                    <p style="font-size:15px; color:#374151; line-height:1.6;">
                        “{{ $t->content }}”
                    </p>

                </article>
            @endforeach

        </div>
    </div>
</section>

{{-- SCRIPT --}}
<script>
    const track = document.querySelector('.testimonial-track');
    const cards = document.querySelectorAll('.testimonial-card');
    let index = 0;
    const total = cards.length;

    function showNextTestimonial() {
        index = (index + 1) % total;
        track.style.transform = `translateX(-${index * 270}px)`;
    }

    setInterval(showNextTestimonial, 4000);
</script>

{{-- RESPONSIVE --}}
<style>
@media (max-width: 768px) {
    .testimonial-card {
        flex:0 0 200px;
        padding:30px 15px;
        height:300px;
    }
}
</style>
