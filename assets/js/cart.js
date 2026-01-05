document.addEventListener("DOMContentLoaded", function () {

    const selectAll = document.getElementById("selectAll");
    const items = document.querySelectorAll(".item-checkbox");

    if (!selectAll || items.length === 0) return;

    // 🔥 BARU: simpan checkbox ke session
    function saveSelection() {
        const selected = Array.from(items)
            .filter(item => item.checked)
            .map(item => item.value);

        fetch("process/update_selected.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: selected.map(id => "selected[]=" + id).join("&")
        });
    }

    // SELECT ALL
    selectAll.addEventListener("change", function () {
        items.forEach(item => item.checked = this.checked);
        saveSelection(); // 🔥
    });

    // PER ITEM
    items.forEach(item => {
        item.addEventListener("change", function () {
            const checkedCount = document.querySelectorAll(".item-checkbox:checked").length;
            selectAll.checked = (checkedCount === items.length);
            saveSelection(); // 🔥
        });
    });

});
