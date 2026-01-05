<script src="/toko_komputer/assets/js/cart.js"></script>
<script src="/toko_komputer/assets/js/ui.js"></script>

    <?php
        // Pesan default
        $waText = "Halo Admin, saya ingin bertanya tentang produk di KOMPUTER SHOP";

        // Jika sedang di halaman produk
        if (isset($p) && isset($p['name'])) {
        $waText = "Halo Admin, saya ingin bertanya tentang produk " . $p['name'];
    }
    ?>

    <a href="https://wa.me/6287853853784?text=<?= urlencode($waText) ?>"
        class="wa-float"
        target="_blank"
        title="Chat Admin via WhatsApp">
        <img src="/toko_komputer/assets/images/wa.jpg" alt="WhatsApp">
    </a>

</body>
</html>