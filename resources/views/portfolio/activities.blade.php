@extends('portfolio.layout')

@section('title', 'Kegiatan - Portfolio')

@section('content')
<!-- Hero Section -->
<div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 4rem; align-items: start; margin-bottom: 4rem;">
    <!-- Left Content -->
    <div>
        <p style="color: #ec4899; font-size: 0.9rem; font-weight: 700; margin-bottom: 1rem; letter-spacing: 2px; text-transform: uppercase;">
            📰 Kegiatan
        </p>
        <h1 style="margin-top: 0; margin-bottom: 1.5rem; line-height: 1.2; font-size: 2.8rem;">
            Kegiatan Terbaru &<br>
            <span style="background: linear-gradient(135deg, #ec4899, #f97316); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Terupdate</span>
        </h1>
        <p style="font-size: 1.05rem; color: #b0b0c0; line-height: 1.8; margin-bottom: 2rem;">
            Kegiatan terbaru mencakup berbagai aktivitas mulai dari IT project development, workshop, kegiatan sosial, 
            hingga event kolaborasi yang saya ikuti di Sekolah Tinggi Teknologi dalam bidang pendidikan, kerja sama, dan lainnya.
        </p>
        
        <!-- Navigation Arrows -->
        <div style="display: flex; gap: 1rem;">
            <button style="width: 45px; height: 45px; border-radius: 50%; background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3); color: #3b82f6; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s; font-size: 1.2rem;">←</button>
            <button style="width: 45px; height: 45px; border-radius: 50%; background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3); color: #3b82f6; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s; font-size: 1.2rem;">→</button>
        </div>
    </div>

    <!-- Right - Activities Cards Grid -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem;">
        <!-- Activity Card 1 -->
        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(107, 114, 128, 0.3), rgba(107, 114, 128, 0.5)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect fill=%22%23404040%22 width=%22400%22 height=%22300%22/><circle cx=%2200%22 cy=%220%22 r=%22100%22 fill=%22%23606060%22/><circle cx=%22400%22 cy=%22300%22 r=%22150%22 fill=%22%23606060%22/></svg>'); background-size: cover;">
                <div style="position: absolute; bottom: 15px; left: 15px; background: linear-gradient(135deg, #f97316, #ec4899); padding: 0.6rem 1.2rem; border-radius: 6px; font-weight: 700; font-size: 0.85rem; color: white;">
                    27 JANUARI 2026
                </div>
            </div>
            <div style="padding: 1.5rem;">
                <div style="display: flex; gap: 1rem; margin-bottom: 0.8rem; font-size: 0.85rem;">
                    <span style="color: #b0b0c0;">👤 ADMIN</span>
                    <span style="color: #b0b0c0;">📁 BERITA</span>
                </div>
                <h3 class="card-title" style="margin: 0 0 1rem 0; line-height: 1.4;">Workshop Web Development Fundamental</h3>
                <a href="#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                    LIHAT SELENGKAPNYA →
                </a>
            </div>
        </div>

        <!-- Activity Card 2 -->
        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(107, 114, 128, 0.3), rgba(107, 114, 128, 0.5)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect fill=%22%23303030%22 width=%22400%22 height=%22300%22/><polygon points=%22200,50 350,250 50,250%22 fill=%22%23606060%22/></svg>'); background-size: cover;">
                <div style="position: absolute; bottom: 15px; left: 15px; background: linear-gradient(135deg, #f97316, #ec4899); padding: 0.6rem 1.2rem; border-radius: 6px; font-weight: 700; font-size: 0.85rem; color: white;">
                    25 JANUARI 2026
                </div>
            </div>
            <div style="padding: 1.5rem;">
                <div style="display: flex; gap: 1rem; margin-bottom: 0.8rem; font-size: 0.85rem;">
                    <span style="color: #b0b0c0;">👤 ADMIN</span>
                    <span style="color: #b0b0c0;">📁 BERITA</span>
                </div>
                <h3 class="card-title" style="margin: 0 0 1rem 0; line-height: 1.4;">Bakti Sosial Pendidikan di Desa Terpencil</h3>
                <a href="#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                    LIHAT SELENGKAPNYA →
                </a>
            </div>
        </div>

        <!-- Activity Card 3 -->
        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(107, 114, 128, 0.3), rgba(107, 114, 128, 0.5)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect fill=%22%23252525%22 width=%22400%22 height=%22300%22/><circle cx=%22200%22 cy=%22150%22 r=%2280%22 fill=%22%23555%22/></svg>'); background-size: cover;">
                <div style="position: absolute; bottom: 15px; left: 15px; background: linear-gradient(135deg, #f97316, #ec4899); padding: 0.6rem 1.2rem; border-radius: 6px; font-weight: 700; font-size: 0.85rem; color: white;">
                    20 JANUARI 2026
                </div>
            </div>
            <div style="padding: 1.5rem;">
                <div style="display: flex; gap: 1rem; margin-bottom: 0.8rem; font-size: 0.85rem;">
                    <span style="color: #b0b0c0;">👤 ADMIN</span>
                    <span style="color: #b0b0c0;">📁 PROJECT IT</span>
                </div>
                <h3 class="card-title" style="margin: 0 0 1rem 0; line-height: 1.4;">Peluncuran Portal Akademik STTDEV</h3>
                <a href="#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                    LIHAT SELENGKAPNYA →
                </a>
            </div>
        </div>

        <!-- Activity Card 4 -->
        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(107, 114, 128, 0.3), rgba(107, 114, 128, 0.5)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect fill=%22%23353535%22 width=%22400%22 height=%22300%22/><rect x=%2250%22 y=%2250%22 width=%22300%22 height=%22200%22 fill=%22%23555%22/></svg>'); background-size: cover;">
                <div style="position: absolute; bottom: 15px; left: 15px; background: linear-gradient(135deg, #f97316, #ec4899); padding: 0.6rem 1.2rem; border-radius: 6px; font-weight: 700; font-size: 0.85rem; color: white;">
                    15 JANUARI 2026
                </div>
            </div>
            <div style="padding: 1.5rem;">
                <div style="display: flex; gap: 1rem; margin-bottom: 0.8rem; font-size: 0.85rem;">
                    <span style="color: #b0b0c0;">👤 ADMIN</span>
                    <span style="color: #b0b0c0;">📁 KEGIATAN</span>
                </div>
                <h3 class="card-title" style="margin: 0 0 1rem 0; line-height: 1.4;">Seminar Karir Global dengan Industry Expert</h3>
                <a href="#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                    LIHAT SELENGKAPNYA →
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .activity-card {
        background: rgba(50, 50, 90, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s ease;
        animation: slideDown 0.6s ease-out;
    }
    
    .activity-card:hover {
        background: rgba(50, 50, 90, 0.5);
        border-color: rgba(249, 115, 22, 0.3);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(249, 115, 22, 0.15);
    }
    
    .activity-image {
        position: relative;
        width: 100%;
        padding-bottom: 100%;
        overflow: hidden;
        background-size: cover !important;
        background-position: center !important;
    }
    
    .activity-image::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.4);
    }
