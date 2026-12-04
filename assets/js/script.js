document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".toggle-password").forEach((button) => {
        button.addEventListener("click", () => {
            const input = document.getElementById(button.dataset.target);
            if (!input) return;

            const shouldShow = input.type === "password";
            input.type = shouldShow ? "text" : "password";
            button.textContent = shouldShow ? "Hide" : "Show";
            button.setAttribute(
                "aria-label",
                shouldShow ? "Hide password" : "Show password"
            );
        });
    });

    const form = document.querySelector('form[action="register.php"]');
    if (form) {
        form.addEventListener("submit", (event) => {
            const password = document.getElementById("password");
            const confirm = document.getElementById("confirm_password");
            if (password && confirm && password.value !== confirm.value) {
                event.preventDefault();
                confirm.setCustomValidity("Passwords do not match.");
                confirm.reportValidity();
            }
        });

        const confirm = document.getElementById("confirm_password");
        if (confirm) {
            confirm.addEventListener("input", () => confirm.setCustomValidity(""));
        }
    }
});
