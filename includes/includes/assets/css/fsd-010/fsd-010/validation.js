
document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll("form");

    forms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            const message = document.createElement("p");
            message.setAttribute("role", "status");
            message.textContent =
                "Your form is valid and ready for submission.";

            const oldMessage = form.querySelector('[role="status"]');
            if (oldMessage) {
                oldMessage.remove();
            }

            form.appendChild(message);
        });
    });
});
