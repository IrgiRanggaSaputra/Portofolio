@extends('portfolio.layout')

@section('title', 'Pengalaman - Portfolio')

@section('content')
<h1>💼 Pengalaman Profesional</h1>
<p>Perjalanan karir saya dalam industri teknologi dengan pencapaian yang terus berkembang:</p>

<div style="margin-top: 2.5rem;">
    <div class="card">
        <h3 class="card-title">Senior Web Developer</h3>
        <p class="card-subtitle">2022 - Sekarang | PT. Tech Solutions Indonesia</p>
        <p class="card-description">
            Memimpin tim development yang terdiri dari 8 developer dalam membuat aplikasi web skala enterprise. 
            Bertanggung jawab atas arsitektur sistem, code review, dan mentoring junior developer. 
            Berhasil meningkatkan produktivitas tim hingga 35% melalui optimisasi proses dan tools.
        </p>
        <div style="margin-top: 1rem; color: #b0b0c0; font-size: 0.95rem;">
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Mengembangkan aplikasi dengan Laravel, React, dan Vue.js
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Mengoptimalkan performa database dan API response time hingga 50%
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Mengelola deployment dengan Docker dan CI/CD pipeline
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Melatih dan membimbing 5 junior developer hingga level mid-level
            </div>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Full Stack Developer</h3>
        <p class="card-subtitle">2020 - 2022 | Digital Agency Pro</p>
        <p class="card-description">
            Mengembangkan website dan aplikasi web untuk klien korporat dan startup di berbagai industri. 
            Bertanggung jawab penuh dari tahap design, development, testing, hingga deployment dan maintenance.
        </p>
        <div style="margin-top: 1rem; color: #b0b0c0; font-size: 0.95rem;">
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Menyelesaikan 30+ project dengan tim yang efisien dan tepat waktu
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Mengintegrasikan payment gateway, email service, dan third-party API
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Memastikan website responsif, fast-loading, dan SEO-friendly
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Membuat dokumentasi teknis dan knowledge sharing sessions
            </div>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Junior Web Developer</h3>
        <p class="card-subtitle">2019 - 2020 | StartUp XYZ</p>
        <p class="card-description">
            Sebagai junior developer, saya belajar banyak tentang development best practices dan 
            web technologies modern dalam lingkungan startup yang dinamis dan cepat berkembang.
        </p>
        <div style="margin-top: 1rem; color: #b0b0c0; font-size: 0.95rem;">
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Mengimplementasikan fitur sesuai dengan design mockup dari designer
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Belajar dan praktik Git version control dan agile methodology
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Perbaikan bug dan maintenance website serta aplikasi
            </div>
            <div style="margin: 0.6rem 0; padding-left: 1.5rem; position: relative;">
                <span style="position: absolute; left: 0; color: #3b82f6; font-weight: bold;">✓</span>
                Berkolaborasi dengan designer, product manager, dan developer senior
            </div>
        </div>
    </div>

    <h2 style="margin-top: 3.5rem;">🎓 Pendidikan</h2>

    <div class="card">
        <h3 class="card-title">Sarjana (S1) Teknik Informatika</h3>
        <p class="card-subtitle">2015 - 2019 | Universitas XYZ</p>
        <p class="card-description">
            Program studi yang berfokus pada pengembangan perangkat lunak, algoritma komputer, 
            database design, dan networking. Lulus dengan GPA 3.7/4.0 dan menerima berbagai penghargaan akademik.
        </p>
    </div>

    <h2 style="margin-top: 3.5rem;">🏆 Sertifikasi & Penghargaan</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
        <div class="card">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">📜</div>
            <h3 class="card-title" style="margin: 0 0 0.3rem 0;">Laravel Certified Developer</h3>
            <p class="card-subtitle" style="margin: 0;">Laracasts Academy | 2023</p>
        </div>

        <div class="card">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">⭐</div>
            <h3 class="card-title" style="margin: 0 0 0.3rem 0;">Best Developer Award</h3>
            <p class="card-subtitle" style="margin: 0;">PT. Tech Solutions Indonesia | 2022</p>
        </div>

        <div class="card">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">🎖️</div>
            <h3 class="card-title" style="margin: 0 0 0.3rem 0;">JavaScript Advanced</h3>
            <p class="card-subtitle" style="margin: 0;">Udemy | 2022</p>
        </div>

        <div class="card">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">📊</div>
            <h3 class="card-title" style="margin: 0 0 0.3rem 0;">Data Analytics Masterclass</h3>
            <p class="card-subtitle" style="margin: 0;">Coursera | 2021</p>
        </div>

        <div class="card">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">🚀</div>
            <h3 class="card-title" style="margin: 0 0 0.3rem 0;">Innovation Challenge Winner</h3>
            <p class="card-subtitle" style="margin: 0;">Tech Conference 2021 | 1st Place</p>
        </div>

        <div class="card">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">💻</div>
            <h3 class="card-title" style="margin: 0 0 0.3rem 0;">AWS Cloud Associate</h3>
            <p class="card-subtitle" style="margin: 0;">Amazon Web Services | 2021</p>
        </div>
    </div>

    <h2 style="margin-top: 3.5rem;">🌍 Bahasa yang Dikuasai</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        <div style="background: rgba(50, 50, 90, 0.3); border: 1px solid rgba(59, 130, 246, 0.2); padding: 1.5rem; border-radius: 12px; text-align: center;">
            <h3 style="color: #3b82f6; margin: 0 0 0.5rem 0; font-size: 1.2rem;">🇮🇩 Indonesia</h3>
            <p style="margin: 0; color: #b0b0c0;">Native / Fluent</p>
        </div>
        <div style="background: rgba(50, 50, 90, 0.3); border: 1px solid rgba(139, 92, 246, 0.2); padding: 1.5rem; border-radius: 12px; text-align: center;">
            <h3 style="color: #8b5cf6; margin: 0 0 0.5rem 0; font-size: 1.2rem;">🇬🇧 Inggris</h3>
            <p style="margin: 0; color: #b0b0c0;">Professional / Fluent</p>
        </div>
        <div style="background: rgba(50, 50, 90, 0.3); border: 1px solid rgba(236, 72, 153, 0.2); padding: 1.5rem; border-radius: 12px; text-align: center;">
            <h3 style="color: #ec4899; margin: 0 0 0.5rem 0; font-size: 1.2rem;">🇨🇳 Mandarin</h3>
            <p style="margin: 0; color: #b0b0c0;">Basic Level</p>
        </div>
    </div>
</div>
@endsection
