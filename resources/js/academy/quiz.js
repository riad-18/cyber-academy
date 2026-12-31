const SPINNER_DELAY_MS = 200;

const quizForm = document.getElementById('quiz-form');

if (quizForm) {
    const submitBtn = document.getElementById('quiz-submit-btn');
    const errorBox = document.getElementById('quiz-error');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const submitUrl = quizForm.dataset.submitUrl;
    let isSubmitting = false;

    function showError(message) {
        if (!errorBox) return;
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function clearError() {
        if (!errorBox) return;
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function collectAnswers() {
        const answers = [];
        quizForm.querySelectorAll('[data-question-id]').forEach((fieldset) => {
            const selected = fieldset.querySelector('input[type="radio"]:checked');
            if (selected) {
                answers.push({
                    question_id: fieldset.dataset.questionId,
                    option_id: selected.value,
                });
            }
        });
        return answers;
    }

    function startLoadingTimer() {
        return window.setTimeout(() => {
            if (!submitBtn) return;
            submitBtn.disabled = true;
            if (!submitBtn.querySelector('.btn-spinner')) {
                const spinner = document.createElement('span');
                spinner.className = 'btn-spinner';
                spinner.setAttribute('aria-hidden', 'true');
                submitBtn.prepend(spinner);
            }
        }, SPINNER_DELAY_MS);
    }

    function stopLoading(timerId) {
        window.clearTimeout(timerId);
        isSubmitting = false;
        if (!submitBtn) return;
        submitBtn.disabled = false;
        submitBtn.querySelector('.btn-spinner')?.remove();
    }

    quizForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (isSubmitting) return;

        clearError();
        const answers = collectAnswers();
        if (answers.length === 0) {
            showError('Please answer the questions before submitting.');
            return;
        }

        isSubmitting = true;
        const timerId = startLoadingTimer();

        try {
            const response = await fetch(submitUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ answers }),
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                showError(data.message || 'Could not submit your quiz. Please try again.');
                stopLoading(timerId);
                return;
            }

            window.location.href = data.redirect_url;
        } catch {
            showError('Network error while submitting your quiz. Please try again.');
            stopLoading(timerId);
        }
    });
}
