<script>
    (function () {
        if (window.__globalImagePreviewBound) return;
        window.__globalImagePreviewBound = true;

        function formatBytes(bytes) {
            if (!bytes) return '0 KB';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        document.addEventListener('change', function (event) {
            const input = event.target;
            if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
            if (input.dataset.skipGlobalPreview === '1') return;

            let container = input.nextElementSibling;
            if (!container || !container.classList || !container.classList.contains('live-file-preview')) {
                container = document.createElement('div');
                container.className = 'live-file-preview mt-2.5 flex flex-wrap gap-2 items-center';
                input.insertAdjacentElement('afterend', container);
            }

            container.innerHTML = '';

            if (!input.files || input.files.length === 0) return;

            Array.from(input.files).forEach(function (file) {
                const card = document.createElement('div');
                card.className = 'inline-flex items-center gap-2.5 p-2 rounded-xl bg-slate-50 border border-slate-200 shadow-sm max-w-full';

                const isImage = file.type && file.type.startsWith('image/');
                if (isImage) {
                    const img = document.createElement('img');
                    img.className = 'h-16 w-16 object-cover rounded-lg border border-slate-200 bg-white shrink-0';
                    img.alt = file.name;
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                    card.appendChild(img);
                } else {
                    const badge = document.createElement('div');
                    badge.className = 'h-11 w-11 rounded-lg bg-slate-200 text-slate-700 font-extrabold text-[10px] uppercase flex items-center justify-center shrink-0';
                    const ext = (file.name.split('.').pop() || 'FILE').slice(0, 4);
                    badge.textContent = ext;
                    card.appendChild(badge);
                }

                const meta = document.createElement('div');
                meta.className = 'min-w-0';
                const nameEl = document.createElement('p');
                nameEl.className = 'text-xs font-bold text-slate-800 truncate max-w-[180px]';
                nameEl.textContent = file.name;
                const sizeEl = document.createElement('p');
                sizeEl.className = 'text-[11px] text-slate-500';
                sizeEl.textContent = formatBytes(file.size) + (isImage ? ' • Ready to upload' : '');
                meta.appendChild(nameEl);
                meta.appendChild(sizeEl);
                card.appendChild(meta);

                const clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.title = 'Remove selected file';
                clearBtn.className = 'ml-1 px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold shrink-0';
                clearBtn.textContent = '✕';
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    container.innerHTML = '';
                    // Also hide any legacy contact preview box if present
                    const legacy = document.getElementById('preview-box');
                    if (legacy && input.id === 'attachment') {
                        legacy.classList.add('hidden');
                        const legacyImg = document.getElementById('preview-img');
                        if (legacyImg) legacyImg.src = '';
                    }
                });
                card.appendChild(clearBtn);

                container.appendChild(card);
            });
        });
    })();
</script>
