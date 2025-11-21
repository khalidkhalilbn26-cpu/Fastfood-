<?php
// -------------------- PHP Backend --------------------
// Database connection
$conn = mysqli_connect("localhost","root","","fastfood");
if(!$conn){ die("Database Connection Failed!"); }

// Fetch Products
$products = [];
$result = mysqli_query($conn,"SELECT * FROM products");
while($row = mysqli_fetch_assoc($result)){
    $products[] = $row;
}

// Handle Contact Form Submission
$contactMsg = "";
if(isset($_POST['contact_submit'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);
    mysqli_query($conn,"INSERT INTO contact(name,email,message) VALUES('$name','$email','$message')");
    $contactMsg = "Message Sent Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e){
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
</script>

<meta charset="UTF-8">
<title>Fast-Food Premium</title>
<style>
    .shopbtn, .btns button, .search-box button {
  position: relative;
  overflow: hidden;
}

.shopbtn::after, .btns button::after, .search-box button::after {
  content: '';
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0; left: -100%;
  background: rgba(255,255,255,0.2);
  transform: skewX(-20deg);
  transition: 0.5s;
}

.shopbtn:hover::after, .btns button:hover::after, .search-box button:hover::after {
  left: 100%;
}

.shopbtn:hover, .btns button:hover, .search-box button:hover {
  box-shadow: 0 0 10px gold, 0 0 20px gold, 0 0 30px gold;
}
.catdesign, .feat, .offer {
  backdrop-filter: blur(10px);
  background: rgba(255,255,255,0.05);
  border-radius: 15px;
  transition: transform 0.4s, box-shadow 0.4s;
}

.catdesign:hover, .feat:hover, .offer:hover {
  transform: translateY(-10px) scale(1.05);
  box-shadow: 0 0 20px gold, 0 0 40px gold;
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px);}
  to { opacity: 1; transform: translateY(0);}
}

.catdesign, .offer, .feat {
  animation: fadeInUp 1s ease forwards;
}

/* --------- RESET --------- */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#111;color:#fff;}

