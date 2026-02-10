// Initialize progress tracking
function updateProgress() {
    const totalQuestions = parseInt(document.getElementById('totalQuestions').textContent);
    const answeredCount = document.querySelectorAll('.question-radio:checked').length;

    document.getElementById('questionsAnswered').textContent = answeredCount;
    document.getElementById('progressBar').style.width = (answeredCount / totalQuestions) * 100 + '%';
}

// Track radio button changes
document.querySelectorAll('.question-radio').forEach(radio => {
    radio.addEventListener('change', updateProgress);
});

// Form Submission
const testeForm = document.getElementById('testeForm');
if (testeForm) {
    testeForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const totalQuestions = parseInt(document.querySelector('[name="total_questions"]').value);
        const formData = new FormData(this);
        const responses = {};

        // Validate all responses
        let firstUnansweredIndex = -1;
        for (let i = 0; i < totalQuestions; i++) {
            const value = formData.get(`responses[${i}]`);
            if (!value) {
                if (firstUnansweredIndex === -1) {
                    firstUnansweredIndex = i;
                }
            } else {
                responses[i] = value;
            }
        }

        // If any question is missing, show toast and scroll to first unanswered
        if (firstUnansweredIndex !== -1) {
            // Show friendly toast notification
            if (window.BeabaDS && window.BeabaDS.toast) {
                BeabaDS.toast.show('warning', '⚠️ Questões não respondidas!', 'Responda todas as questões antes de enviar o teste.');
            } else {
                console.warn('Por favor, responda todas as questões antes de enviar.');
            }

            // Scroll to first unanswered question
            const unansweredCard = document.querySelector(`.test-question-card[data-question-index="${firstUnansweredIndex}"]`);
            if (unansweredCard) {
                // Add highlight class
                unansweredCard.classList.add('unanswered');

                // Scroll into view with smooth behavior
                setTimeout(() => {
                    unansweredCard.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }, 100);

                // Remove highlight after 4 seconds
                setTimeout(() => {
                    unansweredCard.classList.remove('unanswered');
                }, 4000);
            }
            return;
        }

        const data = {
            module_slug: formData.get('module_slug'),
            total_questions: totalQuestions,
            responses: responses
        };

        try {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '⏳ Processando...';

            // Get base URL from body data attribute
            const baseUrl = document.body.getAttribute('data-base') || '/app/';
            const submitUrl = baseUrl + 'prova/submit';

            const response = await fetch(submitUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                // Show success toast
                if (window.BeabaDS && window.BeabaDS.toast) {
                    BeabaDS.toast.show('success', '🎉 Parabéns!', `Sua pontuação: ${result.score}%`);
                }

                // Redirect after a short delay
                setTimeout(() => {
                    const baseUrl = document.body.getAttribute('data-base') || '/app/';
                    window.location.href = result.redirect_url || (baseUrl + 'modulos');
                }, 1500);
            } else {
                // Show error toast
                if (window.BeabaDS && window.BeabaDS.toast) {
                    BeabaDS.toast.show('error', '❌ Erro', result.error || 'Erro ao processar o teste. Tente novamente.');
                } else {
                    console.error(result.error || 'Erro ao processar o teste. Tente novamente.');
                }

                submitBtn.disabled = false;
                submitBtn.innerHTML = '✓ ENVIAR TESTE';
            }
        } catch (error) {
            console.error('Erro:', error);

            if (window.BeabaDS && window.BeabaDS.toast) {
                BeabaDS.toast.show('error', '❌ Erro de Conexão', 'Verifique sua conexão e tente novamente.');
            } else {
                console.error('Erro ao enviar o teste. Tente novamente.');
            }

            submitBtn.disabled = false;
            submitBtn.innerHTML = '✓ ENVIAR TESTE';
        }
    });

    // Wait for design system to be ready
    document.addEventListener('beaba:dsReady', function () {
        console.log('Beabá Design System ready for teste page');
    });
}