function initProfileJS() {
    $("#profile-form").submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        $.ajax({
            url: route("exhibitor.update-profile"), // Tidak perlu mengirim userId
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                $("#alert-container").html(`
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ${response.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
    
                // Hapus pesan error yang ada sebelumnya
                $('.error-message').remove();
    
                // Reload halaman setelah 2 detik
                setTimeout(function () {
                    location.reload();
                    window.scrollTo(0, 0);
                }, 2000);
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                $('.error-message').remove(); // Hapus error sebelumnya
            
                // Buat list error dalam alert Bootstrap
                let errorMessages = "<ul>";
                $.each(errors, function (key, value) {
                    errorMessages += `<li>${value[0]}</li>`; // Ambil pesan pertama dari setiap error
                    let inputField = $("#" + key);
                    inputField.after('<div class="error-message text-danger">' + value[0] + "</div>");
                });
                errorMessages += "</ul>";
            
                // Tampilkan alert error
                $("#alert-container").html(`
                    <div id="alert-form-error" class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${errorMessages}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
            },
            
            completed: function () {
                
            },
        });
    });
}
