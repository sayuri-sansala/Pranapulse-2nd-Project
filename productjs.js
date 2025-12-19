document.addEventListener("DOMContentLoaded", () => {
    const openFormBtn = document.getElementById("open-form-btn");

    openFormBtn.addEventListener("click", () => {
        window.location.href = "ORDER/form.php"; // redirect to form.php
    });
});