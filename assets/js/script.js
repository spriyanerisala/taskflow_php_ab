document.addEventListener("DOMContentLoaded", () => {

    const deleteButtons = document.querySelectorAll(
        ".delete-btn"
    );

    deleteButtons.forEach((button) => {

        button.addEventListener("click", (event) => {

            const form = button.closest("form");

            if (form && !form.hasAttribute("onsubmit")) {

                if (!confirm("Are you sure you want to delete?")) {
                    event.preventDefault();
                }

            }

        });

    });

});