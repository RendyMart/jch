<?= $this->include('admin/header'); ?>

<?= $this->include('admin/sidebar'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Co-office Jakarta Creative Hub</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Co-office</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                        Tambah Data
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Data Co-office</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <?= $this->include('/admin/Cooffice/f_co'); ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="button" class="btn btn-primary" id="simpan">Simpan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 150px;">
                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th width="300px">Nama Bisnis</th>
                                <th width="300px">Bidang Usaha</th>
                                <th width="300px">Ruangan Kantor</th>
                                <th width="600px">Penanggung Jawab</th>
                                <th width="300px">Tanggal Berdiri</th>
                                <th width="300px">Nomor Handphone</th>
                                <th width="300px">Email</th>
                                <th width="300px">Alamat Domisili</th>
                                <th width="300px">KTP</th>
                                <th width="300px">Proposal</th>
                                <th width="300px">Business Plan</th>
                                <th width="300px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>183</td>
                                <td>John Doe</td>
                                <td>11-7-2014</td>
                                <td><span class="tag tag-success">Approved</span></td>
                                <td width="100px">Bacon ipsum dolor sit ameasdasdasdas dasdasda ASasASasA sdasdasdasdast.</td>
                            </tr>
                        </tbody>

                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
    <!-- /.row -->
</div><!-- /.container-fluid -->
</section>
<!-- /.content -->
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
<?= $this->include('admin/footer'); ?>