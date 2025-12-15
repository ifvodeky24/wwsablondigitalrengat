{{-- Floating Buttons --}}
<style>
/* Tombol WhatsApp */
.floating-whatsapp {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background: #25D366;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    font-size: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(0,0,0,.25);
    z-index: 99;
    cursor: pointer;
    text-decoration: none;
}

/* Tombol Go to Up */
#goTopBtn {
    position: fixed;
    bottom: 100px; /* di atas WhatsApp */
    right: 25px;
    background: #111827;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(0,0,0,.25);
    z-index: 98;
    cursor: pointer;
    text-decoration: none;
    opacity: 0;
    transition: opacity 0.4s, transform 0.3s;
}

/* Tombol muncul dengan efek naik */
#goTopBtn.show {
    opacity: 1;
    transform: translateY(0);
}
#goTopBtn.hide {
    opacity: 0;
    transform: translateY(20px);
}

/* Hover efek */
#goTopBtn:hover {
    background: #1f2937;
}
</style>

{{-- Tombol Go to Up dengan SVG --}}
<a href="#" id="goTopBtn">
    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <polyline points="18 15 12 9 6 15"/>
    </svg>
</a>

{{-- Tombol WhatsApp --}}
<a href="https://wa.me/{{ $settings['whatsapp'] ?? '' }}?text={{ urlencode('Halo Admin WW Sablon, saya ingin memesan produk Anda') }}" 
   target="_blank" 
   class="floating-whatsapp">
   <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" 
        alt="WhatsApp" 
        style="width:28px; height:28px;">
</a>


<script>
const goTopBtn = document.getElementById("goTopBtn");

// Tampilkan tombol jika scroll > 200px
window.addEventListener('scroll', function() {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        goTopBtn.classList.add('show');
        goTopBtn.classList.remove('hide');
    } else {
        goTopBtn.classList.add('hide');
        goTopBtn.classList.remove('show');
    }
});

// Scroll ke atas saat klik tombol
goTopBtn.addEventListener('click', function(e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
