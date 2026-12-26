<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeModal"></span>
        <h2>Projek Anda</h2>
        <?php if ($projectData) : ?>
            <p>
                Title Projek  : <?= $projectData['productName'] ?><br>
                Penjual Jasa  : <?= $projectData['namaToko'] ?><br>
                Harga Projek  : Rp. <?= number_format($projectData['price'], 0, ',', '.') ?><br>
                Status Projek : <?= $projectData['status'] ?>
            </p>
        <?php else : ?>
            <p>Data proyek tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</div>
