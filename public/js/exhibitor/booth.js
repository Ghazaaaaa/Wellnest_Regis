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

    function resetColorBooth(exceptIds = []) {
        document.querySelectorAll("rect").forEach((rect) => {
            if (!exceptIds.includes(rect.id)) {
                rect.style.fill = "#FFFFFF";
            }
        });
    }

    function addCartItem(booth, subproduct) {
        const boothImagesUrl = [];
        const boothImages = subproduct.subproduct_details;

        boothImages.forEach((boothImage) => {
            const assetUrl = `/images/booths/${boothImage.image}`;
            boothImagesUrl.push(assetUrl);
        });
        const assetUrl = document.querySelector(
            'meta[name="asset-url"]'
        ).content;
        const trashIcon = `${assetUrl}icons/trash.png`;
        const cartItem = `
            <div id="cart-item-${
                booth.id
            }" class="d-flex booth-selected-container-card">
                <div class="booth-left" style="background-color: ${chooseColor(
                    booth.name
                )}; width: 30px;"></div>
                <div class="booth-right">
                    <h3 class="booth-title mb-2">
                        <p id="booth-in-cart-name-${booth.id}">${booth.name}</p>
                        <i class="bi bi-trash" alt="Delete" class="delete-booth-in-cart" data-booth-id="${
            booth.id
        }" onClick="showModalDeleteBoothInCart(${booth.id})"></i>
                    </h3>
                        <div id="alert-${
                            booth.id
                        }" class="alert alert-warning alert-dismissible fade show d-none" role="alert">
                                    <p>
                                        <strong>Are you sure</strong> to delete this item from cart?
                                    </p>
                                    <div class="d-flex mt-3 gap-3">
                                        <button type="button" class="btn btn-outline-danger" onclick="deleteBoothInCart(${
                                            booth.id
                                        })">Delete</button>
                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="hideAlert( ${
                                                booth.id
                                            })">Cancel</button>
                                    </div>
                        </div>
                     <div id="booth-subproducts" class="mb-3">
                        <h5 class="mb-3">Booth type: <span>${subproduct.name}</span></h5>
                        </div>
                    <div class="booth-facilities mb-1">
                        <h5>Facilities</h5>
                        <ul>
                            <li><i class="bi bi-check"></i>${
                                booth.category.description
                            }</li>
                        </ul>
                    </div>
                    <p>
                        <button 
                            onclick="initModalBoothDesigns(this)" 
                                        id="button-view-booth-design-${
                                            booth.id
                                        }" 
                                        data-bs-toggle="modal"
                                        data-bs-target="#exampleModal" 
                                        class="btn btn-outline-secondary" 
                                        data-booth-designs=${JSON.stringify(
                                            boothImagesUrl
                                        )}
                                        data-booth-name=${booth.name}
                                        >
                                View Booth Design
                            </button>
                    </p>
                    <div>
                        <input data-booth-id=${
                            booth.id
                        } class="booth-description-input mt-1 mb-1" type="text" name="booth-description"
                        placeholder="Notes... (Optional) ">
                    <div>
                    <p id="booth-in-cart-price-${booth.id}">${formatRupiah(
            subproduct.price
        )}</p>
                </div>
            </div>`;

        $("#cart-container").append(cartItem);
    }

    $("#checkout-button").click(() => {
        document.getElementById("checkout-button").style.display = "none";
        document.getElementById("checkout-loading").style.display = "block";

        // Handling booth description:
        const inputs = document.querySelectorAll(".booth-description-input");
        const boothDescriptions = [];

        inputs.forEach((input) => {
            const boothId = input.getAttribute("data-booth-id");
            const description = input.value ?? "";
            boothDescriptions.push({
                booth_id: boothId,
                description: description,
            });
        });

        $.ajax({
            url: route("booth.checkout-process"),
            type: "POST",
            data: JSON.stringify({ boothDescriptions: boothDescriptions }),
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            contentType: "application/json",
            processData: false,
            success: function (result) {
                document.getElementById("checkout-loading").style.display =
                    "none";
                createDismissableAlert(
                    "success",
                    "Checkout Success!",
                    "#checkout-alerts-container"
                );
                setTimeout(function () {
                    location = "/dashboard/order?orderPage=unpaid";
                }, 2000);
            },
            error: function (error) {
                document.getElementById("checkout-loading").style.display =
                    "none";
                document.getElementById("checkout-button").style.display =
                    "block";
                if (error.responseJSON.reason == "booked") {
                    booths = error.responseJSON.data.booths;
                    booths.forEach((booth) => {
                        document.getElementById(
                            `booth-in-cart-name-${booth.booth.id}`
                        ).style.textDecoration = "line-through";
                        document.getElementById(
                            `booth-in-cart-price-${booth.booth.id}`
                        ).style.textDecoration = "line-through";
                        createDismissableAlert(
                            "danger",
                            `${capitalizeWords(
                                booth.booth.name
                            )} is now unavailable , please choose other booth!`,
                            "#checkout-alerts-container",
                            3
                        );
                    });
                    initBooths();
                } else if (error.responseJSON.reason == "empty") {
                    createDismissableAlert(
                        "danger",
                        `Cart is Empty!`,
                        "#checkout-alerts-container",
                        3
                    );
                } else if (
                    error.responseJSON.reason == "phone_number_not_found"
                ) {
                    createDismissableAlert(
                        "danger",
                        `A phone number is required, Please complete it on the 'Profile' page`,
                        "#checkout-alerts-container",
                        3
                    );
                } else {
                    createDismissableAlert(
                        "danger",
                        `Failed to checkout, please try again later`,
                        "#checkout-alerts-container",
                        3
                    );
                }
            },
        });
    });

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
                        localStorage.getItem("selectedBooths")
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
                        "booth-in-choice-price"
                    ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;
                    document.getElementById(
                        "booth-in-choice-description"
                    ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;


                    localStorage.setItem(
                        "selectedBooths",
                        JSON.stringify(rect.id)
                    );

                    $.ajax({
                        url: route("booth.get-booth-details", { id: rect.id }),
                        type: "GET",
                        success: function (result) {
                            isLoading = false; 
                            if (result.success) {
                                const booth = result.data.booth;
                                const boothCategory =
                                    booth.category;
                                document.getElementById(
                                    "booth-in-choice-name"
                                ).innerText = booth.name;
                                document.getElementById(
                                    "booth-in-choice-description"
                                ).innerText = boothCategory.description;

                                document.getElementById(
                                    "booth-in-choice-color"
                                ).style.backgroundColor = chooseColor(booth.name);
                                document.getElementById(
                                    "booth-selected-empty"
                                ).style.display = "none";
                                document.getElementById(
                                    "booth-selected"
                                ).style.display = "";


                                const subproducts = result.data.booth.subproducts
                                renderSubproductsInChoice(subproducts)

                                const buttonViewDesignBooth =
                                    document.getElementById(
                                        "button-view-booth-design"
                                    );

                                const boothImages =
                                    boothCategory.category_designs;
                                const boothImagesUrl = [];
                                boothImages.forEach((boothImage) => {
                                    const assetUrl = `/images/booths/${boothImage.image}`;
                                    boothImagesUrl.push(assetUrl);
                                });
                                buttonViewDesignBooth.setAttribute(
                                    "data-booth-designs",
                                    JSON.stringify(boothImagesUrl)
                                );

                                buttonViewDesignBooth.setAttribute(
                                    "data-booth-name",
                                    name
                                );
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
                                    "selectedBooths",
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

    $("#booth-add-to-cart-button").click(() => {
        const selectedBooths = JSON.parse(
            localStorage.getItem("selectedBooths")
        );
        document.getElementById("booth-add-to-cart-button").style.display =
            "none";
        document.getElementById("booth-add-to-cart-loading").style.display =
            "block";
        const selectedBoothType = document.querySelector(
            'input[name="boothType"]:checked'
        ).value;

        $.ajax({
            url: route("booth.add-to-cart", {
                id: selectedBooths,
                subproductId: selectedBoothType,
            }),
            type: "GET",
            success: function (result) {
                if (result.success) {
                    const booth = result.data.booth;
                    const subproduct = result.data.subproduct
                    const totalPrice = result.data.totalPrice
                    document.getElementById(
                        "booth-selected-empty"
                    ).style.display = "block";
                    document.getElementById("booth-selected").style.display =
                        "none";
                    addCartItem(booth, subproduct);

                    // Change booth stroke to blue
                    document.getElementById(selectedBooths).style.stroke =
                        chooseColor(selectedBooths);

                    localStorage.removeItem("selectedBooths");
                    createDismissableAlert(
                        "success",
                        "Booth added to cart",
                        "#booth-selected-alerts-container",
                        3
                    );

                    document.getElementById("checkout-price").innerText =
                        formatRupiah(totalPrice);
                    document.getElementById(
                        "booth-add-to-cart-button"
                    ).style.display = "block";
                    document.getElementById(
                        "booth-add-to-cart-loading"
                    ).style.display = "none";
                }
            },
            error: function (error) {
                createDismissableAlert(
                    "danger",
                    "Failed to add booth to cart",
                    "#booth-selected-alerts-container",
                    3
                );
                document.getElementById(
                    "booth-add-to-cart-button"
                ).style.display = "block";
                document.getElementById(
                    "booth-add-to-cart-loading"
                ).style.display = "none";
            },
        });
    });

    function initBoothInCart() {
        $.ajax({
            url: route("booth.get-cart"),
            type: "GET",
            success: function (result) {
                if (result.success) {
                    const booths = result.data.cart.booths;
                    const totalPrice = result.data.totalPrice

                    booths.forEach((booth) => {
                        
                        document.getElementById(booth.name).style.fill =
                            chooseColor(booth.name);
                        const boothElement = document.getElementById(
                            booth.name
                        );

                        boothElement.style.stroke = chooseColor(booth.name);
                        boothElement.style.strokeWidth = "20";
                        boothElement.style.pointerEvents = "none";
                    });

                    document.getElementById("checkout-price").innerText =
                        formatRupiah(totalPrice);
                }
            },
            error: function (error) {
                createDismissableAlert(
                    "danger",
                    `Failed to load items in cart`,
                    "#cart-alerts-container"
                );
            },
        });
    }

    const svg = document.getElementById("zoomableSVG");
    const container = document.getElementById("svgContainer");
    const zoomLevelText = document.getElementById("zoom-level");
    let scale = 1.3,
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
            (clampedScale - 1) * ((maxOffset - minOffset) / (maxScale - 2));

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
            scale += 0.2;
            updateTransform();
        }
    });
    $("#zoom-out").click(() => {
        if (scale > 0.7) scale -= 0.2;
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
        updateTransform();

        const selectedBooths = JSON.parse(
            localStorage.getItem("selectedBooths")
        );


        if (!selectedBooths) {
            document.getElementById("booth-selected").style.display = "none";
            return;
        }

        $.get(
            route("booth.get-booth-details", { id: selectedBooths }),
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

               boothElement.style.stroke = "black",
                boothElement.style.strokeWidth = "20"

     
                const subproducts = boothData.subproducts ?? [];
                renderSubproductsInChoice(subproducts)
            }
        ).fail(console.error);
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
                    boothElement.style.pointerEvents = "none";

                    boothElement.style.opacity = "0.2";
                    boothElement.style.cursor = "not-allowed";
                });
            },
            error: function (error) {},
        });

        initBoothInCart();
    }
}

