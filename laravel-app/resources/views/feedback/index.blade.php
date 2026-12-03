@extends('layouts.feedback-layout')

@section('title', 'PHILIPS | Laser Predictive Maintenance - Feedback')

@section('content')
<div class="feedback-shell">
    <div id="feedbackFormView" class="feedback-surface">
        <section class="hero-banner" aria-label="Laser Predictive Maintenance">
            <div class="hero-media" aria-hidden="true">
                <img
                    src="{{ asset('images/laser-machine-banner.jpg') }}"
                    alt="Industrial laser cutting machine head"
                    class="hero-image"
                    onerror="this.style.display='none';"
                >
                <div class="hero-overlay"></div>
            </div>

            <div class="hero-content">
                <div class="hero-icon-box" aria-hidden="true">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                        <path d="M9 14l2 2 4-4"></path>
                    </svg>
                </div>
                <div class="hero-text">
                    <h1 class="hero-title">Laser Predictive Maintenance</h1>
                    <p class="hero-subtitle">Maintenance Feedback</p>
                    <p class="hero-description">Berikan feedback terhadap hasil prediksi kondisi laser.</p>
                </div>
            </div>
        </section>

        <section class="feedback-card" aria-label="Maintenance Feedback Form">
            <form id="feedbackForm" novalidate data-demo-mode="true">
                @csrf

                {{-- Field 1: Laser ID --}}
                <div class="form-row" data-field-group="laser_id">
                    <div class="field-label-col">
                        <span class="field-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="10" r="3"></circle>
                                <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"></path>
                            </svg>
                        </span>
                        <label for="laserId" class="field-label">
                            Laser ID <span class="required-star" aria-hidden="true">*</span>
                        </label>
                    </div>
                    <div class="field-input-col">
                        <div class="select-wrapper">
                            <select
                                id="laserId"
                                name="laser_id"
                                class="form-select"
                                required
                                aria-required="true"
                                aria-describedby="laserIdHelp laserIdError"
                            >
                                <option value="">Pilih Laser ID</option>
                                @foreach ($laserIds as $laserId)
                                    <option value="{{ $laserId }}">{{ $laserId }}</option>
                                @endforeach
                            </select>
                            <span class="select-chevron" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </span>
                        </div>
                        <p id="laserIdHelp" class="field-helper">Pilih laser yang ingin dievaluasi.</p>
                        <p id="laserIdError" class="field-error" role="alert" hidden></p>
                    </div>
                </div>

                {{-- Field 2: Prediction Status --}}
                <div class="form-row" data-field-group="prediction_status">
                    <div class="field-label-col">
                        <span class="field-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </span>
                        <span id="predictionStatusLabel" class="field-label">
                            Prediction Status <span class="required-star" aria-hidden="true">*</span>
                        </span>
                    </div>
                    <div class="field-input-col">
                        <div
                            class="status-grid"
                            role="radiogroup"
                            aria-labelledby="predictionStatusLabel"
                            aria-required="true"
                            aria-describedby="predictionStatusError"
                        >
                            <label class="status-card status-card--correct" for="statusCorrect">
                                <input
                                    type="radio"
                                    id="statusCorrect"
                                    name="prediction_status"
                                    value="correct"
                                    class="status-radio"
                                >
                                <span class="status-card-icon status-card-icon--correct" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                </span>
                                <span class="status-card-text">
                                    <span class="status-card-title">Correct</span>
                                    <span class="status-card-desc">Semua prediksi sudah benar</span>
                                </span>
                            </label>

                            <label class="status-card status-card--incorrect" for="statusIncorrect">
                                <input
                                    type="radio"
                                    id="statusIncorrect"
                                    name="prediction_status"
                                    value="incorrect"
                                    class="status-radio"
                                >
                                <span class="status-card-icon status-card-icon--incorrect" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="15" y1="9" x2="9" y2="15"></line>
                                        <line x1="9" y1="9" x2="15" y2="15"></line>
                                    </svg>
                                </span>
                                <span class="status-card-text">
                                    <span class="status-card-title">Incorrect</span>
                                    <span class="status-card-desc">Ada prediksi yang tidak sesuai</span>
                                </span>
                            </label>
                        </div>
                        <p id="predictionStatusError" class="field-error" role="alert" hidden></p>
                    </div>
                </div>

                {{-- Field 3: Conditional Incorrect Prediction --}}
                <div
                    id="incorrectPredictionSection"
                    class="form-row form-row--conditional"
                    data-field-group="incorrect_predictions"
                    hidden
                >
                    <div class="field-label-col">
                        <span class="field-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        </span>
                        <span id="incorrectPredictionLabel" class="field-label">
                            Which prediction is incorrect? <span class="required-star" aria-hidden="true">*</span>
                        </span>
                    </div>
                    <div class="field-input-col">
                        <p class="field-helper field-helper--top">
                            Pilih prediksi yang tidak sesuai. Kamu dapat memilih satu atau keduanya.
                        </p>
                        <div
                            class="checkbox-grid"
                            role="group"
                            aria-labelledby="incorrectPredictionLabel"
                            aria-describedby="incorrectPredictionError"
                        >
                            <label class="checkbox-card" for="incorrectLcl">
                                <input
                                    type="checkbox"
                                    id="incorrectLcl"
                                    name="incorrect_predictions[]"
                                    value="LCL"
                                    class="checkbox-input"
                                >
                                <span class="checkbox-label">LCL Prediction</span>
                            </label>

                            <label class="checkbox-card" for="incorrectLsl">
                                <input
                                    type="checkbox"
                                    id="incorrectLsl"
                                    name="incorrect_predictions[]"
                                    value="LSL"
                                    class="checkbox-input"
                                >
                                <span class="checkbox-label">LSL Prediction</span>
                            </label>
                        </div>
                        <p id="incorrectPredictionError" class="field-error" role="alert" hidden></p>
                    </div>
                </div>

                {{-- Field 4: Comment --}}
                <div class="form-row form-row--comment" data-field-group="comment">
                    <div class="field-label-col">
                        <span class="field-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </span>
                        <label for="commentInput" class="field-label">Comment</label>
                    </div>
                    <div class="field-input-col">
                        <textarea
                            id="commentInput"
                            name="comment"
                            class="form-textarea"
                            maxlength="500"
                            rows="4"
                            placeholder="Tulis komentar atau catatan maintenance..."
                            aria-describedby="commentCounter"
                        ></textarea>
                        <div class="textarea-footer">
                            <span id="commentCounter" class="char-counter" aria-live="polite">0 / 500</span>
                        </div>
                    </div>
                </div>

                {{-- Form Footer --}}
                <div class="form-footer">
                    <div class="form-actions">
                        <button type="button" id="cancelBtn" class="btn btn-secondary">Cancel</button>
                        <button type="submit" id="submitBtn" class="btn btn-primary">
                            <svg class="btn-send-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                            <span class="btn-spinner" aria-hidden="true" hidden></span>
                            <span class="btn-label">Submit Feedback</span>
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </div>

    @include('feedback.success')
</div>

{{-- Cancel Confirmation Dialog --}}
<div
    id="cancelConfirmModal"
    class="modal-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cancelModalTitle"
    hidden
>
    <div class="modal-card">
        <h2 id="cancelModalTitle" class="modal-title">Reset Feedback Form?</h2>
        <p class="modal-body">Data yang sudah kamu isi pada form ini akan dihapus. Apakah kamu yakin ingin mereset form?</p>
        <div class="modal-actions">
            <button type="button" id="cancelModalKeepBtn" class="btn btn-secondary">Lanjut Mengisi</button>
            <button type="button" id="cancelModalConfirmBtn" class="btn btn-primary">Ya, Reset Form</button>
        </div>
    </div>
</div>
@endsection
