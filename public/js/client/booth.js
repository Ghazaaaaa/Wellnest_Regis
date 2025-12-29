function initBoothJS() {
    const COLORS = {
        bronze: "#B15842",
        silver: "#5D6460",
        gold: "#B0933E",
        diamond: "#158F8B",
        "diamond-custom": "#EC7FA9",
        platinum: "#5C7A94",
        umkm: "#FF7D78",
    };

    function chooseColor(id) {
        return Object.keys(COLORS)
            .sort((a, b) => b.length - a.length)
            .find((key) => id.includes(`${key}-`))
            ? COLORS[id.split("-")[0]] || null
            : null;
    }


    let isLoading = false;

    Array.from(document.getElementsByClassName("booth_rects")).forEach(
        (booth_rect) => {
            const children = booth_rect.children;
            Array.from(children).forEach((rect) => {
                rect.classList.add("hoverable-rect");
                rect.addEventListener("click", () => {
                    if (isLoading) return;
                    isLoading = true;

                    const selectedBooth = JSON.parse(
                        localStorage.getItem("selectedBoothsClient")
                    );

                    if (selectedBooth) {
                        const selectedBoothElememt =
                            document.getElementById(selectedBooth);
                        if (selectedBoothElememt != null) {
                            selectedBoothElememt.style.strokeWidth = "1";
                            document
                                .getElementById(selectedBooth)
                                .classList.add("hoverable-rect");
                        }
                    }
                    rect.style.strokeWidth = "20";

                    document.getElementById(
                        "booth-in-choice-name"
                    ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;
                    document.getElementById(
                        "booth-in-choice-description"
                    ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;

                    localStorage.setItem(
                        "selectedBoothsClient",
                        JSON.stringify(rect.id)
                    );

                    $.ajax({
                        url: route("client.get-booth-details", { id: rect.id }),
                        type: "GET",
                        success: function (result) {
                            isLoading = false;
                            if (result.success) {
                                const booth = result.data.booth;
                                const boothCategory = booth.category;
                                const boothElement = document.getElementById(
                                    rect.id
                                );

                                const boothColor = chooseColor(booth.name);

                                document.getElementById(
                                    "booth-in-choice-name"
                                ).innerText = booth.name;
                                document.getElementById(
                                    "booth-in-choice-description"
                                ).innerText = boothCategory.description;
                                document.getElementById(
                                    "booth-in-choice-color"
                                ).style.backgroundColor = boothColor;

                                document.getElementById(
                                    "booth-selected-empty"
                                ).style.display = "none";
                                document.getElementById(
                                    "booth-selected"
                                ).style.display = "";

                                // Gaya stroke seperti fungsi kedua
                                if (boothElement) {
                                    boothElement.style.stroke = "black";
                                    boothElement.style.strokeWidth = "20";
                                }

                                // Detail Order
                                const boothOrderDetails =
                                    booth.order_details ?? [];
                                const boothBookedElement =
                                    document.getElementById("booth-booked-by");
                                const boothNotesElement =
                                    document.getElementById("booth-notes");
                                const boothSubproductElement =
                                    document.getElementById("booth-subproduct");
                                const boothPriceElement =
                                    document.getElementById("booth-price");
                                const boothPaymentStatusElement =
                                    document.getElementById(
                                        "booth-payment-status"
                                    );

                                if (boothOrderDetails.length !== 0) {
                                    const boothOrderDetail =
                                        boothOrderDetails[0];
                                    const customer =
                                        boothOrderDetail.order.customer;

                                    boothBookedElement.innerHTML = `<a class="text-warning" target="_blank" href='/admin/dashboard/customers/${customer.id}'>Booked by : ${customer.name}</a>`;
                                    boothNotesElement.innerText = `Notes: ${boothOrderDetail.notes}`;
                                    boothSubproductElement.innerText = `Booth Type : ${boothOrderDetail.subproduct.name}`;
                                    boothPriceElement.innerText = formatRupiah(
                                        boothOrderDetail.product_price
                                    );
                                    boothPaymentStatusElement.innerText = `Payment status : ${capitalizeWords(
                                        boothOrderDetail.order_detail_status
                                            .status
                                    )}`;
                                } else {
                                    boothBookedElement.innerText = "Available";
                                    boothBookedElement.classList.add(
                                        "text-primary"
                                    );

                                    boothNotesElement.innerText = "";
                                    boothSubproductElement.innerText = "";
                                    boothPriceElement.innerText = "";
                                    boothPaymentStatusElement.innerText = "";
                                }
                            }
                        },
                        error: function (error) {
                            isLoading = false;

                            rect.style.strokeWidth = "1";

                            if (selectedBooth) {
                                const prevBoothElement =
                                    document.getElementById(selectedBooth);
                                if (prevBoothElement != null) {
                                    prevBoothElement.style.fill =
                                        chooseColor(selectedBooth);
                                }

                                localStorage.setItem(
                                    "selectedBoothsClient",
                                    JSON.stringify(selectedBooth)
                                );
                            }

                            createDismissableAlert(
                                "danger",
                                `Failed to select booth, please try again`,
                                "#booth-selected-alerts-container",
                                3
                            );
                        },
                    });
                });
            });
        }
    );

    const svg = document.getElementById("zoomableSVG");
    const container = document.getElementById("svgContainer");
    const zoomLevelText = document.getElementById("zoom-level");
    let scale = 1,
        offsetX = 0,
        offsetY = 0,
        isDragging = false;

    function updateTransform() {
        let minOffset = 100;
        let maxOffset = 300;
        let maxScale = 3;

        let clampedScale = Math.min(scale, maxScale);
        let offsetconstant =
            minOffset +
            (clampedScale - 1) * ((maxOffset - minOffset) / (maxScale - 1));

        offsetX = Math.min(
            Math.max(offsetX, -offsetconstant * scale),
            offsetconstant * scale
        );
        offsetY = Math.min(
            Math.max(offsetY, -offsetconstant * scale),
            offsetconstant * scale
        );

        svg.style.transform = `translate(${offsetX}px, ${offsetY}px) scale(${scale})`;
        zoomLevelText.textContent = `${Math.round(scale * 100)}%`;
    }

    $("#zoom-in").click(() => {
        if (scale < 4.0) {
            scale += 0.1;
            updateTransform();
        }
    });
    $("#zoom-out").click(() => {
        if (scale > 0.2) scale -= 0.1;
        updateTransform();
    });

    container.addEventListener("mousedown", (e) => {
        isDragging = true;
        startX = e.clientX - offsetX;
        startY = e.clientY - offsetY;
        container.style.cursor = "grabbing";
    });
    container.addEventListener("mousemove", (e) => {
        if (isDragging) {
            offsetX = e.clientX - startX;
            offsetY = e.clientY - startY;
            updateTransform();
        }
    });
    container.addEventListener("mouseup", () => {
        isDragging = false;
        container.style.cursor = "grab";
    });
    container.addEventListener("mouseleave", () => {
        isDragging = false;
        container.style.cursor = "grab";
    });

    $(document).ready(() => {
        initBooths();


        setInterval(()=> {
            initBooths()

            const selectedBooths = JSON.parse(
                localStorage.getItem("selectedBoothsClient")
            );
    
            if (!selectedBooths) {
                document.getElementById("booth-selected").style.display = "none";
                return;
            }
    
            $.get(
                route("client.get-booth-details", { id: selectedBooths }),
                (result) => {
                    if (!result.success) return;
    
                    const boothData = result.data.booth;
                    const boothElement = document.getElementById(selectedBooths);
    
                    if (!boothElement) return;
    
                    const boothCategory = boothData.category;
                    const boothColor = chooseColor(selectedBooths);
    
                    document.getElementById("booth-selected-empty").style.display =
                        "none";
    
                    document.getElementById("booth-in-choice-name").innerText =
                        boothData.name;
    
                    document.getElementById(
                        "booth-in-choice-description"
                    ).innerText = boothCategory.description;
                    document.getElementById(
                        "booth-in-choice-color"
                    ).style.backgroundColor = boothColor;
    
                    (boothElement.style.stroke = "black"),
                        (boothElement.style.strokeWidth = "20");
                    // Handle Order Detail Booth
                    const boothOrderDetails = boothData.order_details ?? [];
                    const boothBookedElement =
                        document.getElementById("booth-booked-by");
                    const boothNotesElement =
                        document.getElementById("booth-notes");
    
                    const boothSubproductElement =
                        document.getElementById("booth-subproduct");
    
                    const boothPriceElement =
                        document.getElementById("booth-price");
    
                    const boothPaymentStatusElement = document.getElementById(
                        "booth-payment-status"
                    );
                    if (boothOrderDetails.length != 0) {
                        const boothOrderDetail = boothOrderDetails[0];
                        const customer = boothOrderDetail.order.customer;
                        boothBookedElement.innerHTML = `<a class="text-warning" target="blank" href='/admin/dashboard/customers/${customer.id}'>Booked by : ${customer.name}</a>`;
    
                        boothNotesElement.innerText = `Notes: ${boothOrderDetail.notes}`;
                        boothSubproductElement.innerText = `Booth Type : ${boothOrderDetail.subproduct.name}`;
                        boothPriceElement.innerText = formatRupiah(
                            boothOrderDetail.product_price
                        );
                        boothPaymentStatusElement.innerText = `Payment status : ${capitalizeWords(
                            boothOrderDetail.order_detail_status.status
                        )}`;
                    } else {
                        boothBookedElement.innerText = "Available";
                        boothBookedElement.classList.add("text-primary");
    
                        boothNotesElement.innerText = "";
                        boothSubproductElement.innerHTML = "";
                        boothPriceElement.innerHTML = "";
                        boothPaymentStatusElement.innerHTML = "";
                    }
                }
            ).fail(console.error);
        },5000)

    });

    function initBooths() {
        $.ajax({
            url: route("booth.get-booths", { flag: "unavailable" }),
            type: "GET",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (result) {
                const unavailableBooths = result.data
                    ? result.data.booths
                    : null;
                if (!unavailableBooths) {
                    return;
                }
                unavailableBooths.forEach((booth) => {
                    const boothElement = document.getElementById(booth.name);
                    boothElement.style.fill = chooseColor(booth.name);
                    // boothElement.style.pointerEvents = "none";

                    boothElement.style.opacity = "0.2";
                    // boothElement.style.cursor = "not-allowed";
                });
            },
            error: function (error) {},
        });
    }
}

function hideAlert(boothId) {
    let alertBox = document.getElementById(`alert-${boothId}`);
    if (alertBox) {
        alertBox.classList.add("d-none");
    }
}
