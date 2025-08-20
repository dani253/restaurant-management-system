<?php
 session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fuzzy+Bubbles:wght@400;700&display=swap');
        </style>
        <style>
          @import url('https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap');
          </style>
    <title>Document</title>
  <style>
    * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
  font-family: "Nunito", sans-serif;
  font-optical-sizing: auto;
  font-weight: weight;
  font-style: normal;    height: 100vh;
    width: 70%;
    margin: 0px auto;
    padding: 50px 0px 0px;
    color: #4E5150;
    


    header {

        /* height: 5%;
        margin-bottom: 30px; */
        margin-top:-40px;
        
        > h3 {
            font-size: 25px;
            color: #4E5150;
            font-weight: 500;
        }

    }

    main {
        height: 85%;
        display: flex;
        column-gap: 100px;

        .checkout-form  {
            width: 50%;

            form {

                h6 {
                    font-size: 22px;
                    font-weight: 500;
                }

                .form-control  {
                    margin: 10px 0px;
                    position: relative;
                    border: 0;

                    label:not([for="checkout-checkbox"]) {
                        display: block;
                        font-size: 10px;
                        font-weight: 500;
                        margin-bottom: 2px;
                    }

                    input:not([type="checkbox"]) {
                        width: 100%;
                        padding: 20px 20px 20px 20px;
                        border-radius: 10px;
                        outline: none;
                        border: .2px solid #4e515085;
                        font-size: 14px;
                        font-weight: 700;

                        &::placeholder {
                            font-size: 13px;
                            font-weight: 500;
                        }
                    }

                    label[for="checkout-checkbox"] {
                        font-size: 9px;
                        font-weight: 500;
                        line-height: 10px;
                    }

                    > div {
                        position: relative;

                        span.fa {
                            position: absolute;
                            top: 50%;
                            left: 0%;
                            transform: translate(15px, -50%);
                        }
                    }
                }

                .form-group {
                    display: flex;
                    column-gap: 25px;
                }

                .checkbox-control {
                    display: flex;
                    align-items: center;
                    column-gap: 10px;
                }

                .form-control-btn {
                    display: flex;
                    align-items: center;
                    justify-content: flex-end;

                    button {
                      background-color: #0d6efd;
border-radius: 10px;
border-width: 0;
box-shadow: rgba(25, 25, 25, 0.04) 0 0 1px 0, rgba(0, 0, 0, 0.1) 0 3px 4px 0;
color: #ffffff;
cursor: pointer;
display: inline-block;
font-family: Arial, sans-serif;
font-size: 1em;
height: 50px;
padding: 0 25px;
transition: all 200ms;

:hover
background-color: #AFE6C3;
transform: scale(1.05);
                    }
                }
            }
        }

        .checkout-details {
            width: 40%;

            .checkout-details-inner {
                /* background: #110606;
                border-radius: 10px;
                padding: 20px; */


                .checkout-lists {
                    display: flex;
                    flex-direction: column;
                    row-gap: 15px;
                    margin-bottom: 40px;

                    .card {
                        width: 100%;
                        display: flex;
                        column-gap: 15px;
                        border: 0;
                        

                        .card-image {
                            width: 35%;

                            img {
                                width: 70%;
                                object-fit: fill;
                                border-radius: 10px;
                                position: absolute;
                                float: left;
                                width: 80px;
                            }
                        }

                        .card-details {
                            display: flex;
                            flex-direction: column;

                            .card-name {
                                font-size: 20px;
                                font-weight: 500;
                                margin-left: 90px;
                            }
                            .card-price {
                                font-size: 15px;
                                font-weight: 500;
                                color: #111010;
                                margin-top: 5px;

                                span {
                                    color: #4E5150;
                                    text-decoration: line-through;
                                    margin-left: 10px;
                                }
                            }
                            .card-wheel {
                                margin-top: 17px;
                                border: .2px solid #4e515085;
                                width: 90px;
                                padding: 8px 8px;
                                border-radius: 10px;
                                font-size: 12px;
                                display: flex;
                                justify-content: space-between;

                                button {
                                    background: #E0E0E0;
                                    color: #828282;
                                    width: 15px;
                                    height: 15px;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    border: 0;
                                    cursor: pointer;
                                    border-radius: 3px;
                                    font-weight: 500;
                                }
                            }
                        }
                    }
                }

                .checkout-shipping, .checkout-total {
                    display: flex;
                    font-size: 16px;
                    padding: 45px 0px;
                    border-top: 1px solid #BDBDBD;
                    justify-content: space-between;

                    p {
                        font-size: 20px;
                        font-weight: 500;
                    }
                }
            }
        }
    }

    footer {

        height: 5%;
        color: #BDBDBD;
        display: -ms-grid;
        display: grid;
        place-items: center;
        font-size: 12px;
        
        a {
            text-decoration: none;
            color: inherit;
        }

    }
      
}

