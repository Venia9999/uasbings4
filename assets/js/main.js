// =============================================
// TOEFL ONLINE - MAIN JAVASCRIPT
// =============================================

// ===== EXAM TIMER =====
let timerInterval = null;

function startTimer(totalSeconds, onComplete) {
    const timerEl = document.getElementById('timer');
    if (!timerEl) return;

    timerInterval = setInterval(() => {
        totalSeconds--;

        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        timerEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

        const timerBox = timerEl.closest('.exam-timer');
        if (totalSeconds <= 60 && timerBox) {
            timerBox.classList.add('danger');
        } else if (totalSeconds <= 300 && timerBox) {
            timerBox.classList.add('warning');
        }

        if (totalSeconds <= 0) {
            clearInterval(timerInterval);
            if (onComplete) onComplete();
        }
    }, 1000);
}

// ===== OPTION SELECTION HIGHLIGHT =====
document.addEventListener('change', function (e) {
    if (e.target.type === 'radio' && e.target.name) {
        const name = e.target.name;
        document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
            input.closest('.option-label').classList.remove('selected');
        });
        e.target.closest('.option-label').classList.add('selected');
    }
});

// ===== CONFIRM SUBMIT EXAM =====
function confirmSubmit() {
    const unanswered = getUnansweredCount();
    const msg = unanswered > 0
        ? `Anda masih memiliki ${unanswered} soal yang belum dijawab. Apakah Anda yakin ingin submit?`
        : 'Apakah Anda yakin ingin mengumpulkan jawaban?';
    return confirm(msg);
}

function getUnansweredCount() {
    const questions = document.querySelectorAll('.question-card');
    let count = 0;
    questions.forEach(q => {
        const radios = q.querySelectorAll('input[type="radio"]');
        if (radios.length > 0) {
            const answered = [...radios].some(r => r.checked);
            if (!answered) count++;
        }
    });
    return count;
}

// ===== QUESTION NAVIGATOR =====
function updateQuestionNav() {
    document.querySelectorAll('.q-nav-btn').forEach((btn, idx) => {
        const qNum = idx + 1;
        const radios = document.querySelectorAll(`input[name="q${qNum}"]`);
        if (radios.length && [...radios].some(r => r.checked)) {
            btn.classList.add('answered');
        }
    });
}

document.addEventListener('change', updateQuestionNav);

// ===== SCROLL TO QUESTION =====
function scrollToQuestion(num) {
    const target = document.getElementById(`question-${num}`);
    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ===== AUTO-SAVE ANSWERS (localStorage) =====
function saveAnswers(examType) {
    const answers = {};
    document.querySelectorAll('input[type="radio"]:checked').forEach(input => {
        answers[input.name] = input.value;
    });
    localStorage.setItem(`toefl_answers_${examType}`, JSON.stringify(answers));
}

function restoreAnswers(examType) {
    const saved = localStorage.getItem(`toefl_answers_${examType}`);
    if (!saved) return;
    const answers = JSON.parse(saved);
    Object.entries(answers).forEach(([name, value]) => {
        const input = document.querySelector(`input[name="${name}"][value="${value}"]`);
        if (input) {
            input.checked = true;
            input.closest('.option-label')?.classList.add('selected');
        }
    });
    updateQuestionNav();
}

// Auto-save every 30 seconds
setInterval(() => {
    const examType = document.body.dataset.examType;
    if (examType) saveAnswers(examType);
}, 30000);

// ===== FLASH MESSAGE AUTO-HIDE =====
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);

// ===== CONFIRM DELETE =====
function confirmDelete(message) {
    return confirm(message || 'Apakah Anda yakin ingin menghapus data ini?');
}

// ===== PREVIEW AUDIO FILE =====
function previewAudio(input) {
    if (input.files && input.files[0]) {
        const url = URL.createObjectURL(input.files[0]);
        const preview = document.getElementById('audio-preview');
        if (preview) {
            preview.src = url;
            preview.parentElement.style.display = 'block';
        }
    }
}

// ===== PASSAGE WORD COUNT =====
function updateWordCount(textarea, counterId) {
    const counter = document.getElementById(counterId);
    if (counter) {
        const words = textarea.value.trim().split(/\s+/).filter(Boolean).length;
        counter.textContent = `${words} kata`;
    }
}
