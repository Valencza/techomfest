document.getElementById('checkAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('input[name="materials[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

const checkboxes = document.querySelectorAll('input[name="materials[]"]');
checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const allChecked = [...checkboxes].every(cb => cb.checked);
        document.getElementById('checkAll').checked = allChecked;
    });
});
