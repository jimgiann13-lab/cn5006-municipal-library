document.addEventListener("DOMContentLoaded", function () {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    const registerForm = document.getElementById("register-form");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            const username = document.getElementById("username").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const roleId = document.getElementById("role_id").value;
            const regCode = document.getElementById("reg_code").value.trim();
            const errorBox = document.getElementById("js-error-box");

            let errors = [];

            if (username.length < 3) {
                errors.push("Το username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.");
            }
            if (!emailRegex.test(email)) {
                errors.push("Εισάγετε έγκυρη διεύθυνση email.");
            }
            if (password.length < 6) {
                errors.push("Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
            }
            if (roleId !== "1" && roleId !== "2") {
                errors.push("Επιλέξτε ρόλο χρήστη (Μέλος ή Βιβλιοθηκονόμος).");
            }
            if (regCode === "") {
                errors.push("Συμπληρώστε τον ειδικό κωδικό εγγραφής.");
            }

            if (errors.length > 0) {
                e.preventDefault();
                errorBox.innerHTML = errors.join("<br>");
                errorBox.classList.remove("d-none");
            } else {
                errorBox.classList.add("d-none");
            }
        });
    }

    const loginForm = document.getElementById("login-form");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const errorBox = document.getElementById("js-error-box");

            let errors = [];

            if (!emailRegex.test(email)) {
                errors.push("Εισάγετε έγκυρη διεύθυνση email.");
            }
            if (password.trim() === "") {
                errors.push("Εισάγετε τον κωδικό πρόσβασής σας.");
            }

            if (errors.length > 0) {
                e.preventDefault();
                errorBox.innerHTML = errors.join("<br>");
                errorBox.classList.remove("d-none");
            } else {
                errorBox.classList.add("d-none");
            }
        });
    }
});