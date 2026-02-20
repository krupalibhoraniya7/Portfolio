<!DOCTYPE html>
<html lang="en" class="scroll-smooth <?php echo $theme; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Portfolio</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0ea5e9',
                        secondary: '#7e22ce',
                        dark: '#0f172a',
                        darker: '#020617',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: #0f172a;
            color: #e2e8f0;
            font-family: Inter, sans-serif;
        }

        .gradient-text {
            background: linear-gradient(90deg, #0ea5e9, #7e22ce);
            -webkit-background-clip: text;
            color: transparent;
        }

        .btn-primary {
            background: linear-gradient(90deg, #0ea5e9, #7e22ce);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }

        /* PROJECTS */       
        
/* 3D Card Base */
.card-3d {
  transform-style: preserve-3d;
  transition: transform 0.6s ease, box-shadow 0.6s ease;
  position: relative;
}

/* Slider container */
.card-images {
  position: relative;
  height: 160px;
  perspective: 1200px;
}

/* Image */
.card-image {
  position: absolute;
  inset: 0;
  opacity: 0;
  transform: translateY(20px) scale(0.95);
  transition: opacity 0.8s ease, transform 0.8s ease, filter 0.8s ease;
}

/* Active image */
.card-image.active {
  opacity: 1;
  transform: translateY(0) scale(1);
}

/* Hologram glow */
.card-image::after {
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(circle, rgba(34,211,238,0.45), transparent 70%);
  opacity: 0;
  filter: blur(25px);
  transition: opacity 0.6s ease;
  z-index: -1;
}

/* Hover projection */
/* Activate on hover */
.card-3d:hover {
  animation: cardLean 2.5s ease-in-out infinite;
  box-shadow:
    0 30px 60px rgba(0, 0, 0, 0.6),
    0 0 35px rgba(34, 211, 238, 0.25);
}

.card-3d:hover .card-image.active {
  transform: translateY(-45px) translateZ(90px) scale(1.08);
  filter: drop-shadow(0 30px 50px rgba(34,211,238,0.6));
}

.card-3d:hover .card-image.active::after {
  opacity: 1;
}
@keyframes cardLean {
  0%   { transform: perspective(1200px) rotateX(0deg) rotateY(0deg); }
  40%  { transform: perspective(1200px) rotateX(10deg) rotateY(-3deg); }
  70%  { transform: perspective(1200px) rotateX(-4deg) rotateY(2deg); }
  100% { transform: perspective(1200px) rotateX(10deg) rotateY(-3deg); }
}
/* Hover animation: lean back & forward */
@keyframes cardLean {
  0% {
    transform: perspective(1200px) rotateX(0deg);
  }
  40% {
    transform: perspective(1200px) rotateX(10deg);
  }
  70% {
    transform: perspective(1200px) rotateX(-4deg);
  }
  100% {
    transform: perspective(1200px) rotateX(10deg);
  }
}

/* SKILLS */

/* Base skill card */
.skill-card {
  height: 140px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #e5e7eb;
  font-weight: 500;
}

/* Bubble / Glassmorphism effect */
.bubble-card {
  position: relative;
  border-radius: 9999px;
  background: rgba(30, 41, 59, 0.55);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);

  box-shadow:
    inset 0 0 25px rgba(255, 255, 255, 0.15),
    0 20px 40px rgba(0, 0, 0, 0.45);

  animation: floatBubble 6s ease-in-out infinite;
  transition:
    transform 0.5s ease,
    box-shadow 0.5s ease;
}

/* Light reflection on bubble */
.bubble-card::before {
  content: "";
  position: absolute;
  top: 15%;
  left: 18%;
  width: 35%;
  height: 35%;
  background: radial-gradient(
  
  );
  border-radius: 50%;
  opacity: 0.6;
  pointer-events: none;
}

/* Floating animation */
@keyframes floatBubble {
  0% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-16px);
  }
  100% {
    transform: translateY(0px);
  }
}

/* Hover effect */
.bubble-card:hover {
  transform: translateY(-22px) scale(1.08);
  box-shadow:
    inset 0 0 30px rgba(255, 255, 255, 0.3),
    0 35px 70px rgba(34, 211, 238, 0.35);
}

/* Icon glow on hover */
.bubble-card:hover i {
  filter: drop-shadow(0 0 12px currentColor);
}

/* Staggered floating for realism */
.bubble-card:nth-child(1) { animation-delay: 0s; }
.bubble-card:nth-child(2) { animation-delay: 1s; }
.bubble-card:nth-child(3) { animation-delay: 2s; }
.bubble-card:nth-child(4) { animation-delay: 3s; }



/* EDUCATION */

/* WhatsApp chat bubble base */
.chat-bubble {
  position: relative;
  background: rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(12px);
  border-radius: 18px;
  padding: 1.5rem;
  transition: all 0.4s ease;
  overflow: hidden;
}

/* Chat tail */
.chat-bubble::before {
  content: "";
  position: absolute;
  bottom: 18px;
  width: 0;
  height: 0;
  border: 10px solid transparent;
}

/* Left chat tail */
.chat-left::before {
  left: -20px;
  border-right-color: rgba(255, 255, 255, 0.06);
}

/* Right chat tail */
.chat-right::before {
  right: -20px;
  border-left-color: rgba(255, 255, 255, 0.06);
}

