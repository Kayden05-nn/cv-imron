<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CV - Irmron')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #34495e;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .cv-container {
            width: 100vw;
            height: 100vh;
            background: white;
            display: flex;
            box-shadow: 0 0 50px rgba(0,0,0,0.3);
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%);
            color: white;
            padding: 3rem 2rem;
            width: 35%;
            height: 100%;
            overflow-y: auto;
        }
        
        .main-content {
            padding: 3rem;
            width: 65%;
            height: 100%;
            overflow-y: auto;
            background: #f8f9fa;
        }
        
        .section-title {
            color: var(--secondary-color);
            border-bottom: 3px solid var(--secondary-color);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.4rem;
        }
        
        .profile-img-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .profile-img {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid var(--light-color);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
        }
        
        .profile-img:hover {
            transform: scale(1.05);
        }
        
        .upload-btn {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        
        .upload-btn:hover {
            background: #2980b9;
        }
        
        .skill-bar {
            height: 12px;
            background-color: #e0e0e0;
            border-radius: 6px;
            margin-bottom: 1.2rem;
            overflow: hidden;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
        }
        
        .skill-level {
            height: 100%;
            background: linear-gradient(90deg, var(--secondary-color), #2980b9);
            border-radius: 6px;
            transition: width 1s ease-in-out;
        }
        
        .timeline {
            position: relative;
            padding-left: 2.5rem;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, var(--secondary-color), #2980b9);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 2.5rem;
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            border-left: 4px solid var(--secondary-color);
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2.8rem;
            top: 1.5rem;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            border: 3px solid white;
            box-shadow: 0 0 0 3px var(--secondary-color);
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.2rem;
            padding: 0.8rem;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        
        .contact-item:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .contact-icon {
            width: 35px;
            text-align: center;
            margin-right: 12px;
            color: var(--secondary-color);
            font-size: 1.2rem;
        }
        
        .language-item, .interest-item {
            background: rgba(255,255,255,0.1);
            padding: 0.8rem 1rem;
            margin-bottom: 0.8rem;
            border-radius: 8px;
            border-left: 4px solid var(--secondary-color);
        }
        
        @media print {
            body {
                background: white;
            }
            
            .cv-container {
                box-shadow: none;
                height: auto;
            }
        }
        
        /* Scrollbar Styling */
        .sidebar::-webkit-scrollbar,
        .main-content::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track,
        .main-content::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--secondary-color);
            border-radius: 3px;
        }
        
        .main-content::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 3px;
        }
    </style>
</head>
<body>
    @yield('content')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function untuk handle upload gambar
        function handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImage').src = e.target.result;
                    
                    // Simpan ke localStorage untuk persistensi
                    localStorage.setItem('profileImage', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        }
        
        // Load gambar dari localStorage saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const savedImage = localStorage.getItem('profileImage');
            if (savedImage) {
                document.getElementById('profileImage').src = savedImage;
            }
        });
        
        // Animasi skill bars saat scroll
        function animateSkillBars() {
            const skillBars = document.querySelectorAll('.skill-level');
            skillBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 500);
            });
        }
        
        // Trigger animasi saat halaman dimuat
        window.addEventListener('load', animateSkillBars);
    </script>
</body>
</html>