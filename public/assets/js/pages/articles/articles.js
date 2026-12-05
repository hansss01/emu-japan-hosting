/**
 * File: public/assets/js/pages/articles/articles.js
 * JavaScript Final Artikel & Budaya Jepang - EMU Japan
 */
document.addEventListener("DOMContentLoaded", function() {

    // ============================================================
    // 1. FILTER KATALOG ARTIKEL (INDEX VIEW)
    // ============================================================
    const selectStatus = document.getElementById("selectArticleStatus");
    const selectLevel = document.getElementById("selectArticleLevel");
    const articleCards = document.querySelectorAll(".article-item-card");

    function filterArticles() {
        const statusVal = selectStatus ? selectStatus.value : "all";
        const levelVal = selectLevel ? selectLevel.value : "all";

        articleCards.forEach(card => {
            const cardStatus = card.getAttribute("data-status");
            const cardLevel = card.getAttribute("data-level");

            const matchStatus = (statusVal === "all") || (cardStatus === statusVal);
            const matchLevel = (levelVal === "all") || (cardLevel === levelVal);

            if (matchStatus && matchLevel) {
                card.classList.remove("d-none");
            } else {
                card.classList.add("d-none");
            }
        });
    }

    if (selectStatus) selectStatus.addEventListener("change", filterArticles);
    if (selectLevel) selectLevel.addEventListener("change", filterArticles);


    // ============================================================
    // 2. SWITCHER MODE BAHASA (SHOW VIEW)
    // ============================================================
    const levelButtons = document.querySelectorAll(".btn-level-switch");
    const contentBodies = document.querySelectorAll(".article-content-body");

    levelButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            const targetLevel = this.getAttribute("data-level");

            levelButtons.forEach(b => {
                b.classList.remove("active");
                b.classList.add("text-secondary");
            });
            this.classList.add("active");
            this.classList.remove("text-secondary");

            contentBodies.forEach(content => {
                if (content.getAttribute("data-content-level") === targetLevel) {
                    content.removeAttribute("hidden");
                } else {
                    content.setAttribute("hidden", "hidden");
                }
            });

            // Hentikan suara jika mode bahasa berganti
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                resetTTSButton();
            }
        });
    });


    // ============================================================
    // 3. INTEGRASI TEXT-TO-SPEECH (NATIVE WEB SPEECH API)
    // ============================================================
    const btnPlayTTS = document.getElementById("btnPlayArticleTTS");
    const ttsIcon = document.getElementById("ttsIcon");
    const ttsText = document.getElementById("ttsText");
    let isSpeaking = false;

    function resetTTSButton() {
        isSpeaking = false;
        if (ttsIcon) ttsIcon.className = "bi bi-volume-up-fill fs-6";
        if (ttsText) ttsText.textContent = "Dengarkan Audio";
    }

    if (btnPlayTTS) {
        btnPlayTTS.addEventListener("click", function() {
            if (!('speechSynthesis' in window)) {
                alert("Browser Anda tidak mendukung fitur Text-to-Speech.");
                return;
            }

            if (isSpeaking || window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
                resetTTSButton();
                return;
            }

            const activeArticle = document.querySelector(".article-content-body:not([hidden])");
            if (!activeArticle) return;

            const textToSpeak = activeArticle.innerText.trim();
            if (!textToSpeak) return;

            const activeLevel = activeArticle.getAttribute("data-content-level");
            const langCode = activeLevel === 'id' ? 'id-ID' : 'ja-JP';

            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            utterance.lang = langCode;
            utterance.rate = 0.9; // Kecepatan normal

            utterance.onstart = function() {
                isSpeaking = true;
                if (ttsIcon) ttsIcon.className = "bi bi-stop-fill fs-6 text-danger";
                if (ttsText) ttsText.textContent = "Hentikan Suara";
            };

            utterance.onend = resetTTSButton;
            utterance.onerror = resetTTSButton;

            window.speechSynthesis.speak(utterance);
        });
    }


    // ============================================================
    // 4. TOGGLE COMPLETE / MARK AS LEARNED (AJAX - HOSTING SAFE)
    // ============================================================
    const btnToggleComplete = document.getElementById("btnToggleComplete");
    if (btnToggleComplete) {
        btnToggleComplete.addEventListener("click", async function() {
            const endpoint = this.getAttribute("data-endpoint") || this.getAttribute("data-url");
            if (!endpoint || this.disabled) return;

            const icon = document.getElementById("completeIcon") || this.querySelector("i");
            const text = document.getElementById("completeText") || this.querySelector(".btn-text");
            const originalText = text ? text.textContent : '';

            if (text) text.textContent = "Menyimpan...";
            this.disabled = true;

            try {
                const response = await fetch(endpoint, {
                    method: "POST",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                if (response.status === 401) {
                    alert("Silakan login terlebih dahulu untuk menyimpan progres.");
                    window.location.reload();
                    return;
                }

                // Ambil respons mentah untuk mencegah crash jika ada spasi/warning hosting
                const rawText = await response.text();
                let result = {};

                try {
                    result = JSON.parse(rawText);
                } catch (parseErr) {
                    console.warn('Respon server bukan JSON murni:', rawText);
                    if (response.ok) {
                        result = { success: true };
                    } else {
                        throw new Error("Format respon server tidak valid.");
                    }
                }

                if (result && (result.success || result.status === 'success')) {
                    const isLearned = (typeof result.isLearned !== 'undefined') ?
                        Boolean(result.isLearned) :
                        this.classList.contains("btn-outline-danger");

                    if (isLearned) {
                        this.className = "btn btn-toggle-learn btn-success bg-success text-white rounded-pill px-5 py-2.5 fw-bold shadow-sm transition-all fs-6";
                        if (icon) icon.className = "bi bi-check-circle-fill me-2";
                        if (text) text.textContent = "Telah dipelajari";
                    } else {
                        this.className = "btn btn-toggle-learn btn-outline-danger rounded-pill px-5 py-2.5 fw-bold shadow-sm transition-all fs-6";
                        if (icon) icon.className = "bi bi-circle me-2";
                        if (text) text.textContent = "Tandai telah dipelajari";
                    }

                    // Update statistik secara real-time
                    if (result.stats) {
                        const percentElem = document.getElementById("global-percent-display");
                        const completedElem = document.getElementById("global-completed-count");
                        const totalElem = document.getElementById("global-total-count");
                        const progressBar = document.getElementById("progress-bar-fill");

                        if (percentElem) percentElem.textContent = result.stats.progress + "%";
                        if (completedElem) completedElem.textContent = result.stats.completed;
                        if (totalElem) totalElem.textContent = result.stats.total;
                        if (progressBar) {
                            progressBar.style.width = result.stats.progress + "%";
                            progressBar.setAttribute("aria-valuenow", result.stats.progress);
                        }
                    }
                } else {
                    alert(result.message || "Gagal memperbarui status artikel.");
                    if (text) text.textContent = originalText;
                }
            } catch (error) {
                console.error("Gagal memperbarui status progres artikel:", error);
                // Fallback aman: jika terjadi kendala jaringan/hosting, lakukan reload agar tersinkronisasi
                location.reload();
            } finally {
                this.disabled = false;
            }
        });
    }

});