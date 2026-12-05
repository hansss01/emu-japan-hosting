/**
 * Quizzes Form Management Module JS - EMU Japan
 * File: public/assets/js/admin/quiz-form.js
 */

function initQuizFormModule() {
    const quizForm = document.getElementById('quizMainForm');
    if (!quizForm) return;

    initSortOrderDragDropModule();
    initDynamicQuestionsRepeater();
    initTabModeHandler();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initQuizFormModule);
} else {
    initQuizFormModule();
}

/**
 * =========================================================================
 * 1. DRAG & DROP SORTABLE MODULE (BERDASARKAN KATEGORI KUIS)
 * =========================================================================
 */
function initSortOrderDragDropModule() {
    const categorySelect = document.getElementById('categorySelect');
    const sortOrderInput = document.getElementById('sortOrderInput');
    const sortListContainer = document.getElementById('sortOrderList');
    const titleInput = document.querySelector('input[name="title"]');

    if (!categorySelect || !sortListContainer) return;

    const currentId = (window.EMU_QUIZ_DATA && window.EMU_QUIZ_DATA.quizId) ? parseInt(window.EMU_QUIZ_DATA.quizId) : 0;
    const isEdit = currentId > 0;

    let baseUrl = (window.EMU_QUIZ_DATA && window.EMU_QUIZ_DATA.baseUrl) ? window.EMU_QUIZ_DATA.baseUrl : '/';
    if (!baseUrl.endsWith('/')) baseUrl += '/';

    // Update judul kuis baru secara realtime di list drag-and-drop
    if (titleInput && !isEdit) {
        titleInput.addEventListener('input', function() {
            const newTitleItem = sortListContainer.querySelector('li[data-id="0"] .quiz-item-title');
            if (newTitleItem) {
                newTitleItem.textContent = this.value.trim() !== '' ? this.value : 'Kuis Baru (Sedang Dibuat)';
            }
        });
    }

    categorySelect.addEventListener('change', function() {
        const categoryId = this.value;
        if (!categoryId || parseInt(categoryId) <= 0) {
            resetDragDropPrompt();
        } else {
            fetchAndRenderSortableList(baseUrl, categoryId, currentId, isEdit);
        }
    });

    if (categorySelect.value && parseInt(categorySelect.value) > 0) {
        fetchAndRenderSortableList(baseUrl, categorySelect.value, currentId, isEdit);
    }

    function resetDragDropPrompt() {
        sortListContainer.innerHTML = `
            <li class="list-group-item bg-white rounded border py-2.5 px-3 text-muted d-flex align-items-center justify-content-center fs-2xs" id="sortOrderPlaceholder">
                <i class="bi bi-info-circle me-2 text-primary fs-6"></i>
                <span>Pilih <strong>Kategori Kuis</strong> di atas untuk memuat daftar urutan.</span>
            </li>
        `;
        if (sortOrderInput) sortOrderInput.value = 1;
    }

    function fetchAndRenderSortableList(baseUrl, categoryId, currentId, isEdit) {
        const apiUrl = `${baseUrl}admin/quizzes/api/scope-quizzes?category_id=${categoryId}`;

        fetch(apiUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                const rawText = await response.text();
                let data = {};
                try {
                    data = JSON.parse(rawText);
                } catch (e) {
                    console.error('[EMU Japan] Invalid JSON output from Scope Quizzes API:', rawText);
                    return;
                }

                const quizzes = data.quizzes || data.data || [];
                renderSortableItems(quizzes, currentId, isEdit);
            })
            .catch(err => console.error('[EMU Japan] Sortable Fetch Error:', err));
    }

    function renderSortableItems(quizzes, currentId, isEdit) {
        sortListContainer.innerHTML = '';

        let items = [...quizzes];

        if (!isEdit) {
            const currentTitle = titleInput && titleInput.value.trim() !== '' ?
                titleInput.value :
                'Kuis Baru (Sedang Dibuat)';

            items.push({
                id: 0,
                title: currentTitle,
                sort_order: items.length + 1,
                is_new: true
            });
        }

        if (items.length === 0) {
            sortListContainer.innerHTML = `
                <li class="list-group-item bg-white rounded border py-2.5 px-3 text-muted d-flex align-items-center justify-content-center fs-2xs">
                    <span>Belum ada kuis dalam kategori ini. Kuis ini akan menjadi urutan ke-1.</span>
                </li>
            `;
            return;
        }

        items.forEach((item, index) => {
            const isCurrent = isEdit && parseInt(item.id) === currentId;
            const isNew = item.is_new === true;

            const li = document.createElement('li');
            li.className = `list-group-item rounded border p-2.5 d-flex align-items-center justify-content-between cursor-grab mb-1.5 ${isCurrent || isNew ? 'bg-primary-subtle border-primary' : 'bg-white'}`;
            li.draggable = true;
            li.dataset.id = item.id;

            li.innerHTML = `
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-grip-vertical fs-5 text-muted drag-handle"></i>
                    <span class="badge bg-secondary text-white rounded-pill px-2 py-1 fs-2xs order-index">#${index + 1}</span>
                    <span class="fw-semibold fs-xs quiz-item-title ${isCurrent || isNew ? 'text-primary' : 'text-dark'}">
                        ${escapeHtml(item.title)}
                    </span>
                </div>
                ${isCurrent ? '<span class="badge bg-primary text-white fs-2xs">Kuis Ini</span>' : ''}
                ${isNew ? '<span class="badge bg-success text-white fs-2xs">Posisi Baru</span>' : ''}
            `;

            sortListContainer.appendChild(li);
        });

        attachDragAndDropEvents();
        updateSortOrderInputValue();
    }

    function attachDragAndDropEvents() {
        let draggedItem = null;

        const listItems = sortListContainer.querySelectorAll('li[draggable="true"]');

        listItems.forEach(item => {
            item.addEventListener('dragstart', function() {
                draggedItem = this;
                setTimeout(() => this.classList.add('opacity-50'), 0);
            });

            item.addEventListener('dragend', function() {
                this.classList.remove('opacity-50');
                draggedItem = null;
                reindexOrderBadges();
                updateSortOrderInputValue();
            });

            item.addEventListener('dragover', function(e) {
                e.preventDefault();
            });

            item.addEventListener('dragenter', function(e) {
                e.preventDefault();
                if (this !== draggedItem) {
                    this.classList.add('border-primary');
                }
            });

            item.addEventListener('dragleave', function() {
                this.classList.remove('border-primary');
            });

            item.addEventListener('drop', function() {
                this.classList.remove('border-primary');
                if (this !== draggedItem) {
                    const allItems = [...sortListContainer.querySelectorAll('li')];
                    const draggedIndex = allItems.indexOf(draggedItem);
                    const targetIndex = allItems.indexOf(this);

                    if (draggedIndex < targetIndex) {
                        this.after(draggedItem);
                    } else {
                        this.before(draggedItem);
                    }
                }
            });
        });
    }

    function reindexOrderBadges() {
        const badges = sortListContainer.querySelectorAll('.order-index');
        badges.forEach((badge, index) => {
            badge.textContent = `#${index + 1}`;
        });
    }

    function updateSortOrderInputValue() {
        if (!sortOrderInput) return;
        const allItems = [...sortListContainer.querySelectorAll('li')];

        const targetIndex = allItems.findIndex(li => {
            return li.dataset.id == currentId || li.dataset.id == '0';
        });

        sortOrderInput.value = targetIndex !== -1 ? (targetIndex + 1) : allItems.length;
    }
}

