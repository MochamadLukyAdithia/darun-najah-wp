
document.addEventListener("DOMContentLoaded", function () {
    const popup = document.getElementById("psbPopup");
    const closeBtn = document.getElementById("closePopup");

    // tampilkan popup
    popup.classList.remove("hidden");
    popup.classList.add("flex");

    // tutup popup
    closeBtn.addEventListener("click", function () {
        popup.classList.add("hidden");
        popup.classList.remove("flex");
    });

    // klik area gelap = tutup
    popup.addEventListener("click", function (e) {
        if (e.target === popup) {
            popup.classList.add("hidden");
            popup.classList.remove("flex");
        }
    });
});
