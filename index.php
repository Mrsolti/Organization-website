<?php
// Any backend PHP logic if required
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDC Kaski | Community Development Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        .section-bg { background-color: #f5f8fc; }
        .footer-bg { background-color: #12306b; }
        .hero-bg {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('hero-bg.jpg') center/cover no-repeat;
        }
        .stat-number { font-size: 2.8rem; font-weight: bold; color: #12306b; }
        .hover-card:hover { transform: translateY(-5px); transition: 0.3s; }
    </style>
</head>
<body class="text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
            <a href="index.php" class="flex items-center">
                <img src="img/office logo.png" alt="CDC Kaski Logo" class="h-27 w-auto">
            </a>
            <ul class="hidden md:flex space-x-6 text-gray-700 font-medium">
                <li><a href="#about" class="hover:text-blue-700">About</a></li>
                <li><a href="#mission" class="hover:text-blue-700">Mission</a></li>
                <li><a href="#programs" class="hover:text-blue-700">Programs</a></li>
                <li><a href="#impact" class="hover:text-blue-700">Impact</a></li>
                <li><a href="#stories" class="hover:text-blue-700">Stories</a></li>
                <li><a href="#news" class="hover:text-blue-700">News</a></li>
                <li><a href="#team" class="hover:text-blue-700">Team</a></li>
                <li><a href="#documents" class="hover:text-blue-700">Documents</a></li>
                <li><a href="#contact" class="hover:text-blue-700">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative text-white text-center overflow-hidden" style="background: #222;" data-aos="fade-up">
        <div class="relative flex flex-col items-center justify-center min-h-[28rem] w-full">
            <div id="gallery-hero" class="w-full h-[28rem] flex items-center justify-center relative">
                <img id="gallery-hero-img" src="img" alt="Gallery Image" class="w-full h-full object-cover object-center transition-all duration-700 rounded-none cursor-zoom-in" style="max-height:28rem;" />
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 bg-black/60 px-6 py-3 rounded shadow-lg min-w-[300px]">
                    <h2 id="gallery-hero-caption" class="text-2xl font-bold mb-1">Safe Home Construction</h2>
                    <p id="gallery-hero-desc" class="text-base">Building disaster-resilient homes for families in need.</p>
                </div>
                <button id="gallery-prev" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/80 text-white rounded-full w-10 h-10 flex items-center justify-center z-20"><i class="fa fa-chevron-left"></i></button>
                <button id="gallery-next" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/80 text-white rounded-full w-10 h-10 flex items-center justify-center z-20"><i class="fa fa-chevron-right"></i></button>
            </div>
            <!-- Lightbox Modal -->
            <div id="gallery-lightbox" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 hidden">
                <div class="relative">
                    <img id="lightbox-img" src="" alt="Gallery Large" class="max-h-[80vh] max-w-[90vw] rounded shadow-lg" />
                    <button id="lightbox-close" class="absolute top-2 right-2 bg-black/70 hover:bg-black/90 text-white rounded-full w-10 h-10 flex items-center justify-center text-2xl"><i class="fa fa-times"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 section-bg" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4 text-blue-900">About Us</h2>
            <p class="text-lg text-gray-600 leading-relaxed max-w-3xl mx-auto mb-6">CDC Kaski is a registered non-profit organization dedicated to improving the lives of vulnerable communities in Kaski District by building safe homes, empowering women, and enabling sustainable livelihoods.</p>
            <div class="grid md:grid-cols-3 gap-8 mt-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold text-blue-800 mb-2">Our Mission</h3>
                    <p class="text-gray-600">To enable safe housing and resilient communities for everyone in Kaski.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold text-blue-800 mb-2">Our Vision</h3>
                    <p class="text-gray-600">A Kaski district where every family lives with dignity and security.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold text-blue-800 mb-2">Our Values</h3>
                    <ul class="text-gray-600 text-left list-disc list-inside">
                        <li>Integrity & Transparency</li>
                        <li>Community Empowerment</li>
                        <li>Inclusiveness</li>
                        <li>Sustainability</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section id="mission" class="py-16 bg-white" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4">Our Mission & Vision</h2>
            <div class="grid md:grid-cols-2 gap-6 mt-8">
                <div class="bg-gray-50 p-6 rounded-lg shadow hover-card">
                    <h3 class="text-xl font-semibold text-blue-800 mb-2">Mission</h3>
                    <p class="text-gray-600">To enable safe housing and resilient communities for everyone in Kaski.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow hover-card">
                    <h3 class="text-xl font-semibold text-blue-800 mb-2">Vision</h3>
                    <p class="text-gray-600">A Kaski district where every family lives with dignity and security.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-16 section-bg" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-10">Our Programs</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <i class="fa-solid fa-house text-blue-700 text-3xl mb-3"></i>
                    <h3 class="text-xl font-semibold mb-2">Safe Housing</h3>
                    <p class="text-gray-600">Constructing permanent, disaster-resilient homes for needy families.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <i class="fa-solid fa-users text-blue-700 text-3xl mb-3"></i>
                    <h3 class="text-xl font-semibold mb-2">Community Empowerment</h3>
                    <p class="text-gray-600">Training programs for women, youth, and farmers to enhance livelihoods.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <i class="fa-solid fa-hand-holding-heart text-blue-700 text-3xl mb-3"></i>
                    <h3 class="text-xl font-semibold mb-2">Disaster Relief</h3>
                    <p class="text-gray-600">Immediate support for families affected by floods, landslides, and crises.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section id="impact" class="py-16 bg-white" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-10">Our Impact</h2>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-gray-50 p-6 rounded-lg shadow">
                    <div class="stat-number" data-count="500">0+</div>
                    <p class="text-gray-600">Homes Built</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow">
                    <div class="stat-number" data-count="1200">0+</div>
                    <p class="text-gray-600">Families Supported</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow">
                    <div class="stat-number" data-count="50">0+</div>
                    <p class="text-gray-600">Volunteers</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow">
                    <div class="stat-number" data-count="10">0+</div>
                    <p class="text-gray-600">Years Service</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stories Section -->
    <section id="stories" class="py-16 section-bg" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-8">Success Stories</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <img src="story1.jpg" class="rounded mb-4" alt="Story">
                    <h3 class="text-xl font-semibold mb-2">A New Beginning</h3>
                    <p class="text-gray-600">A displaced family in Kaski found new hope after getting a safe home.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <img src="story2.jpg" class="rounded mb-4" alt="Story">
                    <h3 class="text-xl font-semibold mb-2">Empowered Women</h3>
                    <p class="text-gray-600">Skills training helped women start small businesses successfully.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="py-16 bg-white" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-8">Latest News</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-gray-50 p-6 rounded-lg shadow hover-card">
                    <h3 class="font-semibold mb-2">Flood Relief 2025</h3>
                    <p class="text-gray-600">We provided emergency shelter kits to 200 affected families.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow hover-card">
                    <h3 class="font-semibold mb-2">Volunteer Program</h3>
                    <p class="text-gray-600">Join us to make real impact in Kaski communities.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow hover-card">
                    <h3 class="font-semibold mb-2">Women Empowerment</h3>
                    <p class="text-gray-600">Entrepreneurship training for 50 rural women launched.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <!-- Testimonials Section -->
    <section id="testimonials" class="py-16 section-bg" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-8 text-blue-900">What People Say</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-gray-700 italic mb-4">“CDC Kaski gave us hope and a new home after the disaster. We are forever grateful!”</p>
                    <div class="flex items-center justify-center gap-3">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-12 h-12 rounded-full" alt="Testimonial">
                        <span class="font-semibold text-blue-800">Maya Gurung</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-gray-700 italic mb-4">“Their women empowerment program changed my life. I started my own business!”</p>
                    <div class="flex items-center justify-center gap-3">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" class="w-12 h-12 rounded-full" alt="Testimonial">
                        <span class="font-semibold text-blue-800">Ramesh Thapa</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="team" class="py-16 section-bg" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-8">Our Team</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <img src="team1.jpg" class="w-24 h-24 mx-auto rounded-full mb-3" alt="Team">
                    <h3 class="font-semibold">Ram Bahadur</h3>
                    <p class="text-gray-600 text-sm">Executive Director</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <img src="team2.jpg" class="w-24 h-24 mx-auto rounded-full mb-3" alt="Team">
                    <h3 class="font-semibold">Sita Gurung</h3>
                    <p class="text-gray-600 text-sm">Program Coordinator</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover-card">
                    <img src="team3.jpg" class="w-24 h-24 mx-auto rounded-full mb-3" alt="Team">
                    <h3 class="font-semibold">Hari Khadka</h3>
                    <p class="text-gray-600 text-sm">Finance Manager</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Documents Section -->
    <section id="documents" class="py-16 bg-white" data-aos="fade-up">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-6">Official Documents</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white p-4 rounded shadow flex flex-col items-center">
                    <img src="img/darta1.jpg" alt="Registration Document" class="w-32 h-32 object-cover rounded mb-2 border">
                    <h3 class="font-semibold mb-1">Registration Certificate</h3>
                    <a href="img/darta2.pdf" target="_blank" class="text-blue-700 underline text-sm">View PDF</a>
                </div>
              
                <div class="bg-white p-4 rounded shadow flex flex-col items-center">
                    <img src="img/pan office.jpg" alt="Authorization" class="w-32 h-32 object-cover rounded mb-2 border">
                    <h3 class="font-semibold mb-1">PAN </h3>
                    <a href="img/pan office.pdf" target="_blank" class="text-blue-700 underline text-sm">View PDF</a>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer Section -->
    <!-- Donation Section -->
    <section id="donate" class="py-16 bg-white" data-aos="fade-up">
        <div class="max-w-2xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4 text-blue-900">Support Our Mission</h2>
            <p class="text-lg text-gray-700 mb-6">Your donation helps us build homes, empower communities, and provide relief to those in need. Scan the QR code below to donate directly to CDC Kaski.</p>
            <div class="flex flex-col items-center">
                <img src="img/qr.jpg" alt="CDC Kaski Donation QR Code" class="w-56 h-56 object-contain border-2 border-gray-300 rounded-lg shadow mb-4 bg-white" />
                <span class="text-gray-500 text-sm">Scan to donate</span>
            </div>
        </div>
    </section>
    <footer class="footer-bg text-gray-200 py-8">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-4 gap-8 text-left">
            <div>
                <img src="img/office logo.png" alt="CDC Kaski Logo" class="h-14 mb-3">
                <p class="text-sm">CDC Kaski is a non-profit organization working for community development, disaster relief, and empowerment in Kaski District.</p>
            </div>
            <div>
                <h3 class="font-bold mb-2">Quick Links</h3>
                <ul class="space-y-1">
                    <li><a href="#about" class="hover:underline">About</a></li>
                    <li><a href="#programs" class="hover:underline">Programs</a></li>
                    <li><a href="#impact" class="hover:underline">Impact</a></li>
                    <li><a href="#contact" class="hover:underline">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold mb-2">Contact</h3>
                <p class="text-sm">Pokhara, Kaski, Nepal<br>Email: habitatshiva@yahoo.com<br>Phone: +977-061-452056</p>
            </div>
            <div>
                <h3 class="font-bold mb-2">Follow Us</h3>
                <div class="flex space-x-4 mt-2">
                    <a href="#" class="hover:text-white"><i class="fab fa-facebook text-xl"></i></a>
                    <a href="#" class="hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                    <a href="#" class="hover:text-white"><i class="fab fa-instagram text-xl"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center text-xs text-gray-400 mt-8">&copy; <?php echo date("Y"); ?> CDC Kaski. All rights reserved.</div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    // Smooth and fast impact number count-up animation
    function animateCountUp(el, target, duration = 900) {
        let start = 0;
        const startTime = performance.now();
        function update(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const value = Math.floor(progress * target);
            el.textContent = value + '+';
            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = target + '+';
            }
        }
        requestAnimationFrame(update);
    }
    function runImpactCounters() {
        document.querySelectorAll('.stat-number').forEach(el => {
            const target = parseInt(el.getAttribute('data-count'));
            if (target && el.textContent === '0+') {
                animateCountUp(el, target);
            }
        });
    }
    // Run immediately on page load
    window.addEventListener('DOMContentLoaded', runImpactCounters);
    AOS.init({ duration: 1000, once: true });
    // =============================
    // HERO SLIDESHOW IMAGES - EDIT BELOW
    // To add a new image, copy one of the objects and update src, caption, and desc.
    // Example:
    // {
    //   src: 'img/your-image.jpg',
    //   caption: 'Your Caption',
    //   desc: 'Your Description.'
    // },
    const galleryImages = [
        {
            src: 'img/111.jpg',
            caption: 'Safe Home Construction',
            desc: 'Building disaster-resilient homes for families in need.'
        },
        {
            src: 'img/DSC02639.jpg',
            caption: 'Community Training',
            desc: 'Empowering women and youth through skills training.'
        },
        {
            src: 'img/DSC02640.jpg',
            caption: 'Disaster Relief',
            desc: 'Providing emergency support to affected communities.'
        },
        {
            src: 'img/DSC02641.jpg',
            caption: 'Field Visit',
            desc: 'Our team working directly with local families.'
        }
    ];
    let galleryIdx = 0;
    const imgEl = document.getElementById('gallery-hero-img');
    const captionEl = document.getElementById('gallery-hero-caption');
    const descEl = document.getElementById('gallery-hero-desc');
    const prevBtn = document.getElementById('gallery-prev');
    const nextBtn = document.getElementById('gallery-next');
    // Lightbox elements
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxClose = document.getElementById('lightbox-close');
    function showGallery(idx) {
        imgEl.style.opacity = 0.3;
        setTimeout(() => {
            imgEl.src = galleryImages[idx].src;
            captionEl.textContent = galleryImages[idx].caption;
            descEl.textContent = galleryImages[idx].desc;
            imgEl.style.opacity = 1;
        }, 300);
    }
    prevBtn.onclick = () => {
        galleryIdx = (galleryIdx - 1 + galleryImages.length) % galleryImages.length;
        showGallery(galleryIdx);
    };
    nextBtn.onclick = () => {
        galleryIdx = (galleryIdx + 1) % galleryImages.length;
        showGallery(galleryIdx);
    };
    setInterval(() => {
        galleryIdx = (galleryIdx + 1) % galleryImages.length;
        showGallery(galleryIdx);
    }, 3000);
    // Lightbox functionality
    imgEl.onclick = () => {
        lightboxImg.src = galleryImages[galleryIdx].src;
        lightbox.classList.remove('hidden');
    };
    lightboxClose.onclick = () => {
        lightbox.classList.add('hidden');
        lightboxImg.src = '';
    };
    lightbox.onclick = (e) => {
        if (e.target === lightbox) {
            lightbox.classList.add('hidden');
            lightboxImg.src = '';
        }
    };
    </script>
</body>
</html>
