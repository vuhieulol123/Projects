document.addEventListener("DOMContentLoaded", function() {
    const resetBtn = document.querySelector("button[type='reset']");
    resetBtn.addEventListener("click", function() {
        window.location.href = window.location.pathname; // Reset form bằng cách reload trang
    });
});
