document.addEventListener("DOMContentLoaded", function () {

    // Konfirmasi sebelum menonaktifkan data
    const links = document.querySelectorAll(
        '[data-confirm]'
    );

    links.forEach(function (link) {

        link.addEventListener("click", function (event) {

            const pesan = link.getAttribute("data-confirm");

            if (!confirm(pesan)) {
                event.preventDefault();
            }

        });

    });

});