function showModalDeleteBoothInCart(boothId) {
    let alertBox = document.getElementById(`alert-${boothId}`);
    if (alertBox) {
        alertBox.classList.remove("d-none"); 
    }
}

function hideAlert(boothId) {
    let alertBox = document.getElementById(`alert-${boothId}`);
    if (alertBox) {
        alertBox.classList.add("d-none"); 
    }
}

function deleteBoothInCart(boothId) {
    $.ajax({
        url: route("booth.delete-booth-in-cart", { id: boothId }),
        type: "DELETE",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (result) {
            if (result.success) {
                $(`#cart-item-${boothId}`).remove();
            }

            const removedBooth = result.data.removedBooth;
            const booths = result.data.booths;
            const totalPrice = result.data.totalPrice

            document.getElementById("checkout-price").innerText =
                formatRupiah(totalPrice);
            document.getElementById(removedBooth.name).style.stroke = "black";
            document.getElementById(removedBooth.name).style.strokeWidth = "1";
            document.getElementById(removedBooth.name).style.pointerEvents =
                "auto";
            createDismissableAlert(
                "info",
                `Booth Successfully removed from cart`,
                "#cart-alerts-container",
                3
            );
        },
        error: function (error) {
            createDismissableAlert(
                "danger",
                `Failed to remove this item`,
                "#cart-alerts-container",
                3
            );
        },
    });
}

