document.addEventListener('DOMContentLoaded', function () {
    var deleteBrandModal = document.getElementById('deleteBrandModal');
    var deleteBrandIdInput = document.getElementById('delete_brand_id');
    var deleteBrandNameSpan = document.getElementById('delete_brand_name');

    // Attach click event to all delete buttons
    var deleteButtons = document.querySelectorAll('button[data-bs-target="#deleteBrandModal"]');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Find the brand id and name from the row or button attributes
            var row = button.closest('tr');
            var brandId = row.querySelector('a.btn-info').href.split('id=')[1];
            var brandName = row.querySelector('td:nth-child(2)').textContent.trim();

            // Set the values in the modal
            deleteBrandIdInput.value = brandId;
            deleteBrandNameSpan.textContent = brandName;
        });
    });

    // Edit modal dynamic data setting
    var editBrandModal = document.getElementById('editBrandModal');
    var editBrandIdInput = document.getElementById('edit_brand_id');
    var editBrandNameInput = document.getElementById('edit_brand_name');

    var editButtons = document.querySelectorAll('button[data-bs-target="#editBrandModal"]');
    editButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var row = button.closest('tr');
            var brandId = row.querySelector('a.btn-info').href.split('id=')[1];
            var brandName = row.querySelector('td:nth-child(2)').textContent.trim();

            editBrandIdInput.value = brandId;
            editBrandNameInput.value = brandName;
        });
    });
});