/* White loading shimmer */
.chat-bubble::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(
    120deg,
    transparent 30%,
    rgba(255, 255, 255, 0.35),
    transparent 70%
  );
  transform: translateX(-100%);
  transition: transform 0.6s ease;
}

/* Hover shimmer effect */
.chat-bubble:hover::after {
  transform: translateX(100%);
}

/* Slight glow on hover */
.chat-bubble:hover {
  background: rgba(255, 255, 255, 0.1);
  box-shadow: 0 0 25px rgba(255, 255, 255, 0.25);
}


        /* SKILL GLOW (BOX SHADOW OUTSIDE) */
        .skill-card {
            transition: all 0.3s ease;
        }

        .skill-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow:
                0 0 15px rgba(14, 165, 233, 0.6),
                0 0 30px rgba(126, 34, 206, 0.4);
        }

    </style>
</head>

<body>


<!-- NAVBAR -->
<nav class="fixed w-full bg-darker/80 backdrop-blur z-50">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">

    <!-- Logo -->
    <a href="#" class="text-2xl font-bold gradient-text">
      Krupali Bhoraniya
    </a>

    <!-- Desktop Menu -->
    <div class="hidden md:flex space-x-6 text-slate-200">
      <a href="#home" class="hover:text-primary transition">Home</a>
      <a href="#about" class="hover:text-primary transition">About</a>
      <a href="#skills" class="hover:text-primary transition">Skills</a>
      <a href="#projects" class="hover:text-primary transition">Projects</a>
      <a href="#contact" class="hover:text-primary transition">Contact</a>
    </div>


    <!-- Mobile Menu Button -->
    <button
      class="md:hidden text-slate-200 text-2xl"
      onclick="toggleMenu()">
      ☰
    </button>
  </div>

  

  <!-- Mobile Menu -->
  <div
    id="mobileMenu"
    class="hidden md:hidden bg-darker/95 backdrop-blur px-6 pb-4">
    <a href="#home" class="block py-2 hover:text-primary">Home</a>
    <a href="#about" class="block py-2 hover:text-primary">About</a>
    <a href="#skills" class="block py-2 hover:text-primary">Skills</a>
    <a href="#projects" class="block py-2 hover:text-primary">Projects</a>
    <a href="#contact" class="block py-2 hover:text-primary">Contact</a>
  </div>
</nav>

<script>
  function toggleMenu() {
    const menu = document.getElementById("mobileMenu");
    menu.classList.toggle("hidden");
  }
</script>


<!-- HERO -->
<section id="home" class="min-h-screen flex items-center pt-20">
    <div class="container mx-auto px-6 flex flex-col md:flex-row items-center justify-between">
        <div class="md:w-1/2">
            <h1 class="text-5xl font-bold mb-4">
                Hi, I'm <span class="gradient-text">Krupali</span>
            </h1>
            <h2 class="text-2xl text-slate-300 mb-6">Frontend Developer | Aspiring Full-Stack Developer</h2>
<p class="text-slate-400 mb-8 flex flex-wrap items-center gap-4">
    <span class="flex items-center gap-2">
        <i class="fas fa-laptop-code text-primary"></i>
        Modern Development
    </span>
    <span class="flex items-center gap-2">
        <i class="fas fa-mobile-alt text-secondary"></i>
        Responsive Design
    </span>
    <span class="flex items-center gap-2">
        <i class="fas fa-user-check text-green-400"></i>
        User-Centric Experience
    </span>
</p>


           <a href="assets/Kp_Love_CV.pdf" download class="px-6 py-3 rounded-full btn-primary">  View CV</a>

        </div>

        <div class="md:w-1/2 flex justify-center mt-10 md:mt-0">
    <img
      src="img/19917.jpg"
      class="w-96 h-96 rounded-full border-4 border-slate-800 object-cover"
      alt="Profile Image">
</div>

    </div>
</section>



<!-- ABOUT -->
<section id="about" class="py-20 bg-darker">
    <div class="container mx-auto px-6 text-center">

        <!-- Heading -->
        <h2 class="text-4xl font-bold mb-10 flex items-center justify-center gap-3 group text-center transition hover:scale-105">
    <span class="gradient-text">About Me</span>
    <i class="fa-solid fa-user bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400
       bg-clip-text text-transparent
       group-hover:scale-110 transition duration-300"></i>
</h2>




        <!-- Main Paragraph -->
        <p class="text-slate-400 max-w-3xl mx-auto text-center mb-12">
    I am a Front-End Developer Intern and an aspiring Full-Stack Developer with hands-on
    experience in building responsive and user-focused web interfaces. I work with
    HTML, CSS, JavaScript, ASP.NET, PHP, Python, Java, SQL, FLutter and I am passionate about developing scalable
    web applications and continuously enhancing my technical skill set.
</p>


        <!-- Motivational Quote -->
        <p class="text-2xl md:text-3xl font-semibold text-center max-w-2xl mx-auto text-gradient">
            "Strive for progress, not perfection.-" 
        </p>

    </div>
</section>



<!-- EDUCATION -->
<section id="education" class="py-20 bg-dark">
  <div class="container mx-auto px-6">

   <h2 class="text-4xl font-bold text-center mb-14 flex items-center justify-center gap-3 group">
    <span class="gradient-text">Education</span>
    <i class="fa-solid fa-book-open
       bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400
       bg-clip-text text-transparent
       group-hover:scale-110 transition duration-300"></i>
