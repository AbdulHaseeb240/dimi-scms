
    // Get the select field for parent menu and url input
    const parentIdSelect = document.getElementById('parent_id');
    const urlInput = document.getElementById('url');

    // Function to update the required state of the URL field based on the Parent Menu selection
    // function toggleUrlRequired() {
    //     if (parentIdSelect.value === "") {
    //         urlInput.removeAttribute('required');
    //     } else {
    //         urlInput.setAttribute('required', 'required');
    //     }
    // }
    // Listen for changes in the parent_id select
    // parentIdSelect.addEventListener('change', toggleUrlRequired);

    // Initial check when the page loads
    // toggleUrlRequired();
    document.addEventListener('DOMContentLoaded', function () {
        const parentCheckboxes = document.querySelectorAll('.parent-checkbox');

        parentCheckboxes.forEach(parent => {
            parent.addEventListener('change', function () {
                const parentId = this.getAttribute('data-parent');
                const children = document.querySelectorAll('.child-checkbox[data-parent="' + parentId + '"]');
                children.forEach(child => {
                    child.checked = this.checked;
                });
            });
        });
    });