function initModalBoothDesigns(button) {
    const modalBody = document.getElementById("modal-booth-images");
    const modalTitle = document.getElementById("modal-booth-name");

    const imagesData = button.getAttribute("data-booth-designs");
    const boothImages = JSON.parse(imagesData);

    const boothName = button.getAttribute("data-booth-name");


    modalBody.innerHTML = "";


    boothImages.forEach((imgUrl) => {
        const img = document.createElement("img");
        img.src = imgUrl;
        img.alt = "Booth Design";
        img.classList.add("img-fluid", "mb-3", "rounded");
        modalBody.appendChild(img);
    });

    modalTitle.innerText = boothName;
}

function renderSubproductsInChoice(subproducts) {
    const subproductContainer = document.getElementById("booth-subproducts");
    const buttonViewDesignBooth = document.getElementById(
        "button-view-booth-design"
    );
    subproductContainer.innerHTML = "";
    subproducts.forEach((subproduct, index) => {
        const id = `booth-subproduct-${subproduct.id}`;
        const isChecked = index === 0 ? "checked" : "";
        const subproductElement = `
                    <div class="me-2">
                        <input type="radio" class="btn-check" name="boothType" id="${id}" value="${subproduct.id}" autocomplete="off" ${isChecked}>
                        <label class="btn btn-outline-secondary px-4 py-2 rounded-4 shadow-sm fw-semibold" for="${id}">
                            ${subproduct.name}
                        </label>
                    </div>
                `;

        subproductContainer.insertAdjacentHTML("beforeend", subproductElement);

        setTimeout(() => {
            const imageUrls = (subproduct.subproduct_details ?? []).map(
                (detail) => `/images/booths/${detail.image}`
            );

            const radio = document.getElementById(id);
            if (radio) {
                radio.addEventListener("change", () => {
                    buttonViewDesignBooth.setAttribute(
                        "data-booth-designs",
                        JSON.stringify(imageUrls)
                    );
                    buttonViewDesignBooth.setAttribute(
                        "data-booth-name",
                        subproduct.name
                    );

                    document.getElementById("booth-in-choice-price").innerText =
                        formatRupiah(subproduct.price);
                });

   
                if (index === 0) {
                    radio.dispatchEvent(new Event("change"));
                }
            }
        }, 0);
    });
}

