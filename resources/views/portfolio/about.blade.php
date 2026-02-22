@extends('portfolio.layout')

@section('title', 'Tentang Saya - Portfolio')

@section('content')
<h1>� Tentang Saya</h1>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin: 2.5rem 0; align-items: start;">
    <div>
        <h2 style="margin-top: 0;">Siapa Saya?</h2>
        <p>
            Nama saya adalah <strong style="color: #3b82f6;">Anda</strong>, seorang web developer profesional dan passionate 
            dalam dunia teknologi. Saya memiliki dedikasi tinggi untuk menciptakan solusi digital yang tidak hanya fungsional 
            tetapi juga memberikan pengalaman pengguna yang luar biasa.
        </p>
        
        <h3>🎯 Visi & Misi</h3>
        <p>
            Visi saya adalah menjadi seorang professional yang dapat menciptakan solusi teknologi yang bermakna dan berdampak 
            positif bagi masyarakat. Saya percaya bahwa teknologi harus digunakan untuk meningkatkan kualitas hidup dan efisiensi 
            dalam berbagai aspek kehidupan.
        </p>
        
        <h3>💡 Nilai-Nilai Saya</h3>
        <ul style="color: #b0b0c0; line-height: 2;">
            <li>Integritas dan Kejujuran</li>
            <li>Pembelajaran Berkelanjutan</li>
            <li>Kolaborasi Efektif</li>
            <li>Inovasi dan Kreativitas</li>
            <li>Kualitas Kerja yang Tinggi</li>
        </ul>
    </div>
    
    <div>
        <h2 style="margin-top: 0;">🔧 Keahlian Utama</h2>
        
        <h3 style="margin-top: 1rem;">💻 Bahasa Pemrograman</h3>
        <div class="skills-container">
            <span class="skill-tag">PHP</span>
            <span class="skill-tag">JavaScript</span>
            <span class="skill-tag">Python</span>
            <span class="skill-tag">SQL</span>
        </div>
        
        <h3>🚀 Framework & Tools</h3>
        <div class="skills-container">
            <span class="skill-tag">Laravel</span>
            <span class="skill-tag">React</span>
            <span class="skill-tag">Vue.js</span>
            <span class="skill-tag">Tailwind CSS</span>
            <span class="skill-tag">Git</span>
        </div>
        
        <h3>🤝 Soft Skills</h3>
        <div class="skills-container">
            <span class="skill-tag">Komunikasi</span>
            <span class="skill-tag">Problem Solving</span>
            <span class="skill-tag">Leadership</span>
            <span class="skill-tag">Time Management</span>
            <span class="skill-tag">Team Work</span>
        </div>
    </div>
</div>

<div class="highlight-box">
    <h3 style="margin-top: 0;">✨ Fun Fact</h3>
    <p style="margin-bottom: 0; color: #b0b0c0;">
        Di luar dunia coding, saya menyukai membaca, traveling, dan mengeksplorasi budaya baru. 
        Saya percaya bahwa pengalaman di luar pekerjaan membantu mengembangkan perspektif dan kreativitas yang lebih baik.
    </p>
</div>
@endsection
