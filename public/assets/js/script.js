/**
 * ============================================================
 * EMU Japan Web
 * File        : script.js
 * Deskripsi   : Global JavaScript
 * Author      : Raihan
 * Version     : 1.0.0
 * ============================================================
 */

'use strict';

/**
 * Document Ready
 */
document.addEventListener('DOMContentLoaded', function() {

    console.log('✅ EMU Japan Web Loaded');

});


/**
 * Shortcut Selector
 */

const $ = (selector) => document.querySelector(selector);

const $$ = (selector) => document.querySelectorAll(selector);

document.querySelectorAll('a[href^="#"]').forEach(anchor => {

    anchor.addEventListener('click', function(e) {

        const target = document.querySelector(this.getAttribute('href'));

        if (target) {

            e.preventDefault();

            target.scrollIntoView({
                behavior: 'smooth'
            });

        }

    });

});

function scrollToTop() {

    window.scrollTo({

        top: 0,

        behavior: 'smooth'

    });

}

console.log("=================================");
console.log(" EMU JAPAN WEB ");
console.log(" Version : 1.0.0");
console.log("=================================");

/*
=========================================
Accordion
=========================================
*/

document.querySelectorAll('.emu-accordion-header').forEach(header => {

    header.addEventListener('click', function() {

        this.classList.toggle('active');

        const body = document.getElementById(this.dataset.target);

        body.classList.toggle('show');

    });

});
/*
==========================================
Flashcard Flip
==========================================
*/

document.querySelectorAll('.flashcard').forEach(card => {

    card.addEventListener('click', () => {

        card.classList.toggle('flip');

    });

});