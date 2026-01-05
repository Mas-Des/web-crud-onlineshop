document.addEventListener("DOMContentLoaded", function () {

    const payBtn = document.getElementById("pay-button");
    const modeEl = document.getElementById("checkoutMode");

    console.log("PAY BUTTON:", payBtn);
    console.log("MODE:", modeEl?.value);

    if (!payBtn) {
        console.error("❌ Tombol bayar tidak ditemukan");
        return;
    }

    payBtn.addEventListener("click", function () {

        console.log("🔥 Tombol Bayar diklik");

        fetch("process/checkout.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "mode=" + modeEl.value
        })
        .then(res => res.json())
        .then(data => {
            console.log("RESPON SERVER:", data);

            if (!data.status) {
                alert(data.message);
                return;
            }

            snap.pay(data.snapToken, {
                onSuccess: function () {
                    window.location.href = "success.php";
                },
                onPending: function () {
                    alert("Menunggu pembayaran");
                },
                onError: function () {
                    alert("Pembayaran gagal");
                }
            });
        });

    });

});