/**
 * =========================================================================
 * 2. DYNAMIC BULK QUESTIONS REPEATER & PRESET MODULE
 * =========================================================================
 */
function initDynamicQuestionsRepeater() {
    const durationInput = document.getElementById('durationMinutesInput');
    const targetInput = document.getElementById('targetQuestionsInput');
    const syncBtn = document.getElementById('btnSyncQuestionRows');
    const questionsContainer = document.getElementById('questionsContainer');
    const countLabel = document.getElementById('questionsCountLabel');
    const addSingleBtn = document.getElementById('btnAddSingleRow');

    if (!questionsContainer) return;

    document.querySelectorAll('.btn-duration-preset').forEach(btn => {
        btn.addEventListener('click', function() {
            if (durationInput) durationInput.value = this.getAttribute('data-val');
        });
    });

    document.querySelectorAll('.btn-question-preset').forEach(btn => {
        btn.addEventListener('click', function() {
            const val = parseInt(this.getAttribute('data-val'));
            syncQuestionsToTarget(val);
        });
    });

    if (syncBtn) {
        syncBtn.addEventListener('click', function() {
            const val = parseInt(targetInput.value) || 1;
            syncQuestionsToTarget(val);
        });
    }

    if (targetInput) {
        targetInput.addEventListener('change', function() {
            const val = parseInt(this.value) || 1;
            syncQuestionsToTarget(val);
        });
    }

    if (addSingleBtn) {
        addSingleBtn.addEventListener('click', function() {
            const currentCount = questionsContainer.children.length;
            addQuestionCard(currentCount + 1);
            updateTotals();
        });
    }

    function syncQuestionsToTarget(targetCount) {
        if (targetCount < 1) targetCount = 1;
        if (targetCount > 100) targetCount = 100;

        const currentCount = questionsContainer.children.length;

        if (targetCount > currentCount) {
            for (let i = currentCount + 1; i <= targetCount; i++) {
                addQuestionCard(i);
            }
        } else if (targetCount < currentCount) {
            for (let i = currentCount; i > targetCount; i--) {
                if (questionsContainer.lastElementChild) {
                    questionsContainer.lastElementChild.remove();
                }
            }
        }
        reindexCardNumbers();
        updateTotals();
    }

    function addQuestionCard(indexNumber) {
        const cardIndex = indexNumber - 1;

        const card = document.createElement('div');
        card.className = 'p-3 bg-light-subtle rounded-3 border question-card-item';

        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                <span class="badge bg-primary text-white fs-2xs fw-bold rounded-pill px-2 py-1">
                    SOAL #${indexNumber}
                </span>
                <button type="button" class="btn btn-xs text-danger btn-remove-card p-0 border-0" title="Hapus Soal Ini">
                    <i class="bi bi-trash fs-6"></i> Hapus
                </button>
            </div>

            <div class="row g-2">
                <div class="col-12">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase mb-1">Pertanyaan <span class="text-danger">*</span></label>
                    <textarea name="questions[${cardIndex}][question]" class="form-control-admin bg-white q-input" rows="2" placeholder="Tuliskan kalimat pertanyaan kuis..."></textarea>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white fw-bold text-primary">A</span>
                        <input type="text" name="questions[${cardIndex}][option_a]" class="form-control-admin bg-white q-input" placeholder="Jawaban Opsi A">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white fw-bold text-primary">B</span>
                        <input type="text" name="questions[${cardIndex}][option_b]" class="form-control-admin bg-white q-input" placeholder="Jawaban Opsi B">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white fw-bold text-primary">C</span>
                        <input type="text" name="questions[${cardIndex}][option_c]" class="form-control-admin bg-white q-input" placeholder="Jawaban Opsi C">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white fw-bold text-primary">D</span>
                        <input type="text" name="questions[${cardIndex}][option_d]" class="form-control-admin bg-white q-input" placeholder="Jawaban Opsi D">
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase mb-1">Kunci Jawaban <span class="text-danger">*</span></label>
                    <select name="questions[${cardIndex}][correct_answer]" class="form-select-admin bg-white fw-bold text-success q-input">
                        <option value="A">Opsi A</option>
                        <option value="B">Opsi B</option>
                        <option value="C">Opsi C</option>
                        <option value="D">Opsi D</option>
                    </select>
                </div>

                <div class="col-12 col-md-9">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase mb-1">Penjelasan / Pembahasan <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" name="questions[${cardIndex}][explanation]" class="form-control-admin bg-white" placeholder="Alasan/penjelasan singkat mengapa jawaban ini benar...">
                </div>
            </div>
        `;

        questionsContainer.appendChild(card);
    }

    questionsContainer.addEventListener('click', function(e) {
        const removeBtn = e.target.closest('.btn-remove-card');
        if (removeBtn) {
            const cards = questionsContainer.querySelectorAll('.question-card-item');
            if (cards.length > 1) {
                removeBtn.closest('.question-card-item').remove();
                reindexCardNumbers();
                updateTotals();
            } else {
                alert('Minimal harus ada 1 pertanyaan kuis.');
            }
        }
    });

    function reindexCardNumbers() {
        const cards = questionsContainer.querySelectorAll('.question-card-item');
        cards.forEach((card, idx) => {
            const badge = card.querySelector('.badge');
            if (badge) badge.textContent = `SOAL #${idx + 1}`;

            card.querySelectorAll('[name]').forEach(input => {
                const nameAttr = input.getAttribute('name');
                if (nameAttr) {
                    const newName = nameAttr.replace(/questions\[\d+\]/, `questions[${idx}]`);
                    input.setAttribute('name', newName);
                }
            });
        });
    }

    function updateTotals() {
        const total = questionsContainer.children.length;
        if (targetInput) targetInput.value = total;
        if (countLabel) countLabel.textContent = total;
    }

    // Inisialisasi awal jumlah soal
    const initVal = targetInput ? (parseInt(targetInput.value) || 20) : 20;
    syncQuestionsToTarget(initVal);
}