@media screen and (max-width: 1024px) {
    body {
        width: 80%;

        main {
            column-gap: 70px;
        }
    }
}

@media screen and (max-width: 768px) {
    body {
        width: 92%;

        main {
            flex-direction: column-reverse;
            height: auto;
            margin-bottom: 50px;

            .checkout-form {
                width: 100%;
                margin-top: 35px;
            }

            .checkout-details {
                width: 100%;
            }
        }

        footer {
            height: 10%;
        }
    }
}
h6{
    font-size: 20px;
}
.form-select{
    width: 95%;
                        padding: 20px 20px 20px 20px;
                        border-radius: 10px;
                        outline: none;
                        border: .2px solid #4e515085;
                        font-size: 12px;
                        /* font-weight: 700; */
                        margin-left: 12px;

}
.name{
    display: flex;
    position: absolute;
}
.form-check{
  padding: 20px 20px 20px 20px;
                        border-radius: 10px;
                        outline: none;
                        border: .2px solid #4e515085;
                        font-size: 12px;
                        /* font-weight: 700; */
                        margin-left: 12px;
}
.form-check-input{
  font-size: 20px;
  margin-top: 0px;
  margin-left: 10px;
}
label{
  margin-left: 10px;
}
.form-check-input:checked {
  margin-left: 1px;
}
.container{
  /* display: flex; */
}
.breakdown{
  margin-left: -40px;
  margin-top: 100px;
}
.price{
 margin-top: 10px;
}
p{
    margin-top:10px
}
.p{
  margin-left: 300px;
  position: absolute;
}
h2{
  font-size: 25px;
  margin-top: 8px;
}
.tot{
  font-weight:bold;
}
.navbar{
    margin-top:-10px;
}
img{
    cursor: pointer;
}
.all{
    font-weight:bold;
}
  </style>
</head>
<body>
    <header>
    <nav class="navbar ">
  <div class="container-fluid">
    <a href='home.php' class="navbar-brand"><img src="img/logo (1).png" width='150px' alt=""></a>
    <form class="d-flex" role="search">
    <a href="viewcart.php"><img  src="img/shopping-bag.png" width='40px' alt=""></a>
    </form>
  </div>
