var MAX_INPUTS = 3;
var droppedSave = [];

function toggleRequiredAttributes(showInitial) {
    var inputs = initialInputs.querySelectorAll('input, textarea, select');

    inputs.forEach(function (input) {
        if (showInitial) {
            input.setAttribute('required', 'required');
        } else {
            input.removeAttribute('required');
        }
    });
}

function toggleGeneratedInputsRequired(isRequired) {
    var generatedInputsElements = generatedInputs.querySelectorAll('input.droppable');
    generatedInputsElements.forEach(function (input) {
        if (isRequired) {
            input.setAttribute('required', 'required');
        } else {
            input.removeAttribute('required');
        }
    });
}

function resetFeedback(containerId, feedbackName) {
    var container = document.getElementById(containerId);
    var dynamicInputs = container.querySelectorAll('.dynamic-input-group');

    if (dynamicInputs.length > 0) {
        var firstInputGroup = dynamicInputs[0];
        var feedbackInput = firstInputGroup.querySelector('input[name="' + feedbackName + '[]"]');
        if (feedbackInput) {
            feedbackInput.value = 'TRUE';
            feedbackInput.setAttribute('readonly', true);
            feedbackInput.classList.add('trueFeedback');
            feedbackInput.previousElementSibling.classList.add('trueFeedback');
        }

        for (var i = 1; i < dynamicInputs.length; i++) {
            var inputGroup = dynamicInputs[i];
            var fbInput = inputGroup.querySelector('input[name="' + feedbackName + '[]"]');
            if (fbInput) {
                // fbInput.value = '';
                fbInput.removeAttribute('readonly');
            }
        }
    }
}

function checkAndToggleAddButton(containerId, addButton) {
    var container = document.getElementById(containerId);
    var currentInputs = container.querySelectorAll('input.droppable').length;

    if (currentInputs >= MAX_INPUTS) {
        addButton.style.display = 'none';
    } else {
        addButton.style.display = 'inline-block';
    }
}

function addDynamicInput(containerId, name, addButton, feedbackName) {
    var container = document.getElementById(containerId);
    var currentInputs = container.querySelectorAll('input.droppable').length;

    if (currentInputs >= MAX_INPUTS) {
        return;
    }

    var parentDiv = document.createElement('div');
    parentDiv.className = 'dynamic-input-group mb-3';

    var inputGroup = document.createElement('div');
    inputGroup.className = 'input-group mb-2 justify-content-center';

    var input = document.createElement('input');
    input.type = 'text';
    input.name = name + '[]';
    input.className = 'form-control droppable';
    input.placeholder = window.translations['drop text here'];
    input.required = true;

    var buttonGroup = document.createElement('div');
    buttonGroup.className = 'input-group-append';

    var removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'btn remove-btn';
    removeButton.innerHTML = "<i class='bx bx-trash'></i>";
    removeButton.style.borderRadius = '0 .375rem .375rem 0';
    removeButton.addEventListener('click', function () {
        container.removeChild(parentDiv);
        resetFeedback(containerId, feedbackName);
        checkAndToggleAddButton(containerId, addButton);
    });

    buttonGroup.appendChild(removeButton);
    inputGroup.appendChild(input);
    inputGroup.appendChild(buttonGroup);
    parentDiv.appendChild(inputGroup);

    var feedbackGroup = document.createElement('div');
    feedbackGroup.className = 'input-group mb-2 feedBack-group';

    var feedbackLabel = document.createElement('label');
    feedbackLabel.className = 'input-group-text';
    feedbackLabel.innerText = 'Feedback';

    var feedbackInput = document.createElement('input');
    feedbackInput.type = 'text';
    feedbackInput.name = feedbackName + '[]';
    feedbackInput.className = 'form-control';
    feedbackInput.placeholder = window.translations['input the feedback'];
    feedbackInput.required = true;

    feedbackGroup.appendChild(feedbackLabel);
    feedbackGroup.appendChild(feedbackInput);
    parentDiv.appendChild(feedbackGroup);
    container.appendChild(parentDiv);

    implementDragAndDrop();
    resetFeedback(containerId, feedbackName);
    checkAndToggleAddButton(containerId, addButton);
}

