document.addEventListener("DOMContentLoaded", function () {
  // Type Switcher for Add Product Page
  const typeSelect = document.getElementById("productType");

  if (typeSelect) {
    // Handle type change
    typeSelect.addEventListener("change", function () {
      const selectedType = this.value;

      // Hide all type-specific fields
      document.querySelectorAll(".type-fields").forEach(function (el) {
        el.style.display = "none";
        // Disable inputs when hidden
        el.querySelectorAll("input").forEach(function (input) {
          input.required = false;
        });
      });

      // Show selected type fields
      if (selectedType) {
        const typeFields = document.getElementById(selectedType);
        if (typeFields) {
          typeFields.style.display = "block";
          // Enable inputs when shown
          typeFields.querySelectorAll("input").forEach(function (input) {
            input.required = true;
          });
        }
      }
    });

    // Trigger change on page load (for form resubmission with errors)
    if (typeSelect.value) {
      typeSelect.dispatchEvent(new Event("change"));
    }
  }

  // Mass Delete Button
  const deleteBtn = document.getElementById("delete-product-btn");
  const deleteForm = document.getElementById("delete-form");

  if (deleteBtn && deleteForm) {
    deleteBtn.addEventListener("click", function () {
      const checkedBoxes = document.querySelectorAll(
        ".delete-checkbox:checked"
      );

      if (checkedBoxes.length === 0) {
        alert("Please select at least one product to delete.");
        return;
      }

      if (
        confirm(
          "Are you sure you want to delete " +
            checkedBoxes.length +
            " product(s)?"
        )
      ) {
        deleteForm.submit();
      }
    });
  }
});