</h2>

    <!-- GRID CONTAINER -->
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10">

      <!-- EDUCATION CARD 1 -->
      <div class="chat-bubble chat-left p-8">
        <h3 class="text-xl font-bold">
          Master of Computer Applications (MCA)
        </h3>
        <p class="text-slate-300 text-base mt-1">
          CMPICA, CHARUSAT University, Changa, Gujarat
        </p>
        <p class="text-base text-primary mt-3">
          Sem I SGPA: 7.89 | 2025 – Present
        </p>
      </div>

      <!-- EDUCATION CARD 2 -->
      <div class="chat-bubble chat-right p-8 text-right">
        <h3 class="text-xl font-bold">
          Bachelor of Computer Applications (BCA)
        </h3>
        <p class="text-slate-300 text-base mt-1">
          Anand Commerce College, Sardar Patel University, Anand
        </p>
        <p class="text-base text-primary mt-3">
          CGPA: 8.45 | 2022 – 2025
        </p>
      </div>

    </div>
  </div>
</section>




<!-- EXPERIENCE -->
<section id="experience" class="py-20 bg-darker">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12 flex items-center justify-center gap-3 group">
    <span class="gradient-text">Experience</span>
    <i class="fa-solid fa-briefcase 
       bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400
       bg-clip-text text-transparent
       group-hover:scale-110 transition duration-300"></i>
</h2>


        <div class="max-w-3xl mx-auto">
            <div class="bg-slate-800 p-6 rounded card-hover">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-3">
                    <h3 class="text-xl font-bold">Front-End Developer Intern</h3>
                    <span class="text-sm text-primary">April 2025 – Present</span>
                </div>

                <h4 class="text-lg text-secondary mb-3">Cynohealth Pvt. Ltd.</h4>

                <ul class="list-disc list-inside text-slate-400 space-y-2">
                    <li>Developed responsive user interfaces using HTML, CSS, and JavaScript.</li>
                    <li>Worked on front-end components and UI enhancements for web applications.</li>
                    <li>Learned real-world development practices including debugging and performance optimization.</li>
                </ul>
            </div>
        </div>
    </div>
</section>



<!-- PROJECTS -->