function dblclickDroppedData() {
    document.querySelectorAll('input[class*="dropped-from-"]').forEach(function (dropped) {
        dropped.addEventListener('dblclick', function (d) {
            d.preventDefault();
            let classId = Array.from(d.target.classList).findIndex(cls => cls.includes('dropped-from-'));
            let splitClassDropped = d.target.classList[classId].split('-')

            document.getElementById(`${splitClassDropped[2]}-${splitClassDropped[3]}`).style.display = 'block';
            d.target.value = '';
            d.target.classList.remove(d.target.classList[classId]);

            let findDroppedDataIndex = droppedSave.find(item => item.draggable === `${splitClassDropped[2]}-${splitClassDropped[3]}`);

            findDroppedDataIndex !== -1 && droppedSave.splice(findDroppedDataIndex, 1);
        });
    });
}

function implementDragAndDrop() {
    var draggables = document.querySelectorAll('.draggable');
    var droppables = document.querySelectorAll('.droppable');

    draggables.forEach(draggable => {
        draggable.addEventListener('dragstart', function (e) {
            e.dataTransfer.setData('text/plain', e.target.id);
        });
    });

    droppables.forEach((droppable, i) => {
        droppable.addEventListener('dragover', function (e) {
            e.preventDefault();
        });

        droppable.addEventListener('drop', function (e) {
            e.preventDefault();
            var id = e.dataTransfer.getData('text/plain');
            let data = document.getElementById(id).textContent;

            droppedData = {
                'droppable': i,
                'dragable': id
            };

            findDataDropped = droppedSave.find(item => item.dragable === id);
            !findDataDropped && droppedSave.push(droppedData);

            document.getElementById(id).style.display = 'none';
            e.target.classList.add('dropped-from-' + id);

            dblclickDroppedData();

            e.target.value = data;

            // if (e.target.value) {
            //     Swal.fire({
            //         title: 'Are you sure?',
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonText: 'Yes',
            //         cancelButtonText: 'Abort'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             e.target.value = data;
            //             Swal.fire(
            //                 'Succesfully!',
            //                 'Text succes on change.',
            //                 'success'
            //             );
            //         }
            //     });
            // } else {
            //     e.target.value = data;
            // }
        });
    });
}

function showRekomendasiItem(data) {
    if (!Array.isArray(data)) {
        console.error('Data bukan array:', data);
        return;
    }

    document.getElementById('textRekomendasiArea').innerHTML = '';

    data.forEach(function (item, i) {
        var rekomendasiElement = document.createElement('div');
        rekomendasiElement.className = 'draggable mb-3 rounded';
        rekomendasiElement.draggable = true;
        rekomendasiElement.id = 'draggable-' + i;
        rekomendasiElement.textContent = item;

        document.getElementById('textRekomendasiArea').appendChild(rekomendasiElement);
    });
}

