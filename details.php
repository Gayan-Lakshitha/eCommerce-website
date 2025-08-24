<?php include 'inc/header.php'; ?>

<!-- details page banner -->
<div class="container-fluid py-5 mb-5 details-banner">
  <div class="row">
       <div class="banner-content">
          <h1 class="mb-4 fw-bold fs-1">Our Green Details</h1>
         <p class="">HOME / Air-Purifying Plants</p>
       </div>
  </div>
</div>
<!-- details page banner end -->


<!-- details section -->
<section class="section-padding">
  <div class="container">
    <div class="row">
   
    <!-- left side -->
      <div class="col-lg-6">
        <img id="mainImage" src="images/BS1.png" alt="" class="mb-5 w-100">
        <div class="row">
          <div class="col-xs-6 col-sm-6 col-md-2 col-lg-2">
            <img src="images/BS2.png" alt="" class="img-fluid" onclick="changeMainImage(this)">
          </div>

          <div class="col-xs-6 col-sm-6 col-md-2 col-lg-2">
            <img src="images/BS3.png" alt="" class="img-fluid" onclick="changeMainImage(this)">
          </div>

          <div class="col-xs-6 col-sm-6 col-md-2 col-lg-2">
            <img src="images/BS1.png" alt="" class="img-fluid" onclick="changeMainImage(this)">
          </div>
        </div>
      </div>

      <!-- JavaScript -->
          <script>
            function changeMainImage(thumbnail) {
              document.getElementById("mainImage").src = thumbnail.src;
            }
          </script>
    <!-- left side end -->

    <!-- right side -->

    <div class="col-lg-6">
        <h2 class="mb-4">Spider Plant</h2>
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="row mb-2">
              <div class="colu col-6">
                <strong>PLANT TYPE :</strong>
              </div>
              <div class="colu col-6">
                indoor
              </div>
            </div>
            <div class="row mb-2">
              <div class="colu col-6">
                <strong>POT TYPE  :</strong>
              </div>
              <div class="colu col-6">
                Silver
              </div>
            </div>
            <div class="row mb-2">
              <div class="colu col-6">
                <strong>STOCK :</strong>
              </div>
              <div class="colu col-6">
                1
              </div>
            </div>
            <div class="row mb-2">
              <div class="colu col-6">
                <strong>PRODUCT CODE :</strong>
              </div>
              <div class="colu col-6">
                0001SJ
              </div>
            </div>
          </div>
        </div>
      </div>
 <hr style="border-top: 2px solid #000;">

      <p class="product-desc">
        The spider plant (<i>Chlorophytum comosum</i>) is a popular, easy-to-grow houseplant known for its long, arching green leaves with white or yellow stripes. 
        It gets its name from the small plantlets (“spiderettes”) that dangle from the mother plant like spiders on a web.
      </p>
      <hr style="border-top: 2px solid #000;">

     <!-- Quantity Selector for Plant Website -->

      <div class="row align-items-center mb-4">
        <div class="col-12 col-md-6 col-lg-4">
          <label for="qtyInput" class="form-label fw-bold">Quantity</label>
          <div class="input-group qty-group">
            <button class="btn btn-outline-success" type="button" onclick="decreaseQty()">&#8722;</button>
            <input type="text" id="qtyInput" class="form-control text-center fw-bold" value="1" readonly>
            <button class="btn btn-outline-success" type="button" onclick="increaseQty()">&#43;</button>
          </div>
        </div>
      </div>

      <script>
        function increaseQty() {
          let qtyInput = document.getElementById("qtyInput");
          let currentQty = parseInt(qtyInput.value);
          qtyInput.value = currentQty + 1;
        }

        function decreaseQty() {
          let qtyInput = document.getElementById("qtyInput");
          let currentQty = parseInt(qtyInput.value);
          if (currentQty > 1) {
            qtyInput.value = currentQty - 1;
          }
        }
      </script>

<!-- Quantity Selector for Plant Website End -->
      
      <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 m-3">
         <button class="pot-button btn btn-outline-success"><i class="bi bi-heart fs-5 me-3"></i>ADD TO WISHLIST</button>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 m-3">
          <button class="pot-button btn btn-outline-success"><i class="bi bi-cart fs-5 me-3"></i> ADD TO CART</button>
        </div>
      </div>
    <!-- right side end -->
    </div>
  </div>
</section>




<!-- details section end -->

<!-- description -->

<section class="section-padding">
    <div class="container">
      <div class="accordion" id="descriptionAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDescription" aria-expanded="true" aria-controls="collapseDescription">
              <h6 class="fw-bold">Description</h6>
            </button>
          </h2>
          <div id="collapseDescription" class="accordion-collapse collapse show" data-bs-parent="#descriptionAccordion">
            <div class="accordion-body">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Qui quo blanditiis at iusto. Velit voluptatibus placeat consequuntur facilis nihil ducimus, unde error alias veniam, autem at animi labore reiciendis nesciunt!
              Ipsam ducimus cum saepe numquam fugit, ullam aut eius nemo. Sed tempora, ea maxime quo mollitia suscipit porro, nostrum aliquam dicta illum, numquam est facilis possimus amet facere iure ab!</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              <h6 class="fw-bold">Care Tips</h6>
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#descriptionAccordion">
            <div class="accordion-body">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Qui quo blanditiis at iusto. Velit voluptatibus placeat consequuntur facilis nihil ducimus, unde error alias veniam, autem at animi labore reiciendis nesciunt!
              Ipsam ducimus cum saepe numquam fugit, ullam aut eius nemo. Sed tempora, ea maxime quo mollitia suscipit porro, nostrum aliquam dicta illum, numquam est facilis possimus amet facere iure ab!</p>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>

<!-- description end -->

<!--related products -->


<section class="section-padding bg-img">
  <div class="container-fluid rel-pro text-center">
    <h4 class="fw-bold mb-5">RELATED PRODUCTS</h4>

    <div class="row">
      <div class="col-xs-6 col-sm-6 col-md-4 col-lg-4">
        <div class="">
          <img src="images/BS1.png" alt="" class="img-fluid">
          <h5 class="product-title">Areca Palm</h5>
          <button class="pro-button fw-bold">ADD TO CART</button>
        </div>
      </div>

      <div class="col-xs-6 col-sm-6 col-md-4 col-lg-4">
        <div class="">
          <img src="images/BS1.png" alt="" class="img-fluid">
          <h5 class="product-title">Areca Palm</h5>
          <button class="pro-button fw-bold">ADD TO CART</button>
        </div>
      </div>

      <div class="col-xs-6 col-sm-6 col-md-4 col-lg-4">
        <div class="">
          <img src="images/BS1.png" alt="" class="img-fluid">
          <h5 class="product-title">Areca Palm</h5>
          <button class="pro-button fw-bold">ADD TO CART</button>
        </div>
      </div>
    </div>
    

  </div>
</section>


<!-- related products end -->

<?php include 'inc/footer.php'; ?>