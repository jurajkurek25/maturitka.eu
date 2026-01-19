(function($) {
    'use strict';

    class MaturitkaFlashcards {
        constructor(container) {
            this.container = $(container);
            this.deck = this.container.find('.maturitka-flashcards-deck');
            this.flashcardsData = [];
            this.currentIndex = 0;
            this.sessionStats = {
                total: 0,
                easy: 0,
                good: 0,
                hard: 0,
                wrong: 0
            };

            this.init();
        }

        init() {
            // Load flashcards from data attribute
            const flashcardsJson = this.deck.attr('data-flashcards');
            if (flashcardsJson) {
                try {
                    this.flashcardsData = JSON.parse(flashcardsJson);
                    this.sessionStats.total = this.flashcardsData.length;
                } catch (e) {
                    console.error('Error parsing flashcards data:', e);
                    return;
                }
            }

            if (this.flashcardsData.length === 0) {
                return;
            }

            // Bind events
            this.bindEvents();

            // Load first card
            this.loadCard(0);
        }

        bindEvents() {
            const self = this;

            // Flip button
            this.container.on('click', '.maturitka-flashcard-flip-btn', function(e) {
                e.preventDefault();
                self.flipCard();
            });

            // Hint button
            this.container.on('click', '.maturitka-flashcard-hint-btn', function(e) {
                e.preventDefault();
                self.showHint();
            });

            // Rating buttons
            this.container.on('click', '.maturitka-flashcard-rating-btn, .maturitka-flashcard-wrong-btn', function(e) {
                e.preventDefault();
                const quality = $(this).data('quality');
                self.rateCard(quality);
            });

            // Restart button
            this.container.on('click', '.maturitka-flashcard-restart-btn', function(e) {
                e.preventDefault();
                self.restart();
            });

            // Single flashcard flip
            this.container.on('click', '.maturitka-single-flashcard-flip-btn', function(e) {
                e.preventDefault();
                const flashcard = $(this).closest('.maturitka-single-flashcard');
                const front = flashcard.find('.maturitka-single-flashcard-front');
                const back = flashcard.find('.maturitka-single-flashcard-back');

                if (front.is(':visible')) {
                    front.hide();
                    back.show();
                } else {
                    back.hide();
                    front.show();
                }
            });

            // Keyboard shortcuts
            $(document).on('keydown', function(e) {
                if (!self.container.is(':visible')) return;

                const cardWrapper = self.container.find('.maturitka-flashcard-wrapper');
                if (!cardWrapper.is(':visible')) return;

                const isFlipped = cardWrapper.find('.maturitka-flashcard').hasClass('flipped');

                // Space or Enter to flip
                if ((e.key === ' ' || e.key === 'Enter') && !isFlipped) {
                    e.preventDefault();
                    self.flipCard();
                }

                // Number keys for rating (only when flipped)
                if (isFlipped) {
                    if (e.key === '1') {
                        e.preventDefault();
                        self.rateCard('hard');
                    } else if (e.key === '2') {
                        e.preventDefault();
                        self.rateCard('good');
                    } else if (e.key === '3') {
                        e.preventDefault();
                        self.rateCard('easy');
                    } else if (e.key === '0') {
                        e.preventDefault();
                        self.rateCard('wrong');
                    }
                }
            });
        }

        loadCard(index) {
            if (index >= this.flashcardsData.length) {
                this.showCompletion();
                return;
            }

            const card = this.flashcardsData[index];
            const cardElement = this.container.find('.maturitka-flashcard');

            // Reset flip state
            cardElement.removeClass('flipped');

            // Update card content
            cardElement.find('.maturitka-flashcard-title').text(card.title || '');
            cardElement.find('.maturitka-flashcard-question').html(card.question || '');
            cardElement.find('.maturitka-flashcard-question-reminder').html(card.question || '');
            cardElement.find('.maturitka-flashcard-answer').html(card.answer || '');

            // Handle badge
            const badge = cardElement.find('.maturitka-flashcard-badge');
            if (card.is_new) {
                badge.text(maturitkaFlashcards.strings.loading).removeClass('maturitka-flashcard-review').addClass('maturitka-flashcard-new').show();
                badge.text('Nové');
            } else {
                badge.text('Opakovanie').removeClass('maturitka-flashcard-new').addClass('maturitka-flashcard-review').show();
            }

            // Handle hint
            if (card.hint) {
                cardElement.find('.maturitka-flashcard-hint').html(card.hint).hide();
                cardElement.find('.maturitka-flashcard-hint-btn').show();
            } else {
                cardElement.find('.maturitka-flashcard-hint-btn').hide();
            }

            // Handle explanation
            if (card.explanation) {
                cardElement.find('.maturitka-flashcard-explanation').html(card.explanation).hide();
            } else {
                cardElement.find('.maturitka-flashcard-explanation').hide();
            }

            // Update progress
            this.updateProgress();

            // Store current card ID
            cardElement.attr('data-flashcard-id', card.id);
        }

        flipCard() {
            const cardElement = this.container.find('.maturitka-flashcard');
            cardElement.addClass('flipped');

            // Show explanation if available
            const explanation = cardElement.find('.maturitka-flashcard-explanation');
            if (explanation.text().trim() !== '') {
                explanation.show();
            }
        }

        showHint() {
            const hint = this.container.find('.maturitka-flashcard-hint');
            hint.slideDown();
            this.container.find('.maturitka-flashcard-hint-btn').hide();
        }

        rateCard(quality) {
            const self = this;
            const cardElement = this.container.find('.maturitka-flashcard');
            const flashcardId = cardElement.attr('data-flashcard-id');

            // Update session stats
            if (quality === 'easy') this.sessionStats.easy++;
            else if (quality === 'good') this.sessionStats.good++;
            else if (quality === 'hard') this.sessionStats.hard++;
            else if (quality === 'wrong') this.sessionStats.wrong++;

            // Send rating to server
            $.ajax({
                url: maturitkaFlashcards.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'maturitka_rate_flashcard',
                    nonce: maturitkaFlashcards.nonce,
                    flashcard_id: flashcardId,
                    quality: quality
                },
                success: function(response) {
                    if (response.success) {
                        // Move to next card
                        self.currentIndex++;
                        setTimeout(function() {
                            self.loadCard(self.currentIndex);
                        }, 300);
                    } else {
                        alert(response.data.message || maturitkaFlashcards.strings.error);
                    }
                },
                error: function() {
                    alert(maturitkaFlashcards.strings.error);
                }
            });
        }

        updateProgress() {
            const current = this.currentIndex + 1;
            const total = this.flashcardsData.length;
            const percentage = (current / total) * 100;

            this.container.find('.maturitka-flashcards-progress-text .current').text(current);
            this.container.find('.maturitka-flashcards-progress-text .total').text(total);
            this.container.find('.maturitka-flashcards-progress-fill').css('width', percentage + '%');
        }

        showCompletion() {
            this.container.find('.maturitka-flashcard-wrapper').hide();

            // Build session stats HTML
            const statsHtml = `
                <div class="maturitka-session-summary">
                    <p><strong>Dokončených kartičiek:</strong> ${this.sessionStats.total}</p>
                    <div class="maturitka-session-breakdown">
                        <div class="stat-item stat-easy">
                            <span class="emoji">🎯</span>
                            <span class="label">Ľahké:</span>
                            <span class="value">${this.sessionStats.easy}</span>
                        </div>
                        <div class="stat-item stat-good">
                            <span class="emoji">😊</span>
                            <span class="label">OK:</span>
                            <span class="value">${this.sessionStats.good}</span>
                        </div>
                        <div class="stat-item stat-hard">
                            <span class="emoji">😰</span>
                            <span class="label">Ťažké:</span>
                            <span class="value">${this.sessionStats.hard}</span>
                        </div>
                        <div class="stat-item stat-wrong">
                            <span class="emoji">❌</span>
                            <span class="label">Nesprávne:</span>
                            <span class="value">${this.sessionStats.wrong}</span>
                        </div>
                    </div>
                </div>
            `;

            this.container.find('.maturitka-flashcards-session-stats').html(statsHtml);
            this.container.find('.maturitka-flashcards-completed').show();

            // Update stats bar
            this.refreshStats();
        }

        restart() {
            const self = this;
            const category = this.container.attr('data-category');
            const subject = this.container.attr('data-subject');
            const limit = this.container.attr('data-limit');

            // Get new set of flashcards
            $.ajax({
                url: maturitkaFlashcards.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'maturitka_get_next_cards',
                    nonce: maturitkaFlashcards.nonce,
                    category: category,
                    subject: subject,
                    limit: limit
                },
                success: function(response) {
                    if (response.success && response.data.flashcards.length > 0) {
                        self.flashcardsData = response.data.flashcards;
                        self.currentIndex = 0;
                        self.sessionStats = {
                            total: self.flashcardsData.length,
                            easy: 0,
                            good: 0,
                            hard: 0,
                            wrong: 0
                        };

                        self.container.find('.maturitka-flashcards-completed').hide();
                        self.container.find('.maturitka-flashcard-wrapper').show();
                        self.loadCard(0);
                    } else {
                        self.container.find('.maturitka-flashcards-completed h3').text('Nie sú dostupné žiadne nové kartičky');
                        self.container.find('.maturitka-flashcards-completed p').text('Skontrolujte neskôr.');
                        self.container.find('.maturitka-flashcard-restart-btn').hide();
                    }
                },
                error: function() {
                    alert(maturitkaFlashcards.strings.error);
                }
            });
        }

        refreshStats() {
            $.ajax({
                url: maturitkaFlashcards.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'maturitka_get_stats',
                    nonce: maturitkaFlashcards.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const stats = response.data.stats;
                        // Update stats bar if visible
                        $('.maturitka-stats-bar-items').each(function() {
                            $(this).find('.maturitka-stats-bar-item:eq(0) .value').text(stats.due_today);
                            $(this).find('.maturitka-stats-bar-item:eq(1) .value').text(stats.reviewed_cards + ' / ' + stats.total_cards);
                            $(this).find('.maturitka-stats-bar-item:eq(2) .value').text(stats.accuracy.toFixed(1) + '%');
                        });
                    }
                }
            });
        }
    }

    // Initialize on page load
    $(document).ready(function() {
        $('.maturitka-flashcards-container').each(function() {
            new MaturitkaFlashcards(this);
        });
    });

})(jQuery);
