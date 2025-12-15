<header
  role="banner"
  style="
    position: sticky;
    top: 0;
    background: white;
    z-index: 50;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
  "
>
  <div
    style="
      max-width: 1200px;
      margin: auto;
      padding: 14px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    "
  >
    {{-- BRAND --}}
    <a href="/"
       aria-label="WWSablon Digital"
       style="
         font-size: 20px;
         font-weight: 800;
         color: #234FBF;
         text-decoration: none;
         display: flex;
         align-items: center;
         gap: 8px;
       "
    >
      <i class="fa-solid fa-shirt"></i>
      WWSablon
    </a>

    {{-- HAMBURGER --}}
    <button
      id="menuToggle"
      aria-label="Buka menu"
      aria-expanded="false"
      style="
        display: none;
        background: none;
        border: none;
        font-size: 22px;
        cursor: pointer;
        color: #234FBF;
      "
    >
      <i class="fa-solid fa-bars"></i>
    </button>

    {{-- NAV --}}
    <nav
      id="mainNav"
      role="navigation"
      aria-label="Navigasi utama"
      style="gap: 6px;"
    >
      <a href="#keunggulan" class="nav-link">Keunggulan</a>
      <a href="#galeri" class="nav-link">Galeri</a>
      <a href="#produk" class="nav-link">Pakaian</a>
      <a href="#harga" class="nav-link">Paket</a>
      <a href="#testimoni" class="nav-link">Testimoni</a>
      <a href="#kontak" class="nav-link">Kontak</a>
    </nav>
  </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const navLinks = document.querySelectorAll(".nav-link");
  const sections = document.querySelectorAll("section[id]");
  const menuToggle = document.getElementById("menuToggle");
  const mainNav = document.getElementById("mainNav");

  function isMobile() {
    return window.innerWidth <= 768;
  }

  function clearActive() {
    navLinks.forEach(l => l.classList.remove("active"));
  }

  // SCROLL SPY (DESKTOP ONLY)
  function onScroll() {
    if (isMobile()) return;

    let current = "";
    sections.forEach(section => {
      const sectionTop = section.offsetTop - 120;
      if (window.scrollY >= sectionTop) {
        current = section.getAttribute("id");
      }
    });

    clearActive();

    if (current) {
      const activeLink = document.querySelector(`.nav-link[href="#${current}"]`);
      if (activeLink) activeLink.classList.add("active");
    }
  }

  window.addEventListener("scroll", onScroll);

  // MOBILE MENU TOGGLE
  menuToggle.addEventListener("click", () => {
    mainNav.classList.toggle("open");
  });

  // MOBILE LINK CLICK
  navLinks.forEach(link => {
    link.addEventListener("click", () => {
      if (isMobile()) {
        mainNav.classList.remove("open");
      }
    });
  });

  // RESIZE HANDLER
  window.addEventListener("resize", () => {
    if (!isMobile()) {
      onScroll(); // desktop → aktifkan lagi
    } else {
      clearActive(); // mobile → matikan total
      mainNav.classList.remove("open");
    }
  });
});
</script>
