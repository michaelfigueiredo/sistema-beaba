/**
 * Como Funciona Page - Accordion Script
 * Handles expandable sections for Tips and FAQ
 */

(function() {
    'use strict';

    class HowItWorksAccordion {
        constructor() {
            this.init();
        }

        init() {
            this.setupEventListeners();
        }

        setupEventListeners() {
            // Get all accordion buttons
            const buttons = document.querySelectorAll('.howItWorks-accordion-btn');

            buttons.forEach(button => {
                button.addEventListener('click', (e) => {
                    this.handleAccordionClick(button);
                });
            });
        }

        handleAccordionClick(button) {
            const contentId = button.getAttribute('data-accordion-id');
            const content = document.getElementById(contentId);
            const group = button.closest('.howItWorks-accordion');
            const isOpen = button.getAttribute('aria-expanded') === 'true';

            // Close all other items in the same group
            if (group) {
                const otherButtons = group.querySelectorAll('.howItWorks-accordion-btn');
                otherButtons.forEach(otherBtn => {
                    if (otherBtn !== button) {
                        this.closeAccordion(otherBtn);
                    }
                });
            }

            // Toggle current item
            if (isOpen) {
                this.closeAccordion(button);
            } else {
                this.openAccordion(button);
            }
        }

        openAccordion(button) {
            const contentId = button.getAttribute('data-accordion-id');
            const content = document.getElementById(contentId);

            if (!content) return;

            // Set button state
            button.setAttribute('aria-expanded', 'true');

            // Animate content height
            content.classList.add('open');
            content.style.maxHeight = content.scrollHeight + 'px';
        }

        closeAccordion(button) {
            const contentId = button.getAttribute('data-accordion-id');
            const content = document.getElementById(contentId);

            if (!content) return;

            // Set button state
            button.setAttribute('aria-expanded', 'false');

            // Animate content height
            content.classList.remove('open');
            content.style.maxHeight = '0px';
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            new HowItWorksAccordion();
        });
    } else {
        new HowItWorksAccordion();
    }
})();