document.addEventListener('translationsLoaded', function () {
    var analyzeButton = document.getElementById('analyzeBacaanBtn');
    var initialInputs = document.getElementById('initialInputs');
    var generatedInputs = document.getElementById('generatedInputs');
    var claimForm = document.getElementById('claimForm');
    var addGroundBtn = document.getElementById('addGroundBtn');
    var addWarrantBtn = document.getElementById('addWarrantBtn');
    var claimInput = document.getElementById('claimInput');
    claimInput.removeAttribute('required');

    const displayLoading = () => {
        document.querySelector('.loader-container').style.visibility = 'visible';
    }

    const hideLoading = () => {
        document.querySelector('.loader-container').style.visibility = 'hidden';
    }

    addGroundBtn.addEventListener('click', function () {
        addDynamicInput('groundContainer', 'groundGenerate', addGroundBtn, 'ground_feed_generate');
        console.log(window.translations['action']);

    });

    addWarrantBtn.addEventListener('click', function () {
        addDynamicInput('warrantContainer', 'warrantGenerate', addWarrantBtn, 'warrant_feed_generate');
    });

    analyzeButton.addEventListener('click', function () {
        let bacaanInput =
            document.querySelector('textarea[name="bacaan"]') ||
            document.querySelector('input[name="bacaan"]');

        if (!bacaanInput) {
            alert('Pilih material dulu');
            return;
        }

        var bacaan = bacaanInput.value;
        var token = document.querySelector('input[name="_token"]').value;

        displayLoading();
        fetch(generateUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ bacaan: bacaan })
        })
            .then(response => response.json())
            .then(data => {
                console.log('Error data:', data.errors, data);
                if (data.errors) {
                    const errorMessages = data.errors.join(', ');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessages,
                    });
                } else {
                    initialInputs.style.display = 'none';
                    generatedInputs.style.display = 'block';
                    claimInput.setAttribute('required', 'required');
                    toggleRequiredAttributes(false);
                    toggleGeneratedInputsRequired(true);

                    if (!data || !Array.isArray(data.result_data_texts)) {
                        console.error('Invalid response:', data);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to generate recommendations. Please try again.',
                        });

                        return;
                    }

                    showRekomendasiItem(data.result_data_texts);
                    implementDragAndDrop();
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: window.translations.notification['unexpected error'],
                    text: error,
                });
                console.log('Error:', error, error.message);
            })
            .finally(() => {
                hideLoading();
            });
    });

    claimForm.addEventListener('submit', function (event) {
        var formData = new FormData(claimForm);
        const inputDroppedSave = document.createElement('input');
        inputDroppedSave.name = 'droppedSave';
        inputDroppedSave.value = JSON.stringify(droppedSave);
        inputDroppedSave.style.display = 'none';

        if (generatedInputs.style.display === 'none') {
            var claim = document.querySelector('input[name="claim"]').value;
            var grounds = [];
            var warrants = [];
            var feedbackGrounds = [];
            var feedbackWarrants = [];

            for (let i = 0; i < 3; i++) {
                var groundValue = document.querySelector('input[name="ground[' + i + ']"]');
                var warrantValue = document.querySelector('input[name="warrant[' + i + ']"]');
                var groundFeedValue = document.querySelector('input[name="ground_feed[' + i + ']"]');
                var warrantFeedValue = document.querySelector('input[name="warrant_feed[' + i + ']"]');

                if (groundValue && warrantValue && groundFeedValue && warrantFeedValue) {
                    grounds.push(groundValue.value);
                    warrants.push(warrantValue.value);
                    feedbackGrounds.push(groundFeedValue.value);
                    feedbackWarrants.push(warrantFeedValue.value);
                }
            }

            formData.append('claim', claim);
            formData.append('ground', JSON.stringify(grounds));
            formData.append('warrant', JSON.stringify(warrants));
            formData.append('ground_feed', JSON.stringify(feedbackGrounds));
            formData.append('warrant_feed', JSON.stringify(feedbackWarrants));
        } else {
            var generatedClaim = document.getElementById('claimInput').value;
            formData.append('claim', generatedClaim);
            formData.append('droppedSave', droppedSave);

            var generatedGrounds = document.querySelectorAll('input[name="groundGenerate[]"]');
            var generatedGroundsFeedback = document.querySelectorAll('input[name="ground_feed_generate[]"]');
            var generatedWarrants = document.querySelectorAll('input[name="warrantGenerate[]"]');
            var generatedWarrantsFeedback = document.querySelectorAll('input[name="warrant_feed_generate[]"]');

            generatedGrounds.forEach(function (input, index) {
                formData.append('groundGenerate[]', input.value);
                formData.append('ground_feed_generate[]', generatedGroundsFeedback[index].value);
            });

            generatedWarrants.forEach(function (input, index) {
                formData.append('warrantGenerate[]', input.value);
                formData.append('warrant_feed_generate[]', generatedWarrantsFeedback[index].value);
            });

            claimForm.append(inputDroppedSave);
        }
    });

    implementDragAndDrop();
    var radios = document.querySelectorAll('.kunci-radio');
    const checkedRadioBefore = document.querySelector('input[type="radio"].kunci-radio:checked');
    let indexCheckedBefore = checkedRadioBefore.getAttribute("data-index");

    radios.forEach(function (radio) {
        radio.addEventListener('click', function () {
            var otherFeedbackGround = document.querySelector('input[name="ground_feed[' + indexCheckedBefore + ']"]');
            var otherFeedbackWarrant = document.querySelector('input[name="warrant_feed[' + indexCheckedBefore + ']"]');

            otherFeedbackGround.value = '';
            otherFeedbackWarrant.value = '';

            otherFeedbackGround.removeAttribute('readonly');
            otherFeedbackWarrant.removeAttribute('readonly');

            var index = this.getAttribute('data-index');

            var feedbackGround = document.querySelector('input[name="ground_feed[' + index + ']"]');
            var feedbackWarrant = document.querySelector('input[name="warrant_feed[' + index + ']"]');

            feedbackGround.value = 'TRUE';
            feedbackWarrant.value = 'TRUE';

            feedbackGround.setAttribute('readonly', true);
            feedbackWarrant.setAttribute('readonly', true);

            indexCheckedBefore = index;

            // radios.forEach(function (otherRadio) {
            //     if (otherRadio !== radio) {
            //         var otherIndex = otherRadio.getAttribute('data-index');
            //         var otherFeedbackGround = document.querySelector('input[name="ground_feed[' + otherIndex + ']"]');
            //         var otherFeedbackWarrant = document.querySelector('input[name="warrant_feed[' + otherIndex + ']"]');

            //         otherFeedbackGround.value = '';
            //         otherFeedbackWarrant.value = '';

            //         otherFeedbackGround.removeAttribute('readonly');
            //         otherFeedbackWarrant.removeAttribute('readonly');
            //     }
            // });
        });
    });
});


