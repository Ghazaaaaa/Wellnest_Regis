function formatRupiah(angka) {
    return "Rp. " + new Intl.NumberFormat("id-ID").format(Math.floor(angka));
}

function parseRupiah(rupiah) {
    return parseInt(rupiah.replace(/Rp\.|\./g, "").trim(), 10) || 0;
}

function createDismissableAlert(type, message, container, dismissIn = 0) {  
    let alertType = "alert-primary"; // Default type
    switch (type) {
        case "success":
            alertType = "alert-success";
            break;
        case "error":
        case "danger":
            alertType = "alert-danger";
            break;
        case "warning":
            alertType = "alert-warning";
            break;
        case "info":
            alertType = "alert-info";
            break;
        default:
            alertType = "alert-primary"; // Default jika tipe tidak dikenali
    }

    const alertElement = $(`
        <div class="alert ${alertType} alert-dismissible fade show mt-3 mb-3" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `);

    // Tambahkan alert ke dalam container tanpa menghapus konten sebelumnya
    $(container).append(alertElement);

    // Jika dismissIn > 0, auto-hide alert setelah x detik
    if (dismissIn > 0) {
        setTimeout(() => {
            alertElement.fadeOut(300, function() {
                $(this).remove();
            });
        }, dismissIn * 1000);
    }
}

function capitalizeWords(str) {
    return str.replace(/\b\w/g, char => char.toUpperCase());
}