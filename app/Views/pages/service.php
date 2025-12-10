<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<main class="main">

  <!-- Page Title -->
  <div class="page-title dark-background">
    <div class="container">
      <h1>Service Details</h1>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="/">Home</a></li>
          <li class="current">Service Details</li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->

  <!-- Service Details Section -->
  <section id="service-details" class="service-details section">

    <div class="container">

          <h4>Co-Office</h4>

        <div class="" data-aos="fade-up" data-aos-delay="200">
          <div class="co-office">
            <img src="assets/img/ruangan/ruangan-1.jpg" alt="" class="img-fluid services-img" width="550px" heigth="345px">
            <h3>Temporibus et in vero dicta aut eius lidero plastis trand lined voluptas dolorem ut voluptas</h3>
          </div>
          
          <h4>Makerspace</h4>
          
         <div class="classroom-b">
            <img src="assets/img/ruangan/ruangan-2.jpg" alt="" class="img-fluid services-img" width="550px" heigth="345px">
            
            <p> 
           Selain bekerja dan mengajarkan tugas di markerspace kamu juga bisa mencoba berbagai macam alat yang tersedia di area ini dengan pendampingan dari staf yang bertugas
            </p>
         </div>
         
         <h4>Classroom B</h4>
          
         <div class="classroom-b">
            <img src="assets/img/services.jpg" alt="" class="img-fluid services-img" width="550px" heigth="345px">
            
            <p>
              Blanditiis voluptate odit ex error ea sed officiis deserunt. Cupiditate non consequatur et doloremque consequuntur. Accusantium labore reprehenderit error temporibus saepe perferendis fuga doloribus vero. Qui omnis quo sit. Dolorem architecto eum et quos deleniti officia qui.
            </p>
         </div>
         
         <h4>Classroom B</h4>
          
         <div class="classroom-b">
            <img src="assets/img/services.jpg" alt="" class="img-fluid services-img" width="550px" heigth="345px">
            
            <p>
              Blanditiis voluptate odit ex error ea sed officiis deserunt. Cupiditate non consequatur et doloremque consequuntur. Accusantium labore reprehenderit error temporibus saepe perferendis fuga doloribus vero. Qui omnis quo sit. Dolorem architecto eum et quos deleniti officia qui.
            </p>
         </div>

         <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/services.jpg" class="img-fluid" alt="">
            </div>
            <div class="carousel-item">
              <img src="assets/img/ruangan/ruangan-1.jpg" class="img-fluid" alt="">
            </div>
            <div class="carousel-item">
              <img src="assets/img/ruangan/ruangan-2.jpg" class="img-fluid" alt="">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>

          <ul>
            <li><i class="bi bi-check-circle"></i> <span>Aut eum totam accusantium voluptatem.</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Assumenda et porro nisi nihil nesciunt voluptatibus.</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Ullamco laboris nisi ut aliquip ex ea</span></li>
          </ul>
          <p>
            Est reprehenderit voluptatem necessitatibus asperiores neque sed ea illo. Deleniti quam sequi optio iste veniam repellat odit. Aut pariatur itaque nesciunt fuga.
          </p>
          <p>
            Sunt rem odit accusantium omnis perspiciatis officia. Laboriosam aut consequuntur recusandae mollitia doloremque est architecto cupiditate ullam. Quia est ut occaecati fuga. Distinctio ex repellendus eveniet velit sint quia sapiente cumque. Et ipsa perferendis ut nihil. Laboriosam vel voluptates tenetur nostrum. Eaque iusto cupiditate et totam et quia dolorum in. Sunt molestiae ipsum at consequatur vero. Architecto ut pariatur autem ad non cumque nesciunt qui maxime. Sunt eum quia impedit dolore alias explicabo ea.
          </p>
        </div>

      </div>

    </div>

  </section><!-- /Service Details Section -->

</main>

<?= $this->endSection(); ?>