    </main>

    <!-- Clean Editorial Reader Modal -->
    <div class="reader-modal" id="article-modal" aria-hidden="true">
        <div class="reader-backdrop" id="modal-backdrop"></div>
        <div class="reader-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <button type="button" class="reader-close" id="modal-close-btn" aria-label="Close reader">&times;</button>

            <div class="reader-media" id="modal-media-wrap">
                <img src="" alt="" id="modal-img" class="reader-img">
            </div>

            <div class="reader-content">
                <div class="reader-meta">
                    <span class="source-badge" id="modal-source-badge">
                        <span class="source-dot" id="modal-source-dot"></span>
                        <span id="modal-source-tag">Source</span>
                    </span>
                    <span class="meta-sep">&middot;</span>
                    <span id="modal-date" class="story-time">Recent</span>
                    <span id="modal-lang-badge" class="lang-pill" style="display:none; margin-left:auto;">සිංහල</span>
                </div>

                <h2 id="modal-title" class="reader-title">Headline</h2>
                <p id="modal-subtitle" class="reader-subtitle" style="display:none;"></p>

                <div class="reader-divider"></div>

                <div id="modal-text" class="reader-text"></div>

                <div class="reader-footer">
                    <a href="#" target="_blank" rel="noopener noreferrer" id="modal-orig-link" class="btn-primary">
                        Read Full Article at Source &nearr;
                    </a>
                    <button type="button" class="btn-secondary" id="modal-bottom-close">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span><?= htmlspecialchars(APP_NAME) ?> &mdash; Live Sources (Sri Lanka, World &amp; Deep Tech)</span>
            <span>5-min parallel cache &bull; Zero tracking</span>
        </div>
    </footer>

    <script>
    (function () {
        var modal = document.getElementById('article-modal');
        var backdrop = document.getElementById('modal-backdrop');
        var closeBtn = document.getElementById('modal-close-btn');
        var bottomClose = document.getElementById('modal-bottom-close');
        var mediaWrap = document.getElementById('modal-media-wrap');
        var modalImg = document.getElementById('modal-img');
        var modalSourceTag = document.getElementById('modal-source-tag');
        var modalSourceDot = document.getElementById('modal-source-dot');
        var modalDate = document.getElementById('modal-date');
        var modalLangBadge = document.getElementById('modal-lang-badge');
        var modalTitle = document.getElementById('modal-title');
        var modalSubtitle = document.getElementById('modal-subtitle');
        var modalText = document.getElementById('modal-text');
        var modalOrigLink = document.getElementById('modal-orig-link');

        function openReader(data) {
            if (!modal) return;
            if (data.image && data.image.trim() !== '') {
                modalImg.src = data.image;
                mediaWrap.style.display = 'block';
            } else {
                mediaWrap.style.display = 'none';
            }

            modalSourceTag.textContent = data.source || 'Wire';
            modalSourceDot.style.backgroundColor = data.color || '#3b82f6';
            modalDate.textContent = data.date || 'Recent';
            modalTitle.textContent = data.title || '';
            modalOrigLink.href = data.url || '#';

            var isSinhala = data.sinhala === '1';
            modalTitle.className = isSinhala ? 'reader-title sinhala-text' : 'reader-title';
            modalText.className = isSinhala ? 'reader-text sinhala-text' : 'reader-text';
            modalLangBadge.style.display = isSinhala ? 'inline-flex' : 'none';

            if (data.subtitle && data.subtitle.trim() !== '') {
                modalSubtitle.textContent = data.subtitle;
                modalSubtitle.style.display = 'block';
            } else {
                modalSubtitle.style.display = 'none';
            }

            var paragraphs = (data.summary || '').split('\n').filter(function (p) { return p.trim() !== ''; });
            modalText.innerHTML = '';
            if (paragraphs.length === 0) {
                var p = document.createElement('p');
                p.textContent = data.summary || '';
                modalText.appendChild(p);
            } else {
                paragraphs.forEach(function (text) {
                    var p = document.createElement('p');
                    p.textContent = text;
                    modalText.appendChild(p);
                });
            }

            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeReader() {
            if (!modal) return;
            modal.classList.remove('active');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        if (closeBtn) closeBtn.addEventListener('click', closeReader);
        if (bottomClose) bottomClose.addEventListener('click', closeReader);
        if (backdrop) backdrop.addEventListener('click', closeReader);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
                closeReader();
            }
        });

        // Delegate click for modal reader (works for async pagination cards too)
        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.modal-trigger');
            if (trigger) {
                e.preventDefault();
                openReader({
                    id: trigger.closest('.story-card') ? trigger.closest('.story-card').id : '',
                    title: trigger.getAttribute('data-title') || '',
                    subtitle: trigger.getAttribute('data-subtitle') || '',
                    summary: trigger.getAttribute('data-summary') || '',
                    image: trigger.getAttribute('data-image') || '',
                    source: trigger.getAttribute('data-source') || '',
                    color: trigger.getAttribute('data-color') || '#3b82f6',
                    date: trigger.getAttribute('data-date') || '',
                    url: trigger.getAttribute('data-url') || '#',
                    sinhala: trigger.getAttribute('data-sinhala') || '0'
                });
            }
        });
    })();
    </script>

    <?php if ((int)date('n') === 12): ?>
    <canvas id="december-snow" aria-hidden="true" style="position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:40;"></canvas>
    <script>
    (function () {
        if (new Date().getMonth() !== 11) return;
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var canvas = document.getElementById('december-snow');
        if (!canvas || !canvas.getContext) return;
        var ctx = canvas.getContext('2d');

        var width = 0, height = 0, dpr = 1, particles = [], rafId = null;

        function createParticle(randomY) {
            return {
                x: Math.random() * width,
                y: randomY ? Math.random() * height : -6,
                r: 0.8 + Math.random() * 1.4,
                vy: 0.35 + Math.random() * 0.7,
                vx: (Math.random() - 0.5) * 0.25,
                phase: Math.random() * Math.PI * 2,
                sway: 0.2 + Math.random() * 0.35,
                alpha: 0.16 + Math.random() * 0.38
            };
        }

        function resize() {
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = Math.floor(width * dpr);
            canvas.height = Math.floor(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            var targetCount = width < 768 ? 22 : 42;
            while (particles.length < targetCount) particles.push(createParticle(true));
            if (particles.length > targetCount) particles.length = targetCount;
        }

        function tick() {
            ctx.clearRect(0, 0, width, height);
            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];
                p.phase += 0.012;
                p.y += p.vy;
                p.x += p.vx + Math.sin(p.phase) * p.sway;

                if (p.y > height + 6) {
                    particles[i] = createParticle(false);
                    continue;
                }
                if (p.x > width + 6) p.x = -6;
                else if (p.x < -6) p.x = width + 6;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(226, 232, 240, ' + p.alpha.toFixed(2) + ')';
                ctx.fill();
            }
            rafId = requestAnimationFrame(tick);
        }

        function handleVisibility() {
            if (document.hidden) {
                if (rafId) {
                    cancelAnimationFrame(rafId);
                    rafId = null;
                }
            } else if (!rafId) {
                rafId = requestAnimationFrame(tick);
            }
        }

        resize();
        window.addEventListener('resize', resize, { passive: true });
        document.addEventListener('visibilitychange', handleVisibility);
        rafId = requestAnimationFrame(tick);
    })();
    </script>
    <?php endif; ?>
</body>
</html>
