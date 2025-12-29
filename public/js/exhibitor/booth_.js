function initJS(){
    document.querySelectorAll("rect").forEach(rect => {
        // Event saat diklik
        rect.addEventListener("click", () => {
            console.log("Clicked:", rect.id);
    
            // document.getElementById('name-selected-booth').innerText = rect.id
            // document.getElementById('size-selected-booth').innerText = "Size : 2x2 m"
            // document.getElementById('price-selected-booth').innerText = "Rp. 5.000.000"
            
            rect.style.fill =  "#4AB4E6"
        });
    
        // Hover effect
        rect.addEventListener("mouseenter", () => {
            rect.style.fill = "#D9D9D9";  // Warna abu-abu saat hover
        });
        rect.addEventListener("mouseleave", () => {
            rect.style.fill = "white"; // Kembali ke warna awal
        });
    });
    
    let scale = 1;
            let offsetX = 0, offsetY = 0;
            let isDragging = false;
            let startX, startY;
            const svg = document.getElementById("zoomableSVG");
            const container = document.getElementById("svgContainer");
            const zoomLevelText = document.getElementById("zoom-level");
            
            document.getElementById("zoom-in").addEventListener("click", () => {
                scale += 0.1;
                updateTransform();
            });
            
            document.getElementById("zoom-out").addEventListener("click", () => {
                if (scale > 0.2) {
                    scale -= 0.1;
                    updateTransform();
                }
            });
    
            function updateTransform() {
                // Batasi pergerakan agar tidak terlalu jauh
                const maxOffset = 100 * scale;
                offsetX = Math.min(Math.max(offsetX, -maxOffset), maxOffset);
                offsetY = Math.min(Math.max(offsetY, -maxOffset), maxOffset);
    
                svg.style.transform = `translate(${offsetX}px, ${offsetY}px) scale(${scale})`;
                zoomLevelText.textContent = `${Math.round(scale * 100)}%`;
            }
    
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
}