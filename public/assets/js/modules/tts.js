/**
 * EMU JAPAN WEB - Text-To-Speech (TTS) Engine
 * Powered by Web Speech API (Progressive Enhancement)
 * File: public/js/modules/tts.js
 */

const EmuTTS = (function() {
    'use strict';

    // State Internal Engine
    let isSupported = false;
    let isVoiceAvailable = false;
    let selectedVoice = null;
    let synth = null;

    // Default Konfigurasi untuk Pembelajar Bahasa Jepang
    const config = {
        lang: 'ja-JP',
        rate: 0.85, // Kecepatan pelan-sedang agar jelas untuk belajar
        pitch: 1.0, // Nada natural
        volume: 1.0 // Volume maksimal
    };

    /**
     * Inisialisasi Engine & Deteksi Dukungan Browser/Perangkat
     */
    function init() {
        if ('speechSynthesis' in window) {
            synth = window.speechSynthesis;
            isSupported = true;

            // Muat daftar suara
            loadVoices();

            // Handle async load pada browser Chrome/Edge yang memuat suara secara lambat
            if (synth.onvoiceschanged !== undefined) {
                synth.onvoiceschanged = loadVoices;
            }
        } else {
            isSupported = false;
            console.warn('[EmuTTS] Web Speech API tidak didukung oleh browser ini.');
        }
    }

    /**
     * Cari dan Pilih Suara Jepang Terbaik yang Tersedia di Perangkat User
     */
    function loadVoices() {
        if (!synth) return;

        const voices = synth.getVoices();

        // Cari semua suara dengan kode bahasa 'ja' atau 'ja-JP'
        const japaneseVoices = voices.filter(v => v.lang.toLowerCase().replace('_', '-').startsWith('ja'));

        if (japaneseVoices.length > 0) {
            isVoiceAvailable = true;

            // Prioritaskan suara yang berkualitas tinggi / natural (Google/Microsoft/Apple/Enhanced)
            selectedVoice = japaneseVoices.find(v =>
                    v.name.includes('Google') ||
                    v.name.includes('Natural') ||
                    v.name.includes('Premium') ||
                    v.name.includes('Online')
                ) || japaneseVoices.find(v => v.name.includes('Microsoft')) ||
                japaneseVoices[0]; // Fallback ke suara Jepang pertama yang ditemukan

        } else {
            isVoiceAvailable = false;
            selectedVoice = null;
        }

        // Emit event kustom ke dokumen agar UI Halaman bisa merespons otomatis (opsional)
        document.dispatchEvent(new CustomEvent('emuTTSReady', {
            detail: {
                supported: isSupported,
                voiceAvailable: isVoiceAvailable,
                voiceName: selectedVoice ? selectedVoice.name : null
            }
        }));

        // Render otomatis status tombol-tombol TTS yang ada di halaman
        updateAllButtonsUI();
    }

    /**
     * Pembersih Teks Bahasa Jepang dari Tag HTML / Simbol Tidak Penting
     */
    function cleanText(text) {
        if (!text) return '';

        return text
            .replace(/<rt>.*?<\/rt>/gi, '') // Hapus teks furigana kecil jika ada di HTML
            .replace(/<[^>]+>/g, '') // Hapus tag HTML
            .replace(/\(.*?\)/g, '') // Hapus konten dalam kurung (seperti arti/romaji)
            .replace(/\[.*?\]/g, '')
            .trim();
    }

    /**
     * Fungsi Utama Membunyikan Teks
     * @param {string} text - Teks Jepang (Kanji/Kana)
     * @param {object} customOptions - (Optional) Override rate, pitch, dll.
     * @param {function} onEndCallback - (Optional) Callback saat selesai bicara
     */
    function speak(text, customOptions = {}, onEndCallback = null) {
        if (!isSupported) {
            console.warn('[EmuTTS] Gagal membunyikan: Browser tidak mendukung Web Speech API.');
            return false;
        }

        if (!isVoiceAvailable || !selectedVoice) {
            console.warn('[EmuTTS] Gagal membunyikan: Suara Bahasa Jepang (ja-JP) tidak terinstall di perangkat.');
            alert('Fitur audio memerlukan paket Suara Bahasa Jepang (ja-JP) pada browser/perangkat Anda.');
            return false;
        }

        const clean = cleanText(text);
        if (!clean) return false;

        // Hentikan audio yang sedang berjalan (jika user mengklik tombol lain dengan cepat)
        stop();

        const utterance = new SpeechSynthesisUtterance(clean);
        utterance.voice = selectedVoice;
        utterance.lang = config.lang;
        utterance.rate = customOptions.rate || config.rate;
        utterance.pitch = customOptions.pitch || config.pitch;
        utterance.volume = customOptions.volume || config.volume;

        if (typeof onEndCallback === 'function') {
            utterance.onend = onEndCallback;
            utterance.onerror = onEndCallback;
        }

        synth.speak(utterance);
        return true;
    }

    /**
     * Hentikan Semua Suara
     */
    function stop() {
        if (synth && synth.speaking) {
            synth.cancel();
        }
    }

    /**
     * Memperbarui UI Semua Tombol TTS di Halaman Secara Otomatis
     */
    function updateAllButtonsUI() {
        const buttons = document.querySelectorAll('.btn-tts');

        buttons.forEach(btn => {
            if (!isSupported || !isVoiceAvailable) {
                btn.classList.add('disabled', 'opacity-50');
                btn.setAttribute('disabled', 'true');
                btn.setAttribute('title', 'Pelafalan audio tidak tersedia di perangkat ini');
            } else {
                btn.classList.remove('disabled', 'opacity-50');
                btn.removeAttribute('disabled');
                btn.setAttribute('title', 'Dengarkan Pelafalan');
            }
        });
    }

    /**
     * Helper Otomatis: Bind Event Listener ke Semua Tombol .btn-tts
     */
    function autoBindButtons() {
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-tts');
            if (!btn) return;

            e.preventDefault();

            if (!isSupported || !isVoiceAvailable) return;

            // Ambil teks Jepang dari data-text atau teks di dalam elemen terkait
            const textToSpeak = btn.getAttribute('data-text') || btn.innerText;
            const customRate = parseFloat(btn.getAttribute('data-rate')) || config.rate;

            if (textToSpeak) {
                // Efek visual tombol saat bicara
                const icon = btn.querySelector('i');
                const originalClass = icon ? icon.className : '';

                if (icon) {
                    icon.className = 'bi bi-volume-up-fill text-warning animated pulse';
                }

                speak(textToSpeak, { rate: customRate }, function() {
                    if (icon) {
                        icon.className = originalClass;
                    }
                });
            }
        });
    }

    // Jalankan Auto Bind saat DOM siap
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', autoBindButtons);
    } else {
        autoBindButtons();
    }

    // Jalankan Inisialisasi Segera
    init();

    // Export API Publik
    return {
        init: init,
        speak: speak,
        stop: stop,
        isSupported: function() { return isSupported; },
        isVoiceAvailable: function() { return isVoiceAvailable; },
        getSelectedVoice: function() { return selectedVoice; },
        setRate: function(newRate) { config.rate = newRate; }
    };
})();