/**
 * =========================================================================
 * 3. CONTROL VALIDATION & TAB MODE SWITCHER + VERIFIKATOR CSV
 * =========================================================================
 */
function initTabModeHandler() {
    const tabManualBtn = document.getElementById('tab-manual');
    const tabExcelBtn = document.getElementById('tab-excel');
    const manualContainer = document.getElementById('mode-manual');
    const excelFileInput = document.getElementById('excelFileInput');
    const quizForm = document.getElementById('quizMainForm');

    // Elemen Verifikator File
    const verifierBox = document.getElementById('excelFileVerifier');
    const verifierTitle = document.getElementById('verifierStatusTitle');
    const verifierFileName = document.getElementById('verifierFileName');
    const verifierBadge = document.getElementById('verifierBadge');
    const verifierAlert = document.getElementById('verifierAlertBox');
    const verifierTableBody = document.getElementById('verifierPreviewBody');
    const verifierIcon = document.getElementById('verifierIcon');

    if (!manualContainer) return;

    function syncTabInputs() {
        const isExcelActive = tabExcelBtn && tabExcelBtn.classList.contains('active');

        if (isExcelActive) {
            // Jika Tab Import Excel Aktif -> Nonaktifkan input manual agar backend membaca upload Excel
            manualContainer.querySelectorAll('input, textarea, select').forEach(el => {
                el.disabled = true;
            });
            if (excelFileInput) {
                excelFileInput.disabled = false;
            }
        } else {
            // Jika Tab Input Manual Aktif -> Aktifkan input manual & Nonaktifkan input File Excel
            manualContainer.querySelectorAll('input, textarea, select').forEach(el => {
                el.disabled = false;
            });
            if (excelFileInput) {
                excelFileInput.disabled = true;
                excelFileInput.value = ''; // Reset pilihan file
            }
            if (verifierBox) verifierBox.classList.add('d-none');
        }
    }

    if (tabManualBtn && tabExcelBtn) {
        tabManualBtn.addEventListener('shown.bs.tab', syncTabInputs);
        tabExcelBtn.addEventListener('shown.bs.tab', syncTabInputs);
    }

    // Inisialisasi status input awal
    syncTabInputs();

    // LISTEN KETIKA USER MEMILIH FILE EXCEL / CSV
    if (excelFileInput) {
        excelFileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) {
                if (verifierBox) verifierBox.classList.add('d-none');
                return;
            }

            if (verifierFileName) verifierFileName.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
            if (verifierBox) verifierBox.classList.remove('d-none');

            const ext = file.name.split('.').pop().toLowerCase();

            if (ext === 'xlsx' || ext === 'xls') {
                showVerifierError('Format file binary (.xlsx/.xls) tidak dapat di-preview secara langsung. Sistem akan memprosesnya di server, namun sangat disarankan menggunakan file .csv.');
                return;
            }

            // BACA CONTENT FILE CSV SECARA REALTIME
            const reader = new FileReader();
            reader.onload = function(evt) {
                const text = evt.target.result;
                parseAndRenderCsvPreview(text);
            };
            reader.readAsText(file);
        });
    }

    function showVerifierError(message) {
        if (!verifierBox) return;
        if (verifierTitle) verifierTitle.textContent = 'Peringatan Format File';
        if (verifierBadge) {
            verifierBadge.className = 'badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1.5 rounded-pill fs-2xs fw-bold';
            verifierBadge.textContent = 'Periksa File';
        }
        if (verifierIcon) verifierIcon.className = 'bi bi-exclamation-triangle-fill text-warning fs-5';
        if (verifierAlert) {
            verifierAlert.className = 'alert alert-warning py-2 px-3 fs-2xs mb-2 d-block';
            verifierAlert.textContent = message;
        }
        if (verifierTableBody) {
            verifierTableBody.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-2">Pratinjau tidak tersedia</td></tr>';
        }
    }

    function parseAndRenderCsvPreview(csvText) {
        const lines = csvText.split(/\r\n|\n/);
        if (lines.length <= 1) {
            showVerifierError('Berkas CSV kosong atau tidak memiliki baris data.');
            return;
        }

        // Deteksi delimiter (koma atau titik koma)
        const firstLine = lines[0];
        const delimiter = firstLine.includes(';') ? ';' : ',';

        const parsedQuestions = [];

        for (let i = 1; i < lines.length; i++) {
            const line = lines[i].trim();
            if (!line) continue;

            // Simple CSV split (menangani quote jika ada)
            const cols = line.split(delimiter).map(c => c.replace(/^"|"$/g, '').trim());

            if (cols.length >= 2 && cols[0] !== '') {
                parsedQuestions.push({
                    question: cols[0],
                    optionA: cols[1] || '',
                    optionB: cols[2] || '',
                    optionC: cols[3] || '',
                    optionD: cols[4] || '',
                    correct: (cols[5] || 'A').toUpperCase()
                });
            }
        }

        const count = parsedQuestions.length;

        if (count > 0) {
            if (verifierTitle) verifierTitle.textContent = 'Verifikasi Berkas Berhasil';
            if (verifierBadge) {
                verifierBadge.className = 'badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fs-2xs fw-bold';
                verifierBadge.textContent = `Terdeteksi ${count} Soal`;
            }
            if (verifierIcon) verifierIcon.className = 'bi bi-check-circle-fill text-success fs-5';
            if (verifierAlert) {
                verifierAlert.className = 'alert alert-success py-2 px-3 fs-2xs mb-2 d-block';
                verifierAlert.innerHTML = `<i class="bi bi-info-circle me-1"></i> Berkas valid! <strong>${count} pertanyaan</strong> siap diimpor ke dalam kuis ini.`;
            }

            // Render baris soal ke dalam tabel pratinjau
            let rowsHtml = '';
            parsedQuestions.forEach((q, idx) => {
                rowsHtml += `
                    <tr>
                        <td class="fw-bold text-muted">${idx + 1}</td>
                        <td class="text-dark">${escapeHtml(q.question)}</td>
                        <td class="text-center fw-bold text-success">${escapeHtml(q.correct)}</td>
                    </tr>
                `;
            });
            if (verifierTableBody) verifierTableBody.innerHTML = rowsHtml;

            // Sesuaikan input Target Questions otomatis
            const targetInput = document.getElementById('targetQuestionsInput');
            if (targetInput) targetInput.value = count;

        } else {
            showVerifierError('Tidak ada pertanyaan yang terdeteksi. Pastikan susunan kolom sesuai dengan ketentuan di atas.');
        }
    }

    // Pastikan status disinkronkan tepat sebelum form di-submit
    if (quizForm) {
        quizForm.addEventListener('submit', function() {
            syncTabInputs();
        });
    }
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}