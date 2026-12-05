/**
 * EMU JAPAN WEB - TTS UI Component Controller
 * File: public/assets/js/components/tts-player.js
 */

(function() {
    'use strict';

    let activePlayer = null;

    class EmuTTSPlayer {
        constructor(element) {
            this.container = element;
            this.text = this.container.getAttribute('data-tts-text') || '';
            this.isBtnOnly = this.container.classList.contains('emu-tts-btn');
            this.timerId = null;
            this.startTime = 0;
            this.estimatedDuration = 0;

            this.init();
        }

        init() {
            if (this.container.dataset.ttsInitialized) return;
            this.container.dataset.ttsInitialized = "true";

            this.renderIdleState();
            this.bindEvents();
        }

        renderIdleState() {
            if (this.isBtnOnly) {
                const label = this.container.getAttribute('aria-label') || 'Dengarkan';
                this.container.innerHTML = `<i class="bi bi-volume-up"></i>`;
                this.container.setAttribute('title', label);
            } else {
                this.container.innerHTML = `
                    <div class="emu-tts-wrapper emu-tts-idle">
                        <button type="button" class="btn btn-sm btn-outline-primary emu-tts-play-btn">
                            <i class="bi bi-volume-up-fill me-1"></i> Dengarkan
                        </button>
                    </div>
                `;
            }
        }

        renderPlayingState() {
            this.estimatedDuration = EmuTTS.estimateDuration(this.text);

            if (this.isBtnOnly) {
                this.container.innerHTML = `<i class="bi bi-square-fill text-danger animated pulse"></i>`;
            } else {
                this.container.innerHTML = `
                    <div class="emu-tts-wrapper emu-tts-playing">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary-subtle text-primary">
                                <i class="bi bi-soundwave spinner-grow spinner-grow-sm me-1" role="status"></i>
                                <span class="emu-tts-timer">0:00</span> / ~0:${this.formatSecond(this.estimatedDuration)}
                            </span>
                            <button type="button" class="btn btn-sm btn-danger emu-tts-stop-btn py-0 px-2" title="Stop">
                                <i class="bi bi-square-fill"></i>
                            </button>
                        </div>
                        <div class="progress emu-tts-progress" style="height: 4px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%"></div>
                        </div>
                    </div>
                `;
            }
        }

        formatSecond(sec) {
            const s = Math.floor(sec);
            return s < 10 ? '0' + s : s;
        }

        bindEvents() {
            this.container.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                const isStopBtn = e.target.closest('.emu-tts-stop-btn');

                if (activePlayer === this) {
                    this.stop();
                } else if (!isStopBtn) {
                    this.play();
                }
            });
        }

        play() {
            if (activePlayer && activePlayer !== this) {
                activePlayer.stop();
            }

            activePlayer = this;
            this.renderPlayingState();

            const rateAttr = this.container.getAttribute('data-tts-rate');
            const customOptions = rateAttr ? { rate: parseFloat(rateAttr) } : {};

            const success = EmuTTS.speak(this.text, customOptions, {
                onStart: () => {
                    this.startTimer();
                },
                onEnd: () => {
                    this.stop();
                },
                onError: () => {
                    this.stop();
                }
            });

            if (!success) {
                this.stop();
            }
        }

        startTimer() {
            this.startTime = Date.now();
            const timerEl = this.container.querySelector('.emu-tts-timer');
            const progressBar = this.container.querySelector('.progress-bar');

            const update = () => {
                const elapsed = (Date.now() - this.startTime) / 1000;

                if (timerEl) {
                    const sec = Math.floor(elapsed);
                    timerEl.innerText = `0:${this.formatSecond(sec)}`;
                }

                if (progressBar && this.estimatedDuration > 0) {
                    const percent = Math.min(100, (elapsed / this.estimatedDuration) * 100);
                    progressBar.style.width = `${percent}%`;
                }

                this.timerId = requestAnimationFrame(update);
            };

            this.timerId = requestAnimationFrame(update);
        }

        stop() {
            if (this.timerId) {
                cancelAnimationFrame(this.timerId);
                this.timerId = null;
            }

            if (activePlayer === this) {
                EmuTTS.stop();
                activePlayer = null;
            }

            this.renderIdleState();
        }
    }

    // Inisialisasi otomatis menggunakan MutationObserver & Global Event Delegation
    function autoInitComponents() {
        document.querySelectorAll('.emu-tts, .emu-tts-btn').forEach(el => {
            new EmuTTSPlayer(el);
        });
    }

    // Tangani dynamic DOM insertion (misal: AJAX Flashcard/Quiz/Kamus)
    const observer = new MutationObserver((mutations) => {
        let shouldInit = false;
        mutations.forEach(mutation => {
            if (mutation.addedNodes.length > 0) {
                shouldInit = true;
            }
        });
        if (shouldInit) {
            autoInitComponents();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        autoInitComponents();
        observer.observe(document.body, { childList: true, subtree: true });
    });
})();