<!-- PROJECTS SECTION -->
<section id="projects" class="py-20 bg-dark">
  <div class="container mx-auto px-6">

    <!-- Heading -->
    <h2 class="text-4xl font-bold text-center mb-14 flex items-center justify-center gap-3">
      <span class="gradient-text">Projects</span>
      <i class="fa-solid fa-diagram-project bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400
                 bg-clip-text text-transparent"></i>
    </h2>

    <!-- PROJECTS -->
  <style>
     .projects-section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem 0;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            justify-items: center;
        }

        .project-card {
            width: 100%;
            max-width: 450px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s;
        }

        .project-card:hover::before {
            left: 100%;
        }

        .project-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 24px 64px rgba(0, 221, 235, 0.3);
            border-color: rgba(0, 221, 235, 0.5);
            background: rgba(255, 255, 255, 0.08);
        }

        .project-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
        }

        .project-title::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00ddeb, #bb86fc);
            transition: width 0.3s ease;
        }

        .project-card:hover .project-title::after {
            width: 60%;
        }

        /* Enhanced Image Container for Full Display */
        .image-container {
            position: relative;
            height: 220px;
            margin: 1rem 0;
            border-radius: 16px;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .slider-image {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Changed to contain for full billboard visibility */
            object-position: center;
            transition: all 0.5s ease;
            filter: brightness(0.95) contrast(1.05);
            opacity: 0;
            position: absolute;
            top: 0;
            left: 0;
            background: rgba(0, 0, 0, 0.3);
        }

        .slider-image.active {
            opacity: 1;
        }

        .project-card:hover .slider-image.active {
            filter: brightness(1.15) contrast(1.15) saturate(1.3);
            transform: scale(1.02);
            animation: holographic 3s ease-in-out infinite;
        }

        /* Modal Image - Full Size Display */
        .modal-body .image-container {
            height: 350px; /* Larger in modal */
            margin: 2rem 0;
        }

        @media (max-width: 768px) {
            .modal-body .image-container {
                height: 300px;
            }
        }

        @media (max-width: 480px) {
            .modal-body .image-container {
                height: 250px;
            }
        }

        @keyframes holographic {
            0%, 100% { filter: hue-rotate(0deg) brightness(1.15) contrast(1.15) saturate(1.3); }
            33% { filter: hue-rotate(15deg) brightness(1.2) contrast(1.2) saturate(1.4); }
            66% { filter: hue-rotate(-15deg) brightness(1.25) contrast(1.25) saturate(1.5); }
        }

        .nav-buttons {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            width: 52px;
            height: 52px;
            border-radius: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(20px);
            font-size: 1.4rem;
            font-weight: 700;
            font-family: sans-serif;
            user-select: none;
            z-index: 10;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .nav-buttons:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) scale(1.1);
            border-color: rgba(0, 221, 235, 0.6);
            box-shadow: 0 6px 25px rgba(0, 221, 235, 0.4);
        }

        .nav-buttons:active {
            transform: translateY(-50%) scale(0.98);
        }

        .prev-btn { left: 16px; }
        .next-btn { right: 16px; }

        /* Project Description */
        .project-desc {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Live Project Button */
        .live-btn {
            display: block;
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, rgba(0, 221, 235, 0.2), rgba(187, 134, 252, 0.2));
            border: 2px solid rgba(0, 221, 235, 0.4);
            color: #ffffff;
            text-decoration: none;
            text-align: center;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(15px);
            position: relative;
            overflow: hidden;
        }

        .live-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .live-btn:hover::before {
            left: 100%;
        }

        .live-btn:hover {
            background: linear-gradient(135deg, rgba(0, 221, 235, 0.4), rgba(187, 134, 252, 0.4));
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 35px rgba(0, 221, 235, 0.4);
            border-color: rgba(0, 221, 235, 0.7);
        }

        /* Modal Styles - Enhanced */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(20px);
            z-index: 1000;
            animation: fadeIn 0.4s ease;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.7);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 28px;
            padding: 0;
            max-width: 95vw;
            max-height: 95vh;
            width: 750px;
            height: 700px;
            animation: modalSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.7);
            overflow: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalSlideIn {
            to {
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .modal-header {
            padding: 3rem 3rem 1.5rem;
            position: relative;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .close-btn {
            position: absolute;
            top: 2.5rem;
            right: 3rem;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.25);
            color: white;
            width: 52px;
            height: 52px;
            border-radius: 16px;
            cursor: pointer;
            font-size: 1.6rem;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(20px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            background: rgba(255, 60, 60, 0.3);
            transform: scale(1.1);
            border-color: rgba(255, 60, 60, 0.6);
            box-shadow: 0 6px 25px rgba(255, 60, 60, 0.4);
        }

        .modal-title {
            font-size: 2.2rem;
            color: white;
            margin-bottom: 0.5rem;
            text-align: center;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .modal-body {
            padding: 0 3rem 3rem;
            height: calc(100% - 140px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.2) rgba(255,255,255,0.05);
        }

        .modal-body .project-desc {
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 2.5rem;
            -webkit-line-clamp: unset;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .projects-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .project-card {
                max-width: 100%;
                height: 520px;
                padding: 1.8rem;
            }

            .nav-buttons {
                width: 48px;
                height: 48px;
                font-size: 1.2rem;
            }

            .modal-content {
                width: 96vw;
                height: 90vh;
                border-radius: 20px;
            }

            .modal-header {
                padding: 2rem 2rem 1rem;
            }

            .modal-body {
                padding: 0 2rem 2.5rem;
            }

            .close-btn {
                top: 1.8rem;
                right: 2rem;
                width: 48px;
                height: 48px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            .project-card {
                height: 500px;
                padding: 1.5rem;
            }

            .image-container {
                height: 200px;
            }
        }

        /* Custom Scrollbar */
        .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 4px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }
    </style>

    <section class="projects-section">
        <div class="projects-grid">
            <!-- Card 1: Billboard Management - Your Uploaded Image -->
            <div class="project-card" data-modal="modal1">
                <h2 class="project-title">Effortless Billboard Management</h2>
                <div class="image-container" data-slider="card1">
                    <img src="Hoarding/hoarding-1.png" alt="Billboard 1" class="slider-image active" data-index="0">
                    <img src="Hoarding/hoarding-2.png" alt="Billboard 2" class="slider-image" data-index="1">
                    <img src="Hoarding/hoarding-3.png" alt="Billboard 3" class="slider-image" data-index="2">
                    <img src="Hoarding/hoarding-4.png" alt="Billboard 4" class="slider-image" data-index="3">
                    <img src="Hoarding/hoarding-5.png" alt="Billboard 5" class="slider-image" data-index="4">
                    <img src="Hoarding/hoarding-6.png" alt="Billboard 6" class="slider-image" data-index="5">
                    <img src="Hoarding/hoarding-7.png" alt="Billboard 7" class="slider-image" data-index="6">
                    <img src="Hoarding/hoarding-8.png" alt="Billboard 8" class="slider-image" data-index="7">
                    <img src="Hoarding/hoarding-9.png" alt="Billboard 9" class="slider-image" data-index="8">
                    <img src="Hoarding/hoarding-10.png" alt="Billboard 10" class="slider-image" data-index="9">
                    <img src="Hoarding/hoarding-11.png" alt="Billboard 11" class="slider-image" data-index="10">
                    <img src="Hoarding/hoarding-12.png" alt="Billboard 12" class="slider-image" data-index="11">
                    <img src="Hoarding/hoarding-13.png" alt="Billboard 13" class="slider-image" data-index="12">
                    <img src="Hoarding/hoarding-14.png" alt="Billboard 14" class="slider-image" data-index="13">
                    <img src="Hoarding/hoarding-15.png" alt="Billboard 15" class="slider-image" data-index="14">
                    <img src="Hoarding/hoarding-16.png" alt="Billboard 16" class="slider-image" data-index="15">
                    <img src="Hoarding/hoarding-17.png" alt="Billboard 17" class="slider-image" data-index="16">
                    <img src="Hoarding/hoarding-18.png" alt="Billboard 18" class="slider-image" data-index="17">
                    <img src="Hoarding/hoarding-19.png" alt="Billboard 19" class="slider-image" data-index="18">
                   <!-- <div class="counter" id="counter-card1"></div>  -->
                    <button class="nav-buttons prev-btn" onclick="changeSlide(-1, this.parentElement)">‹</button>
                    <button class="nav-buttons next-btn" onclick="changeSlide(1, this.parentElement)">›</button>
                </div>
                <p class="project-desc">
                    Revolutionizing outdoor advertising with AI-powered billboard management. 
                    Real-time analytics, multi-media scheduling, and automated performance tracking.
                </p>
            </div>

            <!-- Card 2: Text-Based Project -->
            <div class="project-card" data-modal="modal2">
                <h2 class="project-title">Portfolio Dashboard</h2>
                <p class="project-desc">
                    Full-stack developer dashboard built with Next.js 15, Tailwind CSS, and Prisma ORM. 
                    Real-time analytics, project management, and client collaboration tools.
                </p>
                <a href="https://portfolio-dashboard.example.com" target="_blank" class="live-btn">Live Project</a>
            </div>

            <!-- Card 3: Text-Based Project -->
            <div class="project-card" data-modal="modal3">
                <h2 class="project-title">E-Commerce Platform</h2>
                <p class="project-desc">
                    Modern e-commerce solution with headless CMS, Stripe payments, and advanced search. 
                    Progressive Web App optimized for performance and SEO.
                </p>
                <a href="https://ecommerce.example.com" target="_blank" class="live-btn">Live Project</a>
            </div>
        </div>
    </section>

    <!-- Modal 1: Billboard Management (Full Content + Your Image) -->
    <div id="modal1" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close-btn" onclick="closeModal('modal1')">&times;</button>
                <h2 class="modal-title">Effortless Billboard Management</h2>
            </div>
            <div class="modal-body">
                <div class="image-container" data-slider="modal1">
                    <img src="Hoarding/hoarding-1.png" alt="Billboard 1" class="slider-image active" data-index="0">
                    <img src="Hoarding/hoarding-2.png" alt="Billboard 2" class="slider-image" data-index="1">
                    <img src="Hoarding/hoarding-3.png" alt="Billboard 3" class="slider-image" data-index="2">
                    <img src="Hoarding/hoarding-4.png" alt="Billboard 4" class="slider-image" data-index="3">
                    <img src="Hoarding/hoarding-5.png" alt="Billboard 5" class="slider-image" data-index="4">
                    <img src="Hoarding/hoarding-6.png" alt="Billboard 6" class="slider-image" data-index="5">
                    <img src="Hoarding/hoarding-7.png" alt="Billboard 7" class="slider-image" data-index="6">
                    <img src="Hoarding/hoarding-8.png" alt="Billboard 8" class="slider-image" data-index="7">
                    <img src="Hoarding/hoarding-9.png" alt="Billboard 9" class="slider-image" data-index="8">
                    <img src="Hoarding/hoarding-10.png" alt="Billboard 10" class="slider-image" data-index="9">
                    <img src="Hoarding/hoarding-11.png" alt="Billboard 11" class="slider-image" data-index="10">
                    <img src="Hoarding/hoarding-12.png" alt="Billboard 12" class="slider-image" data-index="11">
                    <img src="Hoarding/hoarding-13.png" alt="Billboard 13" class="slider-image" data-index="12">
                    <img src="Hoarding/hoarding-14.png" alt="Billboard 14" class="slider-image" data-index="13">
                    <img src="Hoarding/hoarding-15.png" alt="Billboard 15" class="slider-image" data-index="14">
                    <img src="Hoarding/hoarding-16.png" alt="Billboard 16" class="slider-image" data-index="15">
                    <img src="Hoarding/hoarding-17.png" alt="Billboard 17" class="slider-image" data-index="16">
                    <img src="Hoarding/hoarding-18.png" alt="Billboard 18" class="slider-image" data-index="17">
                    <img src="Hoarding/hoarding-19.png" alt="Billboard 19" class="slider-image" data-index="18">
                    <!-- <div class="counter" id="counter-modal1">1 / 11</div>  -->
                    <button class="nav-buttons prev-btn" onclick="changeSlide(-1, this.parentElement)">‹</button>
                    <button class="nav-buttons next-btn" onclick="changeSlide(1, this.parentElement)">›</button>
                </div>
                <p class="project-desc">
                    Transform your outdoor advertising business with Effortless Billboard Management. 
                    Features multi-media scheduling, real-time performance analytics, automated inventory 
                    management, and AI-powered content optimization. Built for scalability with modern 
                    tech stack including React, Node.js, and real-time WebSocket connections.
                </p>
            </div>
        </div>
    </div>

    <!-- Modal 2 & 3 remain the same -->
    <div id="modal2" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close-btn" onclick="closeModal('modal2')">&times;</button>
                <h2 class="modal-title">Portfolio Dashboard</h2>
            </div>
            <div class="modal-body">
                <p class="project-desc">
                    Comprehensive developer portfolio management system with real-time analytics and client collaboration.
                </p>
                <a href="https://portfolio-dashboard.example.com" target="_blank" class="live-btn">Visit Live Project</a>
            </div>
        </div>
    </div>

    <div id="modal3" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <button class="close-btn" onclick="closeModal('modal3')">&times;</button>
                <h2 class="modal-title">E-Commerce Platform</h2>
            </div>
            <div class="modal-body">
                <p class="project-desc">
                    Production-ready e-commerce with advanced features and lightning-fast performance.
                </p>
                <a href="https://ecommerce.example.com" target="_blank" class="live-btn">Visit Live Project</a>
            </div>
        </div>
    </div>

    <script>
        // Enhanced Image Slider with Perfect Full Display
        function changeSlide(direction, container) {
            const sliderId = container.dataset.slider;
            const images = container.querySelectorAll('.slider-image');
            const current = container.querySelector('.active');
            
            let currentIndex = parseInt(current.dataset.index);
            let newIndex = (currentIndex + direction + images.length) % images.length;

            // Smooth fade transition
            current.classList.remove('active');
            setTimeout(() => {
                images[newIndex].classList.add('active');
            }, 150);

            // Sync card and modal sliders
            syncSliderImages(sliderId, newIndex);
        }

        function syncSliderImages(sliderId, index) {
            const pairedSliderId = sliderId === 'card1' ? 'modal1' : 'card1';
            const pairedContainer = document.querySelector(`[data-slider="${pairedSliderId}"]`);
            if (pairedContainer) {
                const pairedImages = pairedContainer.querySelectorAll('.slider-image');
                pairedImages.forEach(img => img.classList.remove('active'));
                if (pairedImages[index]) pairedImages[index].classList.add('active');
            }
        }

        // Modal Functionality
        document.querySelectorAll('.project-card').forEach(card => {
            card.addEventListener('click', (e) => {
                if (e.target.classList.contains('live-btn') || 
                    e.target.classList.contains('nav-buttons') ||
                    e.target.parentElement?.classList.contains('nav-buttons')) {
                    return;
                }
                const modalId = card.dataset.modal;
                openModal(modalId);
            });
        });

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden';
            
            // Sync slider when opening modal
            if (modalId === 'modal1') {
                const cardContainer = document.querySelector('[data-slider="card1"]');
                if (cardContainer) {
                    const activeIndex = parseInt(cardContainer.querySelector('.active').dataset.index);
                    syncSliderImages('modal1', activeIndex);
                }
            }
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close on background/escape
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(modal.id);
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    if (modal.style.display === 'block') closeModal(modal.id);
                });
            }
        });

        // Touch/swipe support
        let startX = 0;
        document.querySelectorAll('.image-container').forEach(container => {
            container.addEventListener('touchstart', (e) => startX = e.touches[0].clientX);
            container.addEventListener('touchend', (e) => {
                if (!startX) return;
                const endX = e.changedTouches[0].clientX;
                const diff = startX - endX;
                if (Math.abs(diff) > 60) {
                    changeSlide(diff > 0 ? 1 : -1, container);
                }
                startX = 0;
            });
        });

        // Keyboard navigation for sliders
        document.querySelectorAll('.image-container').forEach(container => {
            container.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') changeSlide(-1, container);
                if (e.key === 'ArrowRight') changeSlide(1, container);
            });
        });
    </script>






