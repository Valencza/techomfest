document.addEventListener('DOMContentLoaded', function () {
    var radios = document.querySelectorAll('.kunci-radio');
    var nonTrueFeedbackByIndex = {};

    function getFeedbackPair(index) {
        return {
            ground: document.querySelector('.feedback-ground[data-index="' + index + '"]'),
            warrant: document.querySelector('.feedback-warrant[data-index="' + index + '"]')
        };
    }

    // Cache non-TRUE values so moving key does not permanently erase custom feedback.
    document.querySelectorAll('.feedback-ground, .feedback-warrant').forEach(function (input) {
        var idx = input.getAttribute('data-index');
        if (!nonTrueFeedbackByIndex[idx]) {
            nonTrueFeedbackByIndex[idx] = { ground: '', warrant: '' };
        }

        if (input.classList.contains('feedback-ground') && input.value !== 'TRUE') {
            nonTrueFeedbackByIndex[idx].ground = input.value;
        }

        if (input.classList.contains('feedback-warrant') && input.value !== 'TRUE') {
            nonTrueFeedbackByIndex[idx].warrant = input.value;
        }

        input.addEventListener('input', function () {
            if (this.value === 'TRUE') {
                return;
            }

            if (!nonTrueFeedbackByIndex[idx]) {
                nonTrueFeedbackByIndex[idx] = { ground: '', warrant: '' };
            }

            if (this.classList.contains('feedback-ground')) {
                nonTrueFeedbackByIndex[idx].ground = this.value;
            } else if (this.classList.contains('feedback-warrant')) {
                nonTrueFeedbackByIndex[idx].warrant = this.value;
            }
        });
    });

    // Initialize: set checked radio's feedback to TRUE and readonly on page load
    radios.forEach(function (radio) {
        if (radio.checked) {
            var idx = radio.getAttribute('data-index');
            var pair = getFeedbackPair(idx);
            if (pair.ground && pair.warrant) {
                pair.ground.value = 'TRUE';
                pair.warrant.value = 'TRUE';
                pair.ground.setAttribute('readonly', true);
                pair.warrant.setAttribute('readonly', true);
            }
        }
    });

    radios.forEach(function (radio) {
        radio.addEventListener('click', function () {
            var selectedIndex = this.getAttribute('data-index');

            radios.forEach(function (otherRadio) {
                var currentIndex = otherRadio.getAttribute('data-index');
                var pair = getFeedbackPair(currentIndex);
                if (!pair.ground || !pair.warrant) {
                    return;
                }

                if (!nonTrueFeedbackByIndex[currentIndex]) {
                    nonTrueFeedbackByIndex[currentIndex] = { ground: '', warrant: '' };
                }

                if (currentIndex === selectedIndex) {
                    if (pair.ground.value !== 'TRUE') {
                        nonTrueFeedbackByIndex[currentIndex].ground = pair.ground.value;
                    }
                    if (pair.warrant.value !== 'TRUE') {
                        nonTrueFeedbackByIndex[currentIndex].warrant = pair.warrant.value;
                    }

                    pair.ground.value = 'TRUE';
                    pair.warrant.value = 'TRUE';
                    pair.ground.setAttribute('readonly', true);
                    pair.warrant.setAttribute('readonly', true);
                    return;
                }

                if (pair.ground.value !== 'TRUE') {
                    nonTrueFeedbackByIndex[currentIndex].ground = pair.ground.value;
                }
                if (pair.warrant.value !== 'TRUE') {
                    nonTrueFeedbackByIndex[currentIndex].warrant = pair.warrant.value;
                }

                pair.ground.value = nonTrueFeedbackByIndex[currentIndex].ground || '';
                pair.warrant.value = nonTrueFeedbackByIndex[currentIndex].warrant || '';
                pair.ground.removeAttribute('readonly');
                pair.warrant.removeAttribute('readonly');
            });
        });
    });
});
