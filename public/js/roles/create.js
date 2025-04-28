$(document).ready(function () {
    document.addEventListener('DOMContentLoaded', function () {
        const parentCheckboxes = document.querySelectorAll('.parent-checkbox');

        parentCheckboxes.forEach(parent => {
            parent.addEventListener('change', function () {
                const parentId = this.getAttribute('data-parent');
                const children = document.querySelectorAll('.child-checkbox[data-parent="' +
                    parentId + '"]');
                children.forEach(child => {
                    child.checked = this.checked;
                });
            });
        });
    })
});