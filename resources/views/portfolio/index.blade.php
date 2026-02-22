@extends('portfolio.layout')

@section('title', 'Home - Portfolio')

@section('content')
<!-- Hero Section dengan Foto -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; margin-bottom: 4rem;">
    <!-- Left Content -->
    <div>
        <p style="color: #3b82f6; font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; letter-spacing: 1px; text-transform: uppercase;">
            Welcome To My Portofolio
        </p>
        <h1 style="margin-top: 0; margin-bottom: 1.5rem; line-height: 1.2;">
            <span style="background: linear-gradient(135deg, #ffff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Irgi Rangga Saputra</span>
        </h1>
        <h2 style="margin-top: 0; margin-bottom: 1.5rem; color: #b0b0c0; font-size: 1.3rem; font-weight: 500;">
            Informatic Engineering
        </h2>
        <p style="font-size: 1.05rem; color: #b0b0c0; line-height: 1.8; margin-bottom: 2rem;">
            Saya Irgi Rangga Saputra, merupakan mahasiswa yang sedang menempuh Sarjana Teknik Informatika dengan konsentrasi Computer Network Security yang memiliki minat besar terhadap dunia teknologi informasi dan pengembangannya. 
        Selain aktif dalam kegiatan akademik, saya juga terlibat dalam berbagai organisasi dan kegiatan sosial lainnya
        </p>
        
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="/about" class="btn">Explore My Work</a>
            <a href="/contact" class="btn btn-outline">Get In Touch</a>
        </div>

        <!-- Social Links -->
        <div style="display: flex; gap: 1.5rem; margin-top: 2rem;">
            <a href="https://github.com" target="_blank" style="color: #3b82f6; text-decoration: none; font-size: 1.1rem; transition: all 0.3s;" title="GitHub">
                <svg style="width: 24px; height: 24px;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v 3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            </a>
            <a href="https://linkedin.com" target="_blank" style="color: #3b82f6; text-decoration: none; font-size: 1.1rem; transition: all 0.3s;" title="LinkedIn">
                <svg style="width: 24px; height: 24px;" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.475-2.236-1.986-2.236-1.081 0-1.722.735-2.004 1.446-.103.25-.129.599-.129.949v5.41h-3.554s.047-8.767 0-9.679h3.554v1.371c.429-.662 1.196-1.608 2.902-1.608 2.118 0 3.709 1.384 3.709 4.357v5.559zM5.337 8.855c-1.144 0-1.915-.758-1.915-1.708 0-.959.77-1.708 1.971-1.708 1.203 0 1.914.749 1.939 1.708 0 .95-.736 1.708-1.971 1.708zm1.582 11.597H3.771V9.573h3.148v10.879zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/></svg>
            </a>
            <a href="https://medium.com" target="_blank" style="color: #3b82f6; text-decoration: none; font-size: 1.1rem; transition: all 0.3s;" title="medium">
                <svg style="width: 24px; height: 24px;" fill="currentColor" viewBox="0 0 24 24"><path d="M109.2,113.8c0,62.9-24.4,113.8-54.6,113.8S0,176.7,0,113.8,24.4,0,54.6,0,109.2,50.9,109.2,113.8Z"/>
  <path d="M305.6,113.8c0,59.2-12.7,107.1-28.3,107.1s-28.3-47.9-28.3-107.1,12.7-107.1,28.3-107.1,28.3,47.9,28.3,107.1Z"/>
        </div>
    </div>

    <!-- Right - Photo Section -->
    <div style="position: relative; display: flex; justify-content: center;">
        <!-- Decorative Background -->
        <div style="position: absolute; width: 350px; height: 350px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1)); border-radius: 30px; filter: blur(40px); z-index: 0;"></div>
        
        <!-- Photo Container -->
        <div style="position: relative; z-index: 1;">
            <!-- Gradient Border -->
            <div style="position: relative; width: 280px; height: 380px; border-radius: 20px; padding: 3px; background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899); animation: fadeInUp 0.8s ease-out;">
                <!-- Photo -->
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1e3a5f, #2a1f4f); border-radius: 17px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    @if(file_exists(public_path('images/irgi.jpg')))
                        <img src="{{ asset('images/irgi.jpg') }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <!-- Placeholder -->
                        <div style="text-align: center; color: #b0b0c0;">
                            <div style="font-size: 5rem; margin-bottom: 1rem;">📸</div>
                            <p style="font-size: 0.95rem; padding: 0 1rem;">
                                Upload Foto Anda di<br>
                                <code style="color: #3b82f6; background: rgba(59, 130, 246, 0.2); padding: 0.3rem 0.6rem; border-radius: 4px; font-size: 0.85rem;">public/images/profile.jpg</code>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Navigation Cards -->
<h2 style="text-align: center; margin: 3rem 0 2rem 0;">🎯 Jelajahi Portfolio Saya</h2>
<div class="hero-grid">
    <div class="feature-box">
        <div class="feature-icon">📚</div>
        <h3 class="feature-title">Tentang Saya</h3>
        <p class="feature-text">Pelajari lebih lanjut tentang latar belakang, passion, dan nilai-nilai yang mendorong saya.</p>
        <a href="/about" style="color: #3b82f6; text-decoration: none; font-weight: 700; transition: all 0.3s ease; display: inline-block;">Baca Selengkapnya →</a>
    </div>
    
    <div class="feature-box">
        <div class="feature-icon">🎯</div>
        <h3 class="feature-title">Kegiatan & Proyek</h3>
        <p class="feature-text">Jelajahi proyek-proyek menarik dan kegiatan yang telah saya selesaikan dengan dedikasi penuh.</p>
        <a href="/activities" style="color: #3b82f6; text-decoration: none; font-weight: 700; transition: all 0.3s ease; display: inline-block;">Lihat Kegiatan →</a>
    </div>
    
    <div class="feature-box">
        <div class="feature-icon">💼</div>
        <h3 class="feature-title">Pengalaman & Skill</h3>
        <p class="feature-text">Ketahui pengalaman profesional dan keahlian yang saya miliki dalam industri teknologi.</p>
        <a href="/experience" style="color: #3b82f6; text-decoration: none; font-weight: 700; transition: all 0.3s ease; display: inline-block;">Lihat Pengalaman →</a>
    </div>
</div>

<!-- Skills Section -->
<div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255, 255, 255, 0.1);">
    <h2 style="text-align: center; margin-top: 0;">⭐ Keahlian Utama</h2>
    <div class="skills-container" style="max-width: 900px; margin: 2rem auto;">
        <span class="skill-tag">HTML & CSS</span>
        <span class="skill-tag">JavaScript</span>
        <span class="skill-tag">PHP & Laravel</span>
        <span class="skill-tag">React & Vue.js</span>
        <span class="skill-tag">MySQL & PostgreSQL</span>
        <span class="skill-tag">RESTful API</span>
        <span class="skill-tag">Git & GitHub</span>
        <span class="skill-tag">Docker</span>
    </div>
</div>

<style>
    @media (max-width: 1024px) {
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
