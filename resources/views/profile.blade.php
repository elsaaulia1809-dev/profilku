<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elsa Aulia | Portofolio</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #ffe6f7, #f8bbd0, #f3c4fb);
      color: #2d2d2d;
      overflow-x: hidden;
      scroll-behavior: smooth;
      position: relative;
    }


    @keyframes rise {
      0% { transform: translateY(0) scale(1); opacity: 1; }
      100% { transform: translateY(-1000px) scale(1.5); opacity: 0; }
    }

    /* --- HEADER --- */
    header {
      position: fixed;
      width: 100%;
      top: 0;
      left: 0;
      background: rgba(255, 255, 255, 0.3);
      backdrop-filter: blur(15px);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 60px;
      z-index: 10;
      box-shadow: 0 4px 25px rgba(255, 105, 180, 0.2);
      transition: all 0.4s;
    }

    header.scrolled {
      background: rgba(255, 255, 255, 0.85);
      box-shadow: 0 4px 30px rgba(255, 105, 180, 0.3);
    }

    header h1 {
      font-size: 26px;
      color: #d63384;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 0 5px rgba(255, 182, 193, 0.6);
    }

    nav a {
      color: #c2185b;
      text-decoration: none;
      margin-left: 30px;
      font-weight: 500;
      position: relative;
    }

    nav a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0%;
      height: 2px;
      background: linear-gradient(90deg, #ff9ec4, #e56b8c);
      transition: width 0.3s;
      border-radius: 2px;
    }

    nav a:hover::after {
      width: 100%;
    }

    /* --- HERO --- */
    .hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 150px 60px 100px;
      min-height: 100vh;
      flex-wrap: wrap;
      animation: fadeIn 1.2s ease;
    }

    .hero-text {
      max-width: 600px;
      flex: 1 1 50%;
      animation: slideIn 1.5s ease;
    }

    .hero-text h2 {
      font-size: 48px;
      color: #c2185b;
    }

    .hero-text h3 {
      font-size: 22px;
      color: #e56b8c;
      margin-bottom: 20px;
      height: 30px;
    }

    .hero-text p {
      line-height: 1.8;
      font-size: 16px;
    }

    .btn {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 36px;
      background: linear-gradient(135deg, #ff9ec4, #e56b8c);
      color: white;
      text-decoration: none;
      border-radius: 35px;
      font-weight: 600;
      box-shadow: 0 4px 20px rgba(255, 105, 180, 0.3);
      transition: all 0.3s;
    }

    .btn:hover {
      transform: translateY(-3px);
      background: linear-gradient(135deg, #e56b8c, #ff9ec4);
      box-shadow: 0 8px 25px rgba(255, 105, 180, 0.6);
    }

    .hero-img {
      width: 330px;
      height: 330px;
      border-radius: 50%;
      overflow: hidden;
      border: 5px solid #ffc1cc;
      box-shadow: 0 0 50px rgba(255, 182, 193, 0.6);
      animation: float 3s ease-in-out infinite;
      flex-shrink: 0;
      position: relative;
    }

    .hero-img::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      border-radius: 50%;
      box-shadow: 0 0 30px rgba(255,255,255,0.6) inset;
    }

    .hero-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    section {
      padding: 100px 60px;
      text-align: center;
    }

    section h3 {
      font-size: 32px;
      margin-bottom: 25px;
      color: #c2185b;
      position: relative;
      display: inline-block;
    }

    section h3::after {
      content: "";
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: linear-gradient(90deg, #ff9ec4, #e56b8c);
      border-radius: 2px;
    }

    .card {
      background: rgba(255, 255, 255, 0.6);
      padding: 25px;
      border-radius: 20px;
      margin: 20px auto;
      width: 80%;
      max-width: 700px;
      box-shadow: 0 8px 25px rgba(255, 105, 180, 0.3);
      backdrop-filter: blur(10px);
      transition: all 0.4s ease;
    }

    .card:hover {
      transform: scale(1.03);
      background: rgba(255, 255, 255, 0.8);
      box-shadow: 0 12px 30px rgba(255, 105, 180, 0.5);
    }

    footer {
      text-align: center;
      padding: 30px;
      background: linear-gradient(135deg, #f8bbd0, #ffc1cc);
      color: #333;
      font-size: 15px;
      margin-top: 60px;
      box-shadow: 0 -2px 20px rgba(255, 105, 180, 0.3);
    }

    .social {
      margin-top: 15px;
    }

    .social a {
      color: #c2185b;
      margin: 0 10px;
      font-size: 22px;
      transition: 0.3s;
    }

    .social a:hover {
      color: #ff69b4;
      transform: scale(1.2);
    }

    @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
    @keyframes float {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-12px); }
    }
    @keyframes slideIn {
      from { transform: translateX(-30px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    @media (max-width: 900px) {
      header { padding: 18px 25px; }
      nav { display: none; }
      .hero { flex-direction: column; text-align: center; padding: 120px 25px 60px; }
      .hero-img { margin-top: 40px; width: 240px; height: 240px; }
      section { padding: 60px 25px; }
    }

    .fade-up {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }
    .fade-up.visible {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

  <div class="bubbles">
    <div class="bubble" style="left:10%; animation-delay:0s;"></div>
    <div class="bubble" style="left:30%; animation-delay:3s; width:25px; height:25px;"></div>
    <div class="bubble" style="left:50%; animation-delay:5s; width:35px; height:35px;"></div>
    <div class="bubble" style="left:70%; animation-delay:2s; width:50px; height:50px;"></div>
    <div class="bubble" style="left:90%; animation-delay:6s;"></div>
  </div>

  <header>
    <h1>Elsa Aulia</h1>
    <nav>
      <a href="#about">Tentang</a>
      <a href="#experience">Pengalaman</a>
      <a href="#contact">Kontak</a>
    </nav>
  </header>

  <div class="hero">
    <div class="hero-text">
      <h2>Halo, Saya <span style="color:#ff69b4;">Elsa Aulia</span> </h2>
      <h3 id="typing"></h3>
      <p>Mahasiswa S1 Universitas Djuanda yang memiliki semangat besar di bidang teknologi, desain web, dan analisis data.  
      Saya senang menciptakan karya digital yang bermakna dan penuh estetika.</p>
      <a href="#contact" class="btn">🌷 Hubungi Saya 🌷</a>
    </div>

    <div class="hero-img">
      <img src="images/incess.jpeg" alt="Foto Elsa">
    </div>
  </div>

  <section id="about" class="fade-up">
    <h3>Tentang Saya</h3>
    <div class="card">
      Saya adalah individu yang kreatif, disiplin, dan komunikatif.  
      Selalu berusaha memberikan hasil terbaik dalam setiap proyek yang saya kerjakan. 💕
    </div>
  </section>

  <section id="experience" class="fade-up">
    <h3>Pengalaman</h3>
    <div class="card">🖋️ membuat website dengan menggunakan laravel</div>
    <div class="card">🖋️ Waitress – Layanan pelanggan dengan komunikasi efektif</div>
    <div class="card">🖋️ mengelola linux</div>
  </section>

  <section id="contact" class="fade-up">
    <h3>Kontak</h3>
    <div class="card">
      📧 Email: <a href="mailto:elssgr005@gmail.com">elssgr005@gmail.com</a><br>
      📱 WhatsApp: <a href="https://wa.me/628312959969">0831-2959-969</a><br>
      🌐 Instagram: <a href="https://instagram.com/elst.arl" target="_blank">@elst.arl</a>
    </div>
  </section>

  <footer>
    © 2026 Elsa Aulia | Web Profil 💖
    <div class="social">
      <a href="https://instagram.com/elst.arl" target="_blank"><i class="fab fa-instagram"></i></a>
      <a href="mailto:elssgr005@gmail.com"><i class="fas fa-envelope"></i></a>
      <a href="https://wa.me/628312959969"><i class="fab fa-whatsapp"></i></a>
    </div>
  </footer>

  <script>
    const text = ["Web Designer", "Frontend Developer", "Data Enthusiast"];
    let index = 0;
    let charIndex = 0;
    const typingEl = document.getElementById("typing");

    function type() {
      if (charIndex < text[index].length) {
        typingEl.textContent += text[index].charAt(charIndex);
        charIndex++;
        setTimeout(type, 100);
      } else {
        setTimeout(erase, 1500);
      }
    }
    function erase() {
      if (charIndex > 0) {
        typingEl.textContent = text[index].substring(0, charIndex - 1);
        charIndex--;
        setTimeout(erase, 60);
      } else {
        index = (index + 1) % text.length;
        setTimeout(type, 200);
      }
    }
    document.addEventListener("DOMContentLoaded", () => type());

    window.addEventListener("scroll", () => {
      const header = document.querySelector("header");
      header.classList.toggle("scrolled", window.scrollY > 50);
    });

    const fadeEls = document.querySelectorAll('.fade-up');
    window.addEventListener('scroll', () => {
      fadeEls.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if (top < window.innerHeight - 100) {
          el.classList.add('visible');
        }
      });
    });
  </script>
</body>
</html>
