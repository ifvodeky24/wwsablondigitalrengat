<footer class="footer" style="padding:40px; background:#f3f4f6; color:#1f2937;">
    <div class="container footer-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px;">
        {{-- Brand --}}
        <div class="footer-brand">
            <h3 style="color:#1e3a8a;">
                {{ $footer->brand_name }}
            </h3>

            <p style="color:#1e40af;">
                {{ $footer->description }}
            </p>

            <p class="footer-meta">
                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                <span>Jam Operasional:</span> {{ $footer->hours }}
            </p>

            <p class="footer-meta">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <span>Toko Offline:</span> {{ $footer->location }}
            </p>



        </div>

        {{-- Peta --}}
        <div class="footer-map" style="height:250px;">
            <iframe
                title="peta"
                width="100%"
                height="100%"
                style="border:0; border-radius:12px;"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q={{ $footer->latitude }},{{ $footer->longitude }}&hl=es;z=15&output=embed">
            </iframe>
        </div>

        {{-- Kontak --}}
        <div class="footer-contact">
            <h4 style="color:#111827;">Kontak Kami</h4>
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Halo Admin WW Sablon, saya ingin memesan produk sablon Anda') }}" 
                target="_blank" 
                style="color:#2563eb; text-decoration:none; display:flex; align-items:center; gap:8px; margin-top:4px;">
                    <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/whatsapp.svg" 
                        alt="WhatsApp" 
                        style="width:20px; height:20px;"/>
                {{ $whatsappNumber }}
            </a>


            <a href="https://instagram.com/{{ $footer->instagram }}" target="_blank" 
               style="color:#2563eb; text-decoration:none; display:flex; align-items:center; gap:8px; margin-top:6px;">
                <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" alt="Instagram" style="width:20px; height:20px;"/>
                {{ $footer->instagram }}
            </a>
        </div>
    </div>

    {{-- Copyright --}}
    <div style="text-align:center; margin-top:30px; color:#6b7280; font-size:14px;">
        &copy; {{ date('Y') }} WW Sablon Digital. All rights reserved.
    </div>
</footer>
