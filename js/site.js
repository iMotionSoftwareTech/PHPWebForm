document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("userModal");
    const openBtn = document.getElementById("btnNewUser");
    const closeBtn = document.querySelector(".close");

    openBtn.addEventListener("click", function () {
        modal.style.display = "block";
    });

    closeBtn.addEventListener("click", function () {
        modal.style.display = "none";
    });

    window.addEventListener("click", function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });

});