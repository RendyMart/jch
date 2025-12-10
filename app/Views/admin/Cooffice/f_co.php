<div class="mb-3 row">
    <label for="inputNamaBisnis" class="col-sm-5 col-form-label">Nama Bisnis</label>
    <!-- <div class="col-sm-10"> -->
    <input type="text" class="form-control" id="nama_co">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputBidang" class="col-sm-5 col-form-label">Bidang Usaha</label>
    <!-- <div class="col-sm-10"> -->
    <select class="form-control" type="text" id="bidang_co">
        <option value="permainan">Pengembang Permainan</option>
        <option value="arsitek">Arsitektur</option>
        <option value="interior">Desain Interior</option>
        <option value="musik">Musik</option>
        <option value="rupa">Seni Rupa</option>
        <option value="produk">Desain Produk</option>
        <option value="fashion">Fashion</option>
        <option value="kuliner">Kuliner</option>
        <option value="fav">Film, Animasi dan Video</option>
        <option value="foto">Fotografi</option>
        <option value="dkv">Desain Komunikasi Visual</option>
        <option value="tv">Televisi dan Radio</option>
        <option value="kriya">Kriya</option>
        <option value="iklan">Periklanan</option>
        <option value="pertunjukan">Seni Pertunjukan</option>
        <option value="terbit">Penerbitan</option>
        <option value="apk">Aplikasi</option>

    </select>

    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputRuangan" class="col-sm-5 col-form-label">Ruangan</label>
    <!-- <div class="col-sm-10"> -->
    <input type="text" class="form-control" id="ruangan_co">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputPJ" class="col-sm-5 col-form-label">Penanggung Jawab</label>
    <!-- <div class="col-sm-10"> -->
    <input type="text" class="form-control" id="pj">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputTanggalBerdiri" class="col-sm-5 col-form-label">Tanggal Berdiri</label>
    <!-- <div class="col-sm-10"> -->
    <input type="date" class="form-control" id="tgl_berdiri">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputNomor" class="col-sm-5 col-form-label">Nomor</label>
    <!-- <div class="col-sm-10"> -->
    <input type="text" class="form-control" id="nomor">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputEmail" class="col-sm-5 col-form-label">Email</label>
    <!-- <div class="col-sm-10"> -->
    <input type="text" class="form-control" id="email">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="inputDomisili" class="col-sm-5 col-form-label">Alamat Domisili</label>
    <!-- <div class="col-sm-10"> -->
    <input type="text" class="form-control" id="domisili">
    <!-- </div> -->
</div>
<div class="mb-3 row">
    <label for="formFile" class="col-sm-5 col-form-label">KTP</label>
    <input class="form-control" type="file" id="ktp">
</div>
<div class="mb-3 row">
    <label for="formFile" class="col-sm-5 col-form-label">Proposal</label>
    <input class="form-control" type="file" id="proposal">
</div>
<div class="mb-3 row">
    <label for="formFile" class="col-sm-5 col-form-label">Business Plan</label>
    <input class="form-control" type="file" id="bp">
</div>
<script>
    $('#simpan').on('click', function() {
        var $nama_co = $('#nama_co').val();
        var $bidang_co = $('#bidang_co').val();
        var $ruangan_co = $('#ruangan_co').val();
        var $pj = $('#pj').val();
        var $tgl_berdiri = $('#tgl_berdiri').val();
        var $nomor = $('#nomor').val();
        var $email = $('#email').val();
        var $domisili = $('#domisili').val();
        var $ktp = $('#ktp').val();
        var $proposal = $('#proposal').val();
        var $bp = $('#bp').val();

        $.ajax({
            url: "<?php echo site_url("/index/simpan") ?>",
            type: "POST",
            success: function(hasil) {
                alert(hasil);
            }
        });

    });
</script>