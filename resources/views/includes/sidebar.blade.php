<div class="sidebar-content">
    <!-- Profile Image dengan Upload -->
    <div class="profile-img-container">
        <img src="{{ asset('images/imron.png') }}" alt="Profile" class="profile-img" id="profileImage">
        <div>
            <input type="file" id="imageUpload" accept="image/*" style="display: none;" onchange="handleImageUpload(event)">
           
        </div>
    </div>
    
    <!-- Contact Information -->
    <h4 class="mb-4 border-bottom pb-2"><i class="fas fa-address-book me-2"></i>Kontak</h4>
    
    <div class="contact-item">
        <div class="contact-icon">
            <i class="fas fa-phone"></i>
        </div>
        <div>+62 812-3456-7890</div>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <div>irmron@example.com</div>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <div>Pati, Indonesia</div>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">
            <i class="fab fa-linkedin"></i>
        </div>
        <div>linkedin.com/in/irmron</div>
    </div>
    
    <div class="contact-item">
        <div class="contact-icon">
            <i class="fab fa-github"></i>
        </div>
        <div>github.com/irmron</div>
    </div>
    
    <!-- Languages -->
    <h4 class="mt-5 mb-3 border-bottom pb-2"><i class="fas fa-language me-2"></i>Bahasa</h4>
    <div class="language-item">
        <x-skill-bar skill="Indonesia" level="100" />
    </div>
    <div class="language-item">
        <x-skill-bar skill="Inggris" level="55" />
    </div>
    <div class="language-item">
        <x-skill-bar skill="Jawa" level="90" />
    </div>
    
    <!-- Interests -->
    <h4 class="mt-5 mb-3 border-bottom pb-2"><i class="fas fa-heart me-2"></i>Minat</h4>
    <div class="interest-item">
        <i class="fas fa-code me-2"></i> Pemrograman
    </div>
    <div class="interest-item">
        <i class="fas fa-book me-2"></i> Membaca
    </div>
    <div class="interest-item">
        <i class="fas fa-music me-2"></i> Musik
    </div>
    <div class="interest-item">
        <i class="fas fa-plane me-2"></i> Traveling
    </div>
    <div class="interest-item">
        <i class="fas fa-camera me-2"></i> Fotografi
    </div>
</div>