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
</body>
</html>
