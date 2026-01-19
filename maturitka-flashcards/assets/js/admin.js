(function($) {
    'use strict';

    $(document).ready(function() {
        // Auto-resize textareas
        $('textarea').on('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Initialize textarea heights
        $('textarea').each(function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Add character counter to question and answer fields
        $('#flashcard_question, #flashcard_answer').each(function() {
            const $textarea = $(this);
            const $counter = $('<span class="character-counter" style="display:block;margin-top:5px;color:#666;font-size:12px;"></span>');
            $textarea.after($counter);

            function updateCounter() {
                const length = $textarea.val().length;
                $counter.text(length + ' znakov');
            }

            $textarea.on('input', updateCounter);
            updateCounter();
        });
    });

})(jQuery);