/* --------- HEADER --------- */
.header{display:flex;align-items:center;justify-content:space-between;padding:20px 40px;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);border-radius:15px;margin:20px;}
.logo span{background:gold;color:#111;padding:8px 12px;border-radius:10px;font-weight:bold;font-size:28px;transition:.3s;cursor:pointer;}
.logo span:hover{transform:scale(1.1);text-shadow:0 0 8px gold;}
.search-box{display:flex;gap:10px;}
.search-box input{padding:10px;border-radius:8px;border:none;width:200px;}
.search-box button{padding:10px 20px;background:gold;color:#111;border:none;border-radius:8px;cursor:pointer;transition:.3s;}
.search-box button:hover{background:#fff;text-shadow:0 0 5px gold;transform:scale(1.05);}
.btns button{padding:10px 20px;margin-left:10px;background:gold;color:#111;border:none;border-radius:8px;cursor:pointer;transition:.3s;}
.btns button:hover{background:#fff;text-shadow:0 0 5px gold;transform:scale(1.05);}
hr{border:2px solid gold;margin:20px 40px;}

/* --------- CATEGORIES & NAV --------- */
.container2{display:flex;gap:30px;padding:20px 40px;}
.cat{width:220px;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);border-radius:15px;padding:10px;}
.cat p{text-align:center;font-size:18px;padding:10px;background:gold;color:#111;border-radius:10px;margin-bottom:10px;}
.cat ul li{padding:10px;border-bottom:1px solid gold;cursor:pointer;transition:.3s;}
.cat ul li:hover{background:gold;color:#111;border-radius:8px;}
.nav ul{display:flex;gap:15px;list-style:none;margin-bottom:15px;}
.nav ul li a{text-decoration:none;color:gold;font-weight:bold;transition:.3s;}
.nav ul li a:hover{color:#fff;text-shadow:0 0 8px gold;transform:scale(1.1);}

/* --------- BANNER --------- */
.banner img{width:100%;border-radius:15px;margin-top:10px;animation:fadeIn 1.5s;}
@keyframes fadeIn{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}

/* --------- FEATURES --------- */
.features{display:flex;gap:20px;padding:20px 40px;justify-content:space-around;}
.feat{background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);padding:20px;border-radius:15px;text-align:center;flex:1;transition:.3s;}
.feat:hover{transform:translateY(-10px);box-shadow:0 0 15px gold;}

/* --------- PRODUCTS --------- */
.products{display:flex;gap:30px;padding:20px 40px;flex-wrap:wrap;}
.catdesign{background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);padding:15px;border-radius:15px;flex:1 1 30%;text-align:center;transition:.3s;cursor:pointer;}
.catdesign img{width:100%;border-radius:15px;}
.catdesign:hover{transform:scale(1.05);box-shadow:0 0 15px gold;}

/* --------- OFFERS --------- */
.offers{display:flex;gap:30px;padding:20px 40px;flex-wrap:wrap;}
.offer{flex:1 1 45%;padding:30px;border-radius:20px;color:#fff;background-size:cover;background-position:center;position:relative;transition:.3s;cursor:pointer;overflow:hidden;}
.offer::after{content:"";position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.3);border-radius:20px;}
.offer:hover{transform:scale(1.03);box-shadow:0 0 15px gold;}
.offertag{position:relative;background:rgba(255,215,0,0.7);padding:10px 15px;font-size:24px;font-weight:bold;border-radius:8px;}
.offer h1{position:relative;margin-top:100px;font-size:36px;text-shadow:0 0 10px #000;}
.shopbtn{position:relative;display:inline-block;margin-top:15px;padding:10px 20px;background:gold;color:#111;text-decoration:none;border-radius:8px;transition:.3s;}
.shopbtn:hover{background:#fff;text-shadow:0 0 5px gold;}

/* --------- CONTACT FORM --------- */
.contact{padding:40px;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);border-radius:20px;margin:20px 40px;}
.contact h2{text-align:center;margin-bottom:20px;}
.contact form{display:flex;flex-direction:column;gap:15px;max-width:500px;margin:auto;}
.contact input, .contact textarea{padding:10px;border-radius:10px;border:none;}
.contact button{padding:10px;background:gold;color:#111;border:none;border-radius:10px;cursor:pointer;transition:.3s;}
.contact button:hover{background:#fff;text-shadow:0 0 5px gold;}

/* --------- FOOTER --------- */
footer{text-align:center;padding:20px;color:gold;font-weight:bold;}
</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="logo"><span>F</span><span>Food</span></div>
    <div class="search-box">
        <input type="text" placeholder="Search here...">
        <button>Search</button>
    </div>
    <div class="btns">
        <button>00</button>
        <button>Order Now!</button>
    </div>
</div>
<hr>

<!-- CATEGORIES + NAV + BANNER -->
<div class="container2">
    <div class="cat">
        <p>Categories</p>
        <ul>
            <li>Pizza 🍕</li>
            <li>Waffle 🧇</li>
            <li>Steaming Bowl 🍜</li>
            <li>Pancakes 🥞</li>
            <li>Burrito 🌯</li>
            <li>Crispy Chicken 🍗</li>
            <li>Cheese 🧀</li>
            <li>Meat 🥩</li>
        </ul>
    </div>
    <div style="flex:1;">
        <div class="nav">
            <ul>
                <li><a href="#shop">Shop</a></li>
                <li><a href="#offers">Offers</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
        <div class="banner">
            <img src="banner.webp">
        </div>
    </div>
</div>

<!-- FEATURES -->
<div class="features">
    <div class="feat">Best Quality</div>
    <div class="feat">Free Delivery</div>
    <div class="feat">Best Taste</div>
    <div class="feat">Full Support</div>
</div>

<!-- PRODUCTS -->
<div class="products" id="shop">
<?php foreach($products as $p): ?>
    <div class="catdesign">
        <img src="<?= $p['image'] ?>">
        <h3><?= $p['title'] ?></h3>
        <p>Rs <?= $p['price'] ?></p>
    </div>
<?php endforeach; ?>
</div>

<!-- OFFERS -->
<div class="offers" id="offers">
    <div class="offer" style="background-image:url('offer1.jfif')">
        <p class="offertag">20% OFF</p>
        <h1>Pizza Collection</h1>
        <a class="shopbtn" href="#">Shop Now</a>
    </div>
    <div class="offer" style="background-image:url('offer2.webp')">
        <p class="offertag">20% OFF</p>
        <h1>Burger Collection</h1>
        <a class="shopbtn" href="#">Shop Now</a>
    </div>
</div>

<!-- CONTACT FORM -->
<div class="contact" id="contact">
    <h2>Contact Us</h2>
    <?php if($contactMsg!=""){ echo "<p style='color:gold;text-align:center;'>$contactMsg</p>"; } ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="message" rows="5" placeholder="Message" required></textarea>
        <button type="submit" name="contact_submit">Send Message</button>
    </form>
</div>

<!-- FOOTER -->
<footer>© 2025 F-Food Premium Restaurant</footer>

</body>
</html>
