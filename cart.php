<?php include 'inc/header.php'; ?>

<!-- details page banner -->
<div class="details-banner">
    <div class="container-fluid py-5 mb-5 ">
        <div class="row">
            <div class="banner-content">
                <h1 class="mb-4 fw-bold fs-1">Green Basket</h1>
                <p class="">HOME / CART</p>
            </div>
        </div>
    </div>
</div>

<!-- details page banner end -->

<!--table section -->

<section class="section-padding">
    <div class="container">
        <div class="row">
            <h3 class="mb-2">Shopping Cart</h3>
            <div class="col-12">
                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>
                            <th>Product Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <th><img src="./images/BS5.png" alt="" class="product-img"></th>
                            <th>Tree</th>
                            <th>68.00</th>
                            <th>400.00</th>
                            <th><button class="btn btn-danger">Remove</button></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>


<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 cart-card">
                <h3>Leafy Deals</h3>
                <p>Enter Your Coupen Code here</p>
                <input type="text" class="mb-3"><br>
                <button class="btn btn-dark">Apply Code</button>
            </div>

            <div class="col-lg-6">
                <p class="mb-2">Sub Total <input type="text" class="float-end" style="width: 150px;"></p>
                <p class="mb-5">Grand Total <input type="text" class="float-end" style="width: 150px;"></p>
                <button class="btn btn-dark">Proceed To Checkout</button>
            </div>

        </div>
    </div>
</section>
<!-- table section end -->

<?php include 'inc/footer.php'; ?>