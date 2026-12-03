document.addEventListener('DOMContentLoaded', () => {
    const formView = document.getElementById('feedbackFormView');
    const successView = document.getElementById('feedbackSuccessView');
    const form = document.getElementById('feedbackForm');

    if (!form) return;

    const laserIdSelect = document.getElementById('laserId');
    const laserIdError = document.getElementById('laserIdError');

    const statusGrid = form.querySelector('.status-grid');
    const statusRadios = Array.from(form.querySelectorAll('input[name="prediction_status"]'));
    const statusCards = Array.from(form.querySelectorAll('.status-card'));
    const statusError = document.getElementById('predictionStatusError');

    const incorrectSection = document.getElementById('incorrectPredictionSection');
    const incorrectCheckboxes = Array.from(form.querySelectorAll('input[name="incorrect_predictions[]"]'));
    const checkboxCards = Array.from(form.querySelectorAll('.checkbox-card'));
    const incorrectError = document.getElementById('incorrectPredictionError');

    const commentInput = document.getElementById('commentInput');
    const commentCounter = document.getElementById('commentCounter');

    const cancelBtn = document.getElementById('cancelBtn');
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnLabel = submitBtn.querySelector('.btn-label');
    const submitSendIcon = submitBtn.querySelector('.btn-send-icon');
    const submitSpinner = submitBtn.querySelector('.btn-spinner');

    const backToFormBtn = document.getElementById('backToFormBtn');

    const cancelModal = document.getElementById('cancelConfirmModal');
    const cancelModalKeepBtn = document.getElementById('cancelModalKeepBtn');
    const cancelModalConfirmBtn = document.getElementById('cancelModalConfirmBtn');

    const MAX_COMMENT_LENGTH = 500;
    let isSubmitting = false;

    function setFieldError(errorEl, message, invalidEl = null) {
        if (!errorEl) return;
        if (message) {
            errorEl.textContent = message;
            errorEl.hidden = false;
            if (invalidEl) invalidEl.classList.add('has-error');
        } else {
            errorEl.textContent = '';
            errorEl.hidden = true;
            if (invalidEl) invalidEl.classList.remove('has-error');
        }
    }

    function updateLaserSelectAppearance() {
        if (laserIdSelect.value === '') {
            laserIdSelect.classList.add('is-placeholder');
        } else {
            laserIdSelect.classList.remove('is-placeholder');
        }
    }

    function updateStatusCards() {
        const selected = statusRadios.find((radio) => radio.checked);

        statusCards.forEach((card) => {
            const radio = card.querySelector('input[type="radio"]');
            card.classList.toggle('is-selected', Boolean(radio && radio.checked));
        });

        if (selected && selected.value === 'incorrect') {
            incorrectSection.hidden = false;
        } else {
            incorrectSection.hidden = true;
            clearIncorrectCheckboxes();
        }
    }

    function clearIncorrectCheckboxes() {
        incorrectCheckboxes.forEach((checkbox) => {
            checkbox.checked = false;
        });
        updateCheckboxCards();
        setFieldError(incorrectError, '');
    }

    function updateCheckboxCards() {
        checkboxCards.forEach((card) => {
            const checkbox = card.querySelector('input[type="checkbox"]');
            const checked = Boolean(checkbox && checkbox.checked);
            card.classList.toggle('is-checked', checked);
            if (checked) {
                card.classList.remove('has-error');
            }
        });
    }

    function updateCommentCounter() {
        if (commentInput.value.length > MAX_COMMENT_LENGTH) {
            commentInput.value = commentInput.value.slice(0, MAX_COMMENT_LENGTH);
        }
        const length = commentInput.value.length;
        commentCounter.textContent = `${length} / ${MAX_COMMENT_LENGTH}`;
        commentCounter.classList.toggle('is-limit', length >= MAX_COMMENT_LENGTH);

        commentInput.style.height = 'auto';
        commentInput.style.height = `${Math.max(110, commentInput.scrollHeight)}px`;
    }

    function hasUserInput() {
        const hasLaser = laserIdSelect.value !== '';
        const hasStatus = statusRadios.some((radio) => radio.checked);
        const hasIncorrect = incorrectCheckboxes.some((checkbox) => checkbox.checked);
        const hasComment = commentInput.value.trim() !== '';
        return hasLaser || hasStatus || hasIncorrect || hasComment;
    }

    function resetFormState() {
        form.reset();
        updateLaserSelectAppearance();
        updateStatusCards();
        clearIncorrectCheckboxes();
        updateCommentCounter();
        setFieldError(laserIdError, '', laserIdSelect);
        setFieldError(statusError, '', statusGrid);
        setFieldError(incorrectError, '');
        checkboxCards.forEach((card) => card.classList.remove('has-error'));
        commentInput.style.height = '110px';
    }

    function validateForm() {
        let firstInvalidTarget = null;
        let isValid = true;

        if (laserIdSelect.value === '') {
            setFieldError(laserIdError, 'Pilih Laser ID terlebih dahulu.', laserIdSelect);
            firstInvalidTarget = firstInvalidTarget || laserIdSelect;
            isValid = false;
        } else {
            setFieldError(laserIdError, '', laserIdSelect);
        }

        const selectedStatus = statusRadios.find((radio) => radio.checked);
        if (!selectedStatus) {
            setFieldError(statusError, 'Pilih Prediction Status (Correct atau Incorrect).', statusGrid);
            firstInvalidTarget = firstInvalidTarget || statusRadios[0];
            isValid = false;
        } else {
            setFieldError(statusError, '', statusGrid);
        }

        if (selectedStatus && selectedStatus.value === 'incorrect') {
            const anyChecked = incorrectCheckboxes.some((checkbox) => checkbox.checked);
            if (!anyChecked) {
                setFieldError(incorrectError, 'Pilih minimal satu prediksi (LCL atau LSL).');
                checkboxCards.forEach((card) => card.classList.add('has-error'));
                firstInvalidTarget = firstInvalidTarget || incorrectCheckboxes[0];
                isValid = false;
            } else {
                setFieldError(incorrectError, '');
                checkboxCards.forEach((card) => card.classList.remove('has-error'));
            }
        }

        if (!isValid && firstInvalidTarget) {
            firstInvalidTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalidTarget.focus({ preventScroll: true });
        }

        return isValid;
    }

    function setLoadingState(loading) {
        isSubmitting = loading;
        submitBtn.disabled = loading;
        submitSendIcon.hidden = loading;
        submitSpinner.hidden = !loading;
        submitBtnLabel.textContent = loading ? 'Submitting...' : 'Submit Feedback';
    }

    function collectPayload() {
        const selectedStatus = statusRadios.find((radio) => radio.checked);
        const incorrectPredictions = incorrectCheckboxes
            .filter((checkbox) => checkbox.checked)
            .map((checkbox) => checkbox.value);

        return {
            laser_id: laserIdSelect.value,
            prediction_status: selectedStatus ? selectedStatus.value : null,
            incorrect_predictions: selectedStatus && selectedStatus.value === 'incorrect' ? incorrectPredictions : [],
            comment: commentInput.value.trim(),
        };
    }

    // Isolated submission handler ready for future Laravel POST + MySQL integration
    function submitFeedbackDemo(payload) {
        setLoadingState(true);

        window.setTimeout(() => {
            void payload;
            setLoadingState(false);
            formView.hidden = true;
            successView.hidden = false;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }, 450);
    }

    function openCancelModal() {
        cancelModal.hidden = false;
        cancelModalKeepBtn.focus();
    }

    function closeCancelModal() {
        cancelModal.hidden = true;
        cancelBtn.focus();
    }

    laserIdSelect.addEventListener('change', () => {
        updateLaserSelectAppearance();
        if (laserIdSelect.value !== '') {
            setFieldError(laserIdError, '', laserIdSelect);
        }
    });

    statusRadios.forEach((radio) => {
        radio.addEventListener('change', () => {
            updateStatusCards();
            setFieldError(statusError, '', statusGrid);
        });
    });

    incorrectCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', () => {
            updateCheckboxCards();
            if (incorrectCheckboxes.some((item) => item.checked)) {
                setFieldError(incorrectError, '');
                checkboxCards.forEach((card) => card.classList.remove('has-error'));
            }
        });
    });

    commentInput.addEventListener('input', updateCommentCounter);

    cancelBtn.addEventListener('click', () => {
        if (hasUserInput()) {
            openCancelModal();
        } else {
            resetFormState();
        }
    });

    cancelModalKeepBtn.addEventListener('click', closeCancelModal);

    cancelModalConfirmBtn.addEventListener('click', () => {
        resetFormState();
        closeCancelModal();
    });

    cancelModal.addEventListener('click', (event) => {
        if (event.target === cancelModal) {
            closeCancelModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !cancelModal.hidden) {
            closeCancelModal();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (isSubmitting) return;
        if (!validateForm()) return;

        const payload = collectPayload();
        submitFeedbackDemo(payload);
    });

    backToFormBtn.addEventListener('click', () => {
        resetFormState();
        successView.hidden = true;
        formView.hidden = false;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    updateLaserSelectAppearance();
    updateStatusCards();
    updateCheckboxCards();
    updateCommentCounter();
});