<!-- CERTIFICATES -->
<section id="certificates" class="py-20 bg-darker relative overflow-hidden">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12 relative z-10 flex items-center justify-center gap-3 group">
    <span class="gradient-text">Certificates</span>
    <i class="fa-solid fa-award bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400
                 bg-clip-text text-transparent"></i>

</h2>


<style>
       
 /* SECTION */
.certificates-section {
  padding: 70px 5%;
  text-align: center;
}

.section-title {
  font-size: 2.6rem;
  margin-bottom: 40px;
}

/* CAROUSEL */
.carousel-wrapper {
  overflow: hidden;
  width: 100%;
}

.carousel-track {
  display: flex;
  gap: 22px;
  transition: transform 0.6s ease;
}

/* CARD */
.certificate-card {
  flex: 0 0 calc(33.333% - 15px);
  min-height: 380px;
  background: rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(14px);
  border-radius: 24px;
  padding: 18px;
  cursor: pointer;
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

/* IMAGE */
.certificate-image {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.certificate-image img {
  width: 100%;
  height: 100%;
  max-height: 260px;
  object-fit: contain;
  border-radius: 16px;
}

/* TITLE */
.certificate-title {
  margin-top: 16px;
  padding: 12px 16px;
  font-size: 1.05rem;
  font-weight: 600;
  text-align: center;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 16px;
  letter-spacing: 0.4px;
}

/* BOTTOM GLOW */
.certificate-card::after {
  content: "";
  position: absolute;
  left: 12%;
  right: 12%;
  bottom: 0;
  height: 4px;
  opacity: 0;
  transition: opacity 0.4s ease;
  border-radius: 50px;
}

.certificate-card:hover::after {
  opacity: 1;
}

/* ACCENT COLORS */
.accent-blue::after { background: #3b82f6; box-shadow: 0 0 25px #3b82f6; }
.accent-pink::after { background: #ec4899; box-shadow: 0 0 25px #ec4899; }
.accent-purple::after { background: #a855f7; box-shadow: 0 0 25px #a855f7; }
.accent-green::after { background: #22c55e; box-shadow: 0 0 25px #22c55e; }
.accent-orange::after { background: #f97316; box-shadow: 0 0 25px #f97316; }
.accent-yellow::after { background: #eab308; box-shadow: 0 0 25px #eab308; }
.accent-cyan::after { background: #06b6d4; box-shadow: 0 0 25px #06b6d4; }
.accent-red::after { background: #ef4444; box-shadow: 0 0 25px #ef4444; }
.accent-indigo::after { background: #6366f1; box-shadow: 0 0 25px #6366f1; }

/* NAV BUTTONS */
.carousel-nav {
  margin-top: 35px;
  display: flex;
  justify-content: center;
  gap: 24px;
}

.carousel-nav button {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  border: none;
  font-size: 1.4rem;
  background: rgba(255,255,255,0.18);
  backdrop-filter: blur(10px);
  color: white;
  cursor: pointer;
}

/* MODAL */
.modal {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.65);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 999;
}

.modal-content {
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(16px);
  padding: 22px;
  border-radius: 24px;
  max-width: 90%;
  max-height: 90%;
  position: relative;
}

.modal-content img {
  width: 100%;
  height: auto;
  object-fit: contain;
  border-radius: 16px;
}

.close-btn {
  position: absolute;
  top: 10px;
  right: 16px;
  font-size: 2rem;
  cursor: pointer;
}

/* RESPONSIVE */
@media (max-width: 1024px) {
  .certificate-card {
    flex: 0 0 calc(50% - 12px);
    min-height: 400px;
  }
}

@media (max-width: 640px) {
  .certificate-card {
    flex: 0 0 100%;
    min-height: 420px;
  }
}

    </style>


<!--   CERTIFICATE SECTION  -->

  <section class="certificates-section">
  <h2 class="section-title">Certificates</h2>

  <div class="carousel-wrapper">
    <div class="carousel-track">

      <!-- 9 CARDS -->
       <div class="certificate-card accent-yellow">
        <div class="certificate-image"><img src="crt/Data structure.png"></div>
        <div class="certificate-title">Data Structure(Pytthon) - Coursera</div>
      </div>

      <div class="certificate-card accent-cyan">
        <div class="certificate-image"><img src="crt/Python Data structure.png"></div>
        <div class="certificate-title">Python Data Structure - Coursera</div>
      </div>

      <div class="certificate-card accent-blue">
        <div class="certificate-image"><img src="crt/Flutter.png"></div>
        <div class="certificate-title">Getting start with Flutter & Dart - Coursera</div>
      </div>

      <div class="certificate-card accent-pink">
        <div class="certificate-image"><img src="crt/TEC.png"></div>
        <div class="certificate-title">Tricky American English Pronunciation - Coursera</div>
      </div>

      <div class="certificate-card accent-purple">
        <div class="certificate-image"><img src="crt/PromptEngineering.png"></div>
        <div class="certificate-title">Prompt engineering for ChatGPT - Coursera</div>
      </div>

      <div class="certificate-card accent-green">
        <div class="certificate-image"><img src="crt/MongoDB.png"></div>
        <div class="certificate-title">Introduction to MongoDB - Coursera</div>
      </div>

      <div class="certificate-card accent-orange">
        <div class="certificate-image"><img src="crt/GitHub.png"></div>
        <div class="certificate-title">Getting start with Git and GitHub - Coursera</div>
      </div>

    </div>
  </div>

  <div class="carousel-nav">
    <button id="prevBtn">←</button>
    <button id="nextBtn">→</button>
  </div>
</section>

<!-- MODAL -->
<div class="modal" id="modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    <img id="modalImage">
  </div>
</div>


 <script>
const track = document.querySelector('.carousel-track');
const cards = document.querySelectorAll('.certificate-card');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');

let index = 0;

function visibleCards() {
  if (window.innerWidth <= 640) return 1;
  if (window.innerWidth <= 1024) return 2;
  return 3;
}

function updateCarousel() {
  const cardWidth = cards[0].offsetWidth + 22;
  track.style.transform = `translateX(-${index * cardWidth}px)`;
}

nextBtn.onclick = () => {
  const step = visibleCards();
  if (index + step < cards.length) {
    index += step;
    updateCarousel();
  }
};

prevBtn.onclick = () => {
  const step = visibleCards();
  index = Math.max(0, index - step);
  updateCarousel();
};

window.addEventListener('resize', updateCarousel);

/* MODAL */
const modal = document.getElementById('modal');
const modalImg = document.getElementById('modalImage');
const closeBtn = document.querySelector('.close-btn');

cards.forEach(card => {
  card.onclick = () => {
    modalImg.src = card.querySelector('img').src;
    modal.style.display = 'flex';
  };
});

closeBtn.onclick = () => modal.style.display = 'none';
modal.onclick = e => { if (e.target === modal) modal.style.display = 'none'; };
</script>



<!-- SKILLS -->
<section id="skills" class="skills-section">
  <h2 class="text-4xl font-bold text-center mb-12 relative z-10 flex items-center justify-center gap-3 group">
  <span class="gradient-text">Technical Skills</span>

  <!-- Related icon (tech-focused, subtle) -->
  <i class="fa-solid fa-laptop-code
     bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400
     bg-clip-text text-transparent
     group-hover:scale-110 transition duration-300"></i>
</h2>


  <div class="skills-grid">

    <div class="skill-card">
      <i class="fa-brands fa-html5 html"></i>
      <p>HTML</p>
    </div>

    <div class="skill-card">
      <i class="fa-brands fa-css3-alt css"></i>
      <p>CSS</p>
    </div>

    <div class="skill-card">
      <i class="fa-brands fa-js js"></i>
      <p>JavaScript</p>
    </div>

    <div class="skill-card">
      <i class="fa-solid fa-code asp"></i>
      <p>ASP.NET</p>
    </div>

    <div class="skill-card">
      <i class="fa-brands fa-php php"></i>
      <p>PHP</p>
    </div>

    <div class="skill-card">
      <i class="fa-brands fa-python python"></i>
      <p>Python</p>
    </div>

    <div class="skill-card">
      <i class="fa-solid fa-mobile-screen flutter"></i>
      <p>Flutter</p>
    </div>

    <div class="skill-card">
      <i class="fa-brands fa-java java"></i>
      <p>Java</p>
    </div>

  </div>
</section>



<style>
.skills-section {
  padding: 100px 40px;
  background: radial-gradient(circle at top, #0b1220, #020617);
  color: #fff;
}

.skills-title {
  text-align: center;
  font-size: 2.6rem;
  margin-bottom: 70px;
}

.skills-title span {
  background: linear-gradient(90deg, #22d3ee, #6366f1);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.skills-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 40px;
  max-width: 1200px;
  margin: auto;
}

.skill-card {
  height: 120px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(18px);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  box-shadow:
    inset 0 0 25px rgba(255, 255, 255, 0.05),
    0 20px 40px rgba(0, 0, 0, 0.6);
  transition: all 0.4s ease;
  cursor: pointer;
}

.skill-card p {
  font-size: 1.1rem;
  font-weight: 500;
}

.skill-card i {
  font-size: 2rem;
}

/* Hover */
.skill-card:hover {
  transform: translateY(-8px) scale(1.03);
  background: rgba(255, 255, 255, 0.12);
  box-shadow:
    0 0 40px rgba(34, 211, 238, 0.35),
    0 25px 60px rgba(0, 0, 0, 0.7);
}

/* Icon Colors */
.html { color: #f97316; }
.css { color: #38bdf8; }
.js { color: #facc15; }
.asp { color: #c084fc; }
.php { color: #a5b4fc; }
.python { color: #fcd34d; }
.flutter { color: #22d3ee; }
.java { color: #ef4444; }

/* Floating animation */
@keyframes floatBubble {
  0% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-12px);
  }
  100% {
    transform: translateY(0);
  }
}

/* Apply floating */
.skill-card {
  animation: floatBubble 6s ease-in-out infinite;
}

/* Natural variation (IMPORTANT for realism) */
.skill-card:nth-child(1) { animation-duration: 6.5s; }
.skill-card:nth-child(2) { animation-duration: 7.2s; }
.skill-card:nth-child(3) { animation-duration: 6.8s; }
.skill-card:nth-child(4) { animation-duration: 7.6s; }
.skill-card:nth-child(5) { animation-duration: 6.9s; }
.skill-card:nth-child(6) { animation-duration: 7.4s; }
.skill-card:nth-child(7) { animation-duration: 6.6s; }
.skill-card:nth-child(8) { animation-duration: 7.1s; }

/* Pause float slightly on hover (feels premium) */
.skill-card:hover {
  animation-play-state: paused;
}


  </style>

<script>
const bubbles = document.querySelectorAll(".skill-bubble");

bubbles.forEach(bubble => {
  const duration = Math.random() * 4 + 4; // 4–8s
  const delay = Math.random() * 2;

  bubble.style.animationDuration = `${duration}s`;
  bubble.style.animationDelay = `${delay}s`;
});
</script>





<!-- CONTACT -->
<section id="contact" class="py-20 bg-darker">
    <div class="container mx-auto px-6 max-w-xl">
        <h2 class="text-4xl font-bold text-center mb-10 flex items-center justify-center gap-3 group">
    <span>Get In <span class="gradient-text">Touch</span></span>
    <i class="fa-solid fa-paper-plane 
       bg-gradient-to-r from-cyan-400 via-teal-400 to-emerald-400
       bg-clip-text text-transparent
       group-hover:scale-110 transition duration-300"></i>
</h2>


        <form id="contact-form" class="space-y-5">
    <input type="text" name="from_name" placeholder="Your Name"
           class="w-full p-3 rounded bg-slate-800" required>

    <input type="email" name="from_email" placeholder="Your Email"
           class="w-full p-3 rounded bg-slate-800" required>

    <input type="text" name="subject" placeholder="Subject"
           class="w-full p-3 rounded bg-slate-800">

    <textarea name="message" placeholder="Message" rows="5"
              class="w-full p-3 rounded bg-slate-800" required></textarea>

    <button
      type="submit"
      class="w-full py-3 rounded-full btn-primary
             transition-all duration-300
             hover:scale-[1.03]
             hover:shadow-lg hover:shadow-cyan-500/30
             active:scale-95">
      Send Message
    </button>
</form>

    </div>
</section>


<!-- Add EmailJS CDN -->
   
<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

  emailjs.init("TOdPgdkArbkUA6jOV");

  document.getElementById("contact-form").addEventListener("submit", function (e) {
    e.preventDefault();

    emailjs.sendForm(
      "service_licr2rq",
      "template_289zup5",
      this
    )
    .then(() => {
      alert("✅ Message sent successfully!");
      this.reset();
    })
    .catch((error) => {
      alert("❌ Failed to send message. Try again.");
      console.error("EmailJS error:", error);
    });
  });

});
</script>



<!-- FOOTER -->
<footer class="bg-darker py-6 text-center text-slate-400">
    © 2026 Krupali. All Rights Reserved.
</footer>

</body>
</html>
