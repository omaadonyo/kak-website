document.addEventListener('DOMContentLoaded', () => {

    initTheme();
    initMobileMenu();
    initSlider();
    initScrollAnimations();
    initCounters();
    initProjectBoard();
    initGallery();
    initContactForm();

    function initTheme() {
        const stored = localStorage.getItem('theme');
        const html = document.documentElement;
        const toggle = document.getElementById('theme-toggle');
        const icon = document.getElementById('theme-icon');

        if (stored === 'light' || (!stored && !window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.remove('dark');
        } else {
            html.classList.add('dark');
        }

        if (toggle) {
            toggle.addEventListener('click', () => {
                html.classList.toggle('dark');
                localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
                updateIcon();
            });
        }

        function updateIcon() {
            if (!icon) return;
            const isDark = html.classList.contains('dark');
            icon.innerHTML = isDark
                ? '<path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />'
                : '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />';
        }
        updateIcon();
    }

    function initMobileMenu() {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                const isOpen = !menu.classList.contains('hidden');
                btn.innerHTML = isOpen
                    ? '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />'
                    : '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />';
            });
        }

        const aboutToggle = document.querySelector('[data-mobile-about-toggle]');
        const aboutMenu = document.querySelector('[data-mobile-about-menu]');
        const chevron = aboutToggle?.querySelector('[data-chevron]');
        if (aboutToggle && aboutMenu) {
            aboutToggle.addEventListener('click', () => {
                aboutMenu.classList.toggle('hidden');
                if (chevron) chevron.style.transform = aboutMenu.classList.contains('hidden') ? '' : 'rotate(180deg)';
            });
        }
    }

    function initSlider() {
        const slides = document.querySelectorAll('[data-slide]');
        const dots = document.querySelectorAll('[data-dot]');
        const prev = document.getElementById('slide-prev');
        const next = document.getElementById('slide-next');
        if (!slides.length) return;

        let current = 0;
        let interval;

        function goTo(index) {
            slides.forEach((s, i) => {
                s.classList.remove('opacity-100', 'scale-100', 'z-10');
                s.classList.add('opacity-0', 'scale-95', 'z-0');
                s.style.transform = i < index ? 'translateX(-100%)' : i > index ? 'translateX(100%)' : 'translateX(0)';
            });
            const active = slides[index];
            active.classList.remove('opacity-0', 'scale-95', 'z-0');
            active.classList.add('opacity-100', 'scale-100', 'z-10');
            active.style.transform = 'translateX(0)';

            dots.forEach((d, i) => {
                d.classList.toggle('bg-fire', i === index);
                d.classList.toggle('w-6', i === index);
                d.classList.toggle('bg-navy-300', i !== index);
                d.classList.toggle('w-2.5', i !== index);
            });
            current = index;
        }

        function nextSlide() { goTo((current + 1) % slides.length); }
        function prevSlide() { goTo((current - 1 + slides.length) % slides.length); }

        function startAuto() { interval = setInterval(nextSlide, 5000); }
        function stopAuto() { clearInterval(interval); }

        if (prev) prev.addEventListener('click', () => { stopAuto(); prevSlide(); startAuto(); });
        if (next) next.addEventListener('click', () => { stopAuto(); nextSlide(); startAuto(); });
        dots.forEach(d => d.addEventListener('click', () => { stopAuto(); goTo(parseInt(d.dataset.dot)); startAuto(); }));

        goTo(0);
        startAuto();
    }

    function initScrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-8');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('[data-animate]').forEach(el => {
            el.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-700', 'ease-out');
            observer.observe(el);
        });
    }

    function initCounters() {
        const counters = document.querySelectorAll('[data-counter]');
        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.counter);
                    if (isNaN(target)) return;
                    const suffix = el.dataset.suffix || '';
                    const duration = 2000;
                    const start = performance.now();

                    function update(now) {
                        const elapsed = now - start;
                        const progress = Math.min(elapsed / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const current = Math.floor(eased * target);
                        el.textContent = current + suffix;
                        if (progress < 1) requestAnimationFrame(update);
                    }
                    requestAnimationFrame(update);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(el => observer.observe(el));
    }

    function initProjectBoard() {
        const container = document.getElementById('project-board');
        if (!container) return;

        const columns = [
            { id: 'booked', title: 'Booked', color: 'border-l-navy-500', bg: 'from-navy-50 to-navy-100', darkBg: 'dark:from-navy-900/50 dark:to-navy-800/30' },
            { id: 'in-progress', title: 'In Progress', color: 'border-l-fire', bg: 'from-fire/5 to-fire/10', darkBg: 'dark:from-fire/10 dark:to-fire/5' },
            { id: 'review', title: 'Review', color: 'border-l-yellow-500', bg: 'from-yellow-50 to-yellow-100', darkBg: 'dark:from-yellow-900/30 dark:to-yellow-800/20' },
            { id: 'completed', title: 'Completed', color: 'border-l-green-500', bg: 'from-green-50 to-green-100', darkBg: 'dark:from-green-900/30 dark:to-green-800/20' }
        ];

        const sampleProjects = [
            { id: 1, title: 'Bathroom Plumbing', client: 'Joseph Mukasa', status: 'booked', date: '2026-06-25', desc: 'Fix leaking pipes and install new faucets' },
            { id: 2, title: 'Office Wiring', client: 'Jane Nakato', status: 'in-progress', date: '2026-06-20', desc: 'Complete electrical rewiring for 3rd floor' },
            { id: 3, title: 'Kitchen Tiling', client: 'Peter Ssempija', status: 'review', date: '2026-06-18', desc: 'Wall and floor tiling with ceramic tiles' },
            { id: 4, title: 'Roof Installation', client: 'Sarah Nabatanzi', status: 'completed', date: '2026-06-10', desc: 'New iron sheet roof installation' },
            { id: 5, title: 'Living Room Painting', client: 'David Lule', status: 'booked', date: '2026-06-28', desc: 'Interior painting with premium emulsion' },
            { id: 6, title: 'Deck Construction', client: 'Grace Akello', status: 'in-progress', date: '2026-06-22', desc: 'Wooden deck with pergola in backyard' },
            { id: 7, title: 'Garden Landscaping', client: 'Robert Ssempijja', status: 'in-progress', date: '2026-06-19', desc: 'Terrace garden with irrigation system' },
            { id: 8, title: 'Ceiling Repair', client: 'Faith Nalwoga', status: 'review', date: '2026-06-15', desc: 'Fix water damaged ceiling and repaint' },
            { id: 9, title: 'Gate Automation', client: 'Isaac Kigozi', status: 'completed', date: '2026-06-05', desc: 'Electric sliding gate installation' },
            { id: 10, title: 'Store Shelving', client: 'Martha Nansubuga', status: 'booked', date: '2026-07-01', desc: 'Custom wooden shelves for retail shop' },
        ];

        function renderBoard(filter = 'all') {
            container.innerHTML = '';
            const filtered = filter === 'all' ? sampleProjects : sampleProjects.filter(p => p.status === filter);
            const grouped = filter === 'all' ? columns : columns.filter(c => c.id === filter);

            const kanbanGrid = document.createElement('div');
            kanbanGrid.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6';

            grouped.forEach(col => {
                const colDiv = document.createElement('div');
                colDiv.className = `rounded-xl border border-navy-200 dark:border-navy-700 overflow-hidden bg-gradient-to-b ${col.bg} ${col.darkBg}`;

                const header = document.createElement('div');
                header.className = `px-4 py-3 border-b border-navy-200 dark:border-navy-700 border-l-4 ${col.color}`;
                header.innerHTML = `<h3 class="font-semibold text-navy-800 dark:text-white">${col.title} <span class="text-sm font-normal text-navy-500 dark:text-navy-300">(${filtered.filter(p => p.status === col.id).length})</span></h3>`;
                colDiv.appendChild(header);

                const body = document.createElement('div');
                body.className = 'p-3 space-y-3 min-h-[200px]';

                const items = filtered.filter(p => p.status === col.id);
                if (items.length === 0) {
                    body.innerHTML = '<p class="text-sm text-navy-400 dark:text-navy-500 text-center py-8">No projects</p>';
                } else {
                    items.forEach(p => {
                        const card = document.createElement('div');
                        card.className = 'bg-white dark:bg-navy-900 rounded-lg p-4 shadow-sm border border-navy-100 dark:border-navy-700 hover:shadow-md transition-shadow cursor-pointer';
                        card.innerHTML = `
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-medium text-navy-800 dark:text-white text-sm">${p.title}</h4>
                                <span class="text-xs text-navy-400 dark:text-navy-500 whitespace-nowrap ml-2">${p.date}</span>
                            </div>
                            <p class="text-xs text-navy-500 dark:text-navy-400 mb-2">${p.desc}</p>
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-fire/20 text-fire flex items-center justify-center text-xs font-bold">${p.client.charAt(0)}</span>
                                <span class="text-xs text-navy-600 dark:text-navy-300">${p.client}</span>
                            </div>
                        `;
                        body.appendChild(card);
                    });
                }

                colDiv.appendChild(body);
                kanbanGrid.appendChild(colDiv);
            });

            container.appendChild(kanbanGrid);
        }

        const filterBtns = document.querySelectorAll('[data-filter]');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => {
                    b.classList.remove('bg-fire', 'text-white');
                    b.classList.add('bg-navy-100', 'dark:bg-navy-800', 'text-navy-700', 'dark:text-navy-200');
                });
                btn.classList.remove('bg-navy-100', 'dark:bg-navy-800', 'text-navy-700', 'dark:text-navy-200');
                btn.classList.add('bg-fire', 'text-white');
                renderBoard(btn.dataset.filter);
            });
        });

        renderBoard('all');
    }

    function initGallery() {
        const items = document.querySelectorAll('[data-gallery-img]');
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        if (!items.length || !lightbox || !lightboxImg) return;

        let currentIndex = 0;
        const images = Array.from(items).map(el => el.dataset.galleryImg);

        items.forEach((el, i) => {
            el.addEventListener('click', () => {
                currentIndex = i;
                showImage(currentIndex);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.style.overflow = 'hidden';
            });
        });

        function showImage(index) {
            lightboxImg.src = images[index];
            lightboxImg.alt = items[index].querySelector('img')?.alt || '';
        }

        window.closeLightbox = function(e) {
            if (e && e.target !== e.currentTarget) return;
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            document.body.style.overflow = '';
        };

        window.prevLightbox = function() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
        };

        window.nextLightbox = function() {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
        };

        document.addEventListener('keydown', (e) => {
            if (!lightbox.classList.contains('flex')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') prevLightbox();
            if (e.key === 'ArrowRight') nextLightbox();
        });
    }

    function initContactForm() {
        const form = document.getElementById('contact-form');
        if (!form) return;
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = 'Sending...';
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = 'Message Sent!';
                form.reset();
                setTimeout(() => btn.innerHTML = original, 3000);
            }, 1500);
        });
    }

});