</style>

<!-- All Activities Section -->
<div style="margin-top: 5rem; padding-top: 3rem; border-top: 1px solid rgba(255, 255, 255, 0.1);">
    <h2 style="text-align: center; margin-top: 0;">📚 Semua Kegiatan & Proyek</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2.5rem; margin-top: 3rem;">
        <!-- All Activities List -->
        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(249, 115, 22, 0.3), rgba(236, 72, 153, 0.3)); display: flex; align-items: center; justify-content: center;">
                <div style="font-size: 3rem;">💻</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: #f97316; font-size: 0.85rem; font-weight: 700; margin: 0 0 0.5rem 0;">PROJECT IT</p>
                <h3 class="card-title" style="margin: 0 0 0.8rem 0; line-height: 1.4;">Sistem Manajemen Inventori</h3>
                <p style="color: #b0b0c0; font-size: 0.9rem; margin: 0 0 1rem 0;">Aplikasi web untuk mengelola inventori barang dengan fitur laporan real-time.</p>
                <a href="/activities#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem;">LIHAT DETAIL →</a>
            </div>
        </div>

        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(139, 92, 246, 0.3)); display: flex; align-items: center; justify-content: center;">
                <div style="font-size: 3rem;">🎓</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: #3b82f6; font-size: 0.85rem; font-weight: 700; margin: 0 0 0.5rem 0;">WORKSHOP</p>
                <h3 class="card-title" style="margin: 0 0 0.8rem 0; line-height: 1.4;">Workshop React Advanced</h3>
                <p style="color: #b0b0c0; font-size: 0.9rem; margin: 0 0 1rem 0;">Workshop intensif tentang advanced React patterns dan best practices.</p>
                <a href="/activities#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem;">LIHAT DETAIL →</a>
            </div>
        </div>

        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.3), rgba(34, 197, 94, 0.3)); display: flex; align-items: center; justify-content: center;">
                <div style="font-size: 3rem;">🤝</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: #10b981; font-size: 0.85rem; font-weight: 700; margin: 0 0 0.5rem 0;">SOSIAL</p>
                <h3 class="card-title" style="margin: 0 0 0.8rem 0; line-height: 1.4;">Program Mentoring Pelajar</h3>
                <p style="color: #b0b0c0; font-size: 0.9rem; margin: 0 0 1rem 0;">Memberikan mentoring gratis kepada pelajar SMA untuk persiapan beasiswa.</p>
                <a href="/activities#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem;">LIHAT DETAIL →</a>
            </div>
        </div>

        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.3), rgba(139, 92, 246, 0.3)); display: flex; align-items: center; justify-content: center;">
                <div style="font-size: 3rem;">📱</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: #a855f7; font-size: 0.85rem; font-weight: 700; margin: 0 0 0.5rem 0;">APLIKASI</p>
                <h3 class="card-title" style="margin: 0 0 0.8rem 0; line-height: 1.4;">Mobile App E-Commerce</h3>
                <p style="color: #b0b0c0; font-size: 0.9rem; margin: 0 0 1rem 0;">Aplikasi mobile untuk platform e-commerce dengan fitur payment terintegrasi.</p>
                <a href="/activities#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem;">LIHAT DETAIL →</a>
            </div>
        </div>

        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.3), rgba(236, 72, 153, 0.3)); display: flex; align-items: center; justify-content: center;">
                <div style="font-size: 3rem;">🎯</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: #ef4444; font-size: 0.85rem; font-weight: 700; margin: 0 0 0.5rem 0;">SEMINAR</p>
                <h3 class="card-title" style="margin: 0 0 0.8rem 0; line-height: 1.4;">Tech Talks: Future of AI</h3>
                <p style="color: #b0b0c0; font-size: 0.9rem; margin: 0 0 1rem 0;">Seminar diskusi tentang masa depan AI dalam industri teknologi Indonesia.</p>
                <a href="/activities#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem;">LIHAT DETAIL →</a>
            </div>
        </div>

        <div class="activity-card">
            <div class="activity-image" style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.3), rgba(59, 130, 246, 0.3)); display: flex; align-items: center; justify-content: center;">
                <div style="font-size: 3rem;">🌍</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: #0ea5e9; font-size: 0.85rem; font-weight: 700; margin: 0 0 0.5rem 0;">KEMITRAAN</p>
                <h3 class="card-title" style="margin: 0 0 0.8rem 0; line-height: 1.4;">Global Tech Partnership</h3>
                <p style="color: #b0b0c0; font-size: 0.9rem; margin: 0 0 1rem 0;">Kerjasama dengan perusahaan teknologi global untuk inovasi berkelanjutan.</p>
                <a href="/activities#" style="color: #3b82f6; text-decoration: none; font-weight: 700; font-size: 0.9rem;">LIHAT DETAIL →</a>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 1024px) {
        div[style*="grid-template-columns: 1fr 1.5fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