</nav>
      </header>
    
      <main>
        
        <section class="checkout-form">
          <form action="orderprocessing.php" method="post">
            <h6>Contact </h6>
            <div class="form-control">
              <!-- <label for="checkout-email">E-mail</label> -->
              <div>
                <span class="fa fa-envelope"></span>
                <input type="email" id="checkout-email" name="checkout-email" placeholder="Email or mobile phone number">
              </div>
            </div>
          
            <br>
            <h6>Shipping address</h6>
            <select class="form-select" aria-label="Default select example">
                <option selected>Select Your Country</option>
                <option value="1">Pakistan</option>
               
              </select>
              <div class="form-group">
                <div class="form-control">
                  <!-- <label for="checkout-country">Country</label> -->
                  <div>
                    <span class="fa fa-globe"></span>
                    <input type="text" name="fname" placeholder="First name" >
                   
                  </div>
                </div>
                <div class="form-control">
                  <!-- <label for="checkout-postal">Postal code</label> -->
                  <div>
                    <span class="fa fa-archive"></span>
                    <input type="text" name="lname"  placeholder="Last name">
                  </div>
                </div>
              </div>
            <div class="form-control">
              <!-- <label for="checkout-address">Address</label> -->
              <div>
                <span class="fa fa-home"></span>
                <input type="text" name="address" id="checkout-address" placeholder="Your address">
              </div>
            </div>
            <div class="form-group">
                <div class="form-control">
                  <!-- <label for="checkout-country">Country</label> -->
                  <div>
                    <span class="fa fa-globe"></span>
                    <input type="text" name="city" placeholder="City" >
                   
                  </div>
                </div>
                <div class="form-control">
                  <!-- <label for="checkout-postal">Postal code</label> -->
                  <div>
                    <span class="fa fa-archive"></span>
                    <input type="text" name="checkout-postal"  placeholder="Postal Code/optional">
                  </div>
                </div>
              </div>
               <div class="form-control">
              <!-- <label for="checkout-address">Address</label> -->
              <div>
                <span class="fa fa-home"></span>
                <input type="text" name="apartment" id="checkout-address" placeholder="apartment,suite,etc">
              </div>
            </div>
            <div class="form-control">
              <!-- <label for="checkout-city">City</label> -->
              <div>
                <span class="fa fa-building"></span>
                <input type="number" name="phone"  placeholder="Phone">
              </div>
            </div>
           
            <div class="form-control checkbox-control">
              <input type="checkbox" name="checkout-checkbox" id="checkout-checkbox">
              <label for="checkout-checkbox">Save this information for next time</label>
            </div>
            <h6>Billing</h6>

            <div class="form-control">
              <!-- <label for="checkout-postal">Postal code</label> -->
              <div>
                <span class="fa fa-archive"></span>
                <input type="" readonly placeholder='Shipping Charges          200pkr'
                 name="checkout-postal" >
              </div>
            </div>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="radio" name="paymentMethod" id="flexRadioDefault1" checked>
            <label class="form-check-label" for="flexRadioDefault1">
                Cash on Delivery
            </label>
        </div>
        
        <div class="form-check mt-3">
            <input class="form-check-input" type="radio" name="paymentMethod2" id="flexRadioDefault2" checked>
            <label class="form-check-label" for="flexRadioDefault2">
              Same as shipping address  
            </label>
        </div>
        
            
          <div class="form-control-btn mt-3">
            <button type="submit" name="confirm">Place an order</button>
          </div>
          </form>
        </section>
    
        <section class="checkout-details">
          <div class="container">
          <?php
         
                $total=0;
                $all_total=0;
                $ship=200;
                include "connection.php";
                
                $userID=$_SESSION["userID"];
                $result = mysqli_query($con,"SELECT * FROM `cart`  WHERE `user_id`=$userID");
                
                while($row=(mysqli_fetch_array($result))){
                    $subtotal = $row['price'] * $row['quantity']; // Calculate subtotal for the item
                    $total += $subtotal;
                    $all_total= $total+$ship;
                    echo"
            <div class='image'>
                <img src='{$row['image']}' width='70px' alt='Product Name'>
            </div>
            <div class='details'>
               <div class='d-flex gap-5 ms-3'>
                <p class='price ms-4'>{$row['name']}</p> <p>$subtotal</p>
               </div>
                    ";
                }?>
                <div class='breakdown'>
                    <div class='d-flex gap-'>
                      <p>Subtotal </p>
                      <p class='p'><?php echo $total ?></p>
                    </div>
                   <div class='d-flex gap-'>
                    <p>Shipping Charges</p>
                    <p class='p'><?php echo $ship?></p>
                    </div>
                    
                    <div class='d-flex gap-'>
                    <p class='tot'>Total</p>
                    <p class='p all'><?php echo"$all_total"?></p>
                   
                    </div>
                </div>
            </div>
        </div>
        </section>
    
      </main>
    
      <footer>
        <!-- <p>Created by - <a href="https://vetri-suriya.web.app/"><span>Vetri Suriya</span></a></p> -->
      </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" integrity="sha512-7eHRwcbYkK4d9g/6tD/mhkf++eoTHwpNM9woBxtPUBWm67zeAfFC+HrdoE2GanKeocly/VxeLvIqwvCdk7qScg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" integrity="sha512-onMTRKJBKz8M1TnqqDuGBlowlH0ohFzMXYRNebz+yOcc5TQr/zAKsthzhuv0hiyUKEiQEQXEynnXCvNTOk50dg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>