function analyzeSession(dataRekomendasi, dataOld) {
    const claimInput = document.getElementById('claimInput');
    claimInput.setAttribute('required', 'required');
    claimInput.value = dataOld.claimInput;
    droppedSave = JSON.parse(dataOld.droppedSave);
    toggleRequiredAttributes(false);
    toggleGeneratedInputsRequired(true);

    showRekomendasiItem(dataRekomendasi);

    dataOld.groundGenerate && dataOld.groundGenerate.forEach(function (item, i) {
        const addGroundBtn = document.getElementById('addGroundBtn');
        addDynamicInput('groundContainer', 'groundGenerate', addGroundBtn, 'ground_feed_generate');

        const groundGeneratedInput = document.querySelectorAll('input[name="groundGenerate[]"]');
        groundGeneratedInput[i].value = item;

        const groundGeneratedFeed = document.querySelectorAll('input[name="ground_feed_generate[]"]');
        groundGeneratedFeed[i].value = dataOld.ground_feed_generate[i];
    });

    dataOld.warrantGenerate && dataOld.warrantGenerate.forEach(function (item, i) {
        const addWarrantBtn = document.getElementById('addWarrantBtn');
        addDynamicInput('warrantContainer', 'warrantGenerate', addWarrantBtn, 'warrant_feed_generate');

        const warrantGeneratedInput = document.querySelectorAll('input[name="warrantGenerate[]"]');
        warrantGeneratedInput[i].value = item;

        const warrantGeneratedFeed = document.querySelectorAll('input[name="warrant_feed_generate[]"]');
        warrantGeneratedFeed[i].value = dataOld.warrant_feed_generate[i];
    });

    let dataDropped = dataOld.droppedSave ? JSON.parse(dataOld.droppedSave) : null;
    let droppableInput = document.querySelectorAll('.droppable');
    // console.log(droppableInput);

    dataDropped && dataDropped.forEach(dropped => {
        document.getElementById(dropped.dragable).style.display = 'none';

        droppableInput[dropped.droppable].classList.add('dropped-from-' + dropped.dragable);
    });

    implementDragAndDrop();
    dblclickDroppedData();
}
