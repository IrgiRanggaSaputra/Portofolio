@extends('portfolio.layout')

@section('title', 'Kontak - Portfolio')

@section('content')
<h1>📮 Hubungi Saya</h1>
<p style="font-size: 1.05rem; margin-bottom: 2rem;">
    Saya selalu terbuka untuk diskusi menarik, kolaborasi proyek, atau hanya sekadar berbagi pengalaman. 
    Silakan hubungi saya melalui salah satu cara di bawah ini:
</p>

<div class="contact-info">
    <div class="contact-item">
        <div class="contact-icon">📧</div>
        <p class="contact-label">Email</p>
        <a href="mailto:you@example.com" class="contact-value">you@example.com</a>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">📱</div>
        <p class="contact-label">WhatsApp</p>
        <a href="https://wa.me/62812345678" target="_blank" class="contact-value">+62 812-345-678</a>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">💼</div>
        <p class="contact-label">LinkedIn</p>
        <a href="https://linkedin.com/in/yourprofile" target="_blank" class="contact-value">linkedin.com/in/yourprofile</a>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">🐙</div>
        <p class="contact-label">GitHub</p>
        <a href="https://github.com/yourprofile" target="_blank" class="contact-value">github.com/yourprofile</a>
    </div>

    <div class="contact-item">
        <div class="contact-icon">𝕏</div>
        <p class="contact-label">Twitter/X</p>
        <a href="https://twitter.com/yourprofile" target="_blank" class="contact-value">@yourprofile</a>
    </div>

    <div class="contact-item">
        <div class="contact-icon">🌐</div>
        <p class="contact-label">Website</p>
        <a href="https://www.yourwebsite.com" target="_blank" class="contact-value">yourwebsite.com</a>
    </div>
</div>

<h2>✉️ Kirim Pesan Langsung</h2>
<p>Isi form di bawah ini dan saya akan menghubungi Anda secepatnya (biasanya dalam 24 jam):</p>

<form style="max-width: 700px; margin: 2.5rem 0;" id="contactForm">
    <div class="form-group">
        <label for="name">Nama Lengkap <span style="color: #ec4899;">*</span></label>
        <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required>
    </div>

    <div class="form-group">
        <label for="email">Email <span style="color: #ec4899;">*</span></label>
        <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
            <label for="phone">Nomor Telepon</label>
            <input type="tel" id="phone" name="phone" placeholder="+62...">
        </div>

        <div class="form-group">
            <label for="subject">Subjek <span style="color: #ec4899;">*</span></label>
            <input type="text" id="subject" name="subject" placeholder="Topik utama pesan" required>
        </div>
    </div>

    <div class="form-group">
        <label for="message">Pesan <span style="color: #ec4899;">*</span></label>
        <textarea id="message" name="message" rows="6" placeholder="Tulis pesan Anda di sini..." required></textarea>
    </div>

    <button type="submit" class="btn">Kirim Pesan</button>
</form>

<div class="highlight-box">
    <h3 style="margin-top: 0;">📍 Lokasi & Timezone</h3>
    <p style="margin-bottom: 0.5rem; color: #b0b0c0;">
        <strong style="color: #e0e0e0;">Jakarta, Indonesia</strong><br>
        Timezone: <strong style="color: #e0e0e0;">WIB (UTC+7)</strong><br>
        Tersedia untuk konsultasi online dan offline
    </p>
</div>

<div class="highlight-box" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.15), rgba(139, 92, 246, 0.15)); border-left-color: #ec4899;">
    <h3 style="margin-top: 0; color: #ec4899;">⚡ Response Time</h3>
    <p style="margin-bottom: 0; color: #b0b0c0;">
        Biasanya saya merespons pesan dalam 24 jam. Untuk pertanyaan mendesak atau urgent, 
        hubungi saya melalui WhatsApp untuk response yang lebih cepat.
    </p>
</div>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;
        
        // Send to WhatsApp
        const whatsappMessage = `Halo, saya ${name}%0A%0AEmail: ${email}%0A${phone ? 'Telepon: ' + phone + '%0A' : ''}Subjek: ${subject}%0A%0APesan:%0A${message}`;
        const whatsappUrl = `https://wa.me/62812345678?text=${whatsappMessage}`;
        
        window.open(whatsappUrl, '_blank');
        
        // Reset form
        this.reset();
        alert('Terima kasih! Pesan akan dikirim melalui WhatsApp. Saya akan segera merespons pesan Anda.');
    });
</script>
@endsection
