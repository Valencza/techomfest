document.querySelectorAll('.checkAllByLevel').forEach(levelCheckbox => {
    levelCheckbox.addEventListener('change', function() {
        const level = this.id.split('_')[1];
        const checkboxes = document.querySelectorAll('.checkbox-level-' + level);
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
});

document.querySelectorAll('.checkbox-peserta').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const level = this.classList[1].split('-')[2];
        const levelCheckboxes = document.querySelectorAll('.checkbox-level-' + level);
        const allChecked = [...levelCheckboxes].every(cb => cb.checked);
        const anyChecked = [...levelCheckboxes].some(cb => cb.checked);

        const checkAll = document.getElementById('checkAll_' + level);
        if (checkAll) { // Check if checkAll exists
            checkAll.checked = allChecked;
            checkAll.indeterminate = !allChecked && anyChecked;

            // Only show the checkAll checkbox if there are any checked items
            if (!anyChecked) {
                checkAll.checked = false;
                checkAll.indeterminate = false;
                checkAll.style.display = 'none'; // Hide if no checkboxes are checked
            } else {
                checkAll.style.display = ''; // Show if any checkboxes are checked
            }
        } else {
            console.warn('Checkbox for level ' + level + ' not found.'); // Optional logging
        }
    });
});
