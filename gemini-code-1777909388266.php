<?php
// ==========================================
// 1. إعدادات وقاعدة البيانات (تعمل تلقائياً)
// ==========================================
$host = 'localhost';
$user = 'root'; // اسم مستخدم السيرفر المحلي
$pass = '';     // كلمة المرور
$db   = 'omar_center_db';

// الاتصال بالسيرفر
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// إنشاء قاعدة البيانات إذا لم تكن موجودة
$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8 COLLATE utf8_general_ci");
$conn->select_db($db);
$conn->set_charset("utf8");

// إنشاء جدول الإعدادات
$conn->query("CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

// إدراج اسم الموقع الافتراضي
$check_settings = $conn->query("SELECT * FROM settings");
if($check_settings->num_rows == 0) {
    $conn->query("INSERT INTO `settings` (`id`, `site_name`) VALUES (1, 'عمر سنتر - عالم الألعاب')");
}

// إنشاء جدول المنتجات
$conn->query("CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

// إدراج المنتجات الافتراضية
$check_products = $conn->query("SELECT * FROM products");
if($check_products->num_rows == 0) {
    $conn->query("INSERT INTO `products` (`name`, `price`, `image_url`) VALUES
    ('PlayStation 5 Console', '850000.00', 'https://via.placeholder.com/300x200/0d0d0d/00d4ff?text=PS5'),
    ('Xbox Series S', '450000.00', 'https://via.placeholder.com/300x200/0d0d0d/107c10?text=Xbox+Series+S'),
    ('Call of Duty: Black Ops 6', '100000.00', 'https://via.placeholder.com/300x200/1a1a1a/ff0055?text=BO6'),
    ('Assassin\'s Creed Mirage', '75000.00', 'https://via.placeholder.com/300x200/1a1a1a/ff0055?text=AC+Mirage'),
    ('Naruto x Boruto Ultimate Ninja Storm', '85000.00', 'https://via.placeholder.com/300x200/1a1a1a/ff0055?text=Naruto'),
    ('PlayStation 4 Slim', '350000.00', 'https://via.placeholder.com/300x200/0d0d0d/00d4ff?text=PS4')");
}

// جلب البيانات لعرضها في الموقع
$site_name_query = $conn->query("SELECT site_name FROM settings WHERE id = 1");
$site_name = $site_name_query->fetch_assoc()['site_name'];
$products_query = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #0d0d0d;
            --card-bg: #1a1a1a;
            --neon-blue: #00d4ff;
            --neon-purple: #b026ff;
            --text-color: #ffffff;
            --accent-color: #ff0055;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); line-height: 1.6; overflow-x: hidden; scroll-behavior: smooth; }

        /* Navigation */
        nav { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: rgba(0, 0, 0, 0.9); backdrop-filter: blur(10px); position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #333; }
        .logo { font-size: 2rem; font-weight: 900; color: var(--neon-blue); text-shadow: 0 0 10px var(--neon-blue); }
        .nav-links { display: flex; list-style: none; }
        .nav-links li { margin-left: 25px; }
        .nav-links li a { text-decoration: none; color: var(--text-color); font-weight: 700; font-size: 1.1rem; transition: 0.3s; }
        .nav-links li a:hover { color: var(--neon-purple); }
        .cart-icon { font-size: 1.5rem; cursor: pointer; position: relative; color: var(--neon-blue); transition: 0.3s; }
        .cart-icon:hover { color: var(--neon-purple); }
        .cart-icon span { position: absolute; top: -10px; right: -10px; background: var(--accent-color); color: #fff; font-size: 0.8rem; font-weight: bold; border-radius: 50%; padding: 2px 7px; }

        /* Hero */
        .hero { height: 70vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; background: linear-gradient(45deg, rgba(0,0,0,0.8), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1605901309584-818e25960b8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; padding: 0 5%; }
        .hero h1 { font-size: 4rem; font-weight: 900; margin-bottom: 1rem; text-shadow: 0 0 20px rgba(0, 212, 255, 0.5); }
        .btn { padding: 0.8rem 2.5rem; background: var(--neon-blue); color: #000; text-decoration: none; font-weight: bold; font-size: 1.1rem; border-radius: 5px; box-shadow: 0 0 15px var(--neon-blue); transition: 0.3s; border: none; cursor: pointer; display: inline-block;}
        .btn:hover { transform: translateY(-3px); background: var(--neon-purple); box-shadow: 0 0 25px var(--neon-purple); color: #fff; }

        /* Sections */
        .section-title { text-align: center; margin: 4rem 0 2rem; font-size: 2.5rem; font-weight: 900; }
        .section-title::after { content: ''; display: block; width: 60px; height: 4px; background: var(--neon-purple); margin: 10px auto; border-radius: 2px; }

        /* Grids */
        .categories, .products { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px; padding: 0 5% 4rem; }
        .cat-card { background: var(--card-bg); padding: 2.5rem 1rem; border-radius: 15px; text-align: center; border: 1px solid #333; transition: 0.3s; }
        .cat-card:hover { border-color: var(--neon-blue); transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0, 212, 255, 0.1); }
        
        /* Products */
        .product-card { background: var(--card-bg); border-radius: 15px; overflow: hidden; border: 1px solid #222; transition: 0.3s; }
        .product-card:hover { border-color: var(--neon-purple); box-shadow: 0 10px 30px rgba(176, 38, 255, 0.2); }
        .product-img { height: 220px; background: #111; overflow: hidden; }
        .product-img img { transition: 0.5s; width: 100%; height: 100%; object-fit: cover; }
        .product-card:hover .product-img img { transform: scale(1.1); }
        .product-info { padding: 1.5rem; text-align: center; }
        .price { color: var(--neon-purple); font-weight: 900; font-size: 1.4rem; margin: 10px 0; display: block; }
        .buy-btn { width: 100%; padding: 0.8rem; background: transparent; border: 2px solid var(--neon-blue); color: var(--neon-blue); font-weight: bold; font-size: 1rem; cursor: pointer; border-radius: 8px; transition: 0.3s; }
        .buy-btn:hover { background: var(--neon-blue); color: #000; }

        /* Cart Sidebar */
        .cart-sidebar { position: fixed; top: 0; left: -400px; width: 350px; height: 100vh; background: var(--card-bg); border-right: 1px solid #333; z-index: 2000; transition: left 0.4s ease; display: flex; flex-direction: column; box-shadow: 10px 0 30px rgba(0,0,0,0.8); }
        .cart-sidebar.active { left: 0; }
        .cart-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid #333; background: #111; }
        .close-cart { background: none; border: none; color: var(--accent-color); font-size: 1.5rem; cursor: pointer; }
        .cart-items { flex: 1; overflow-y: auto; padding: 20px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #333; }
        .cart-footer { padding: 20px; border-top: 1px solid #333; background: #111; }
        .checkout-btn { display: block; width: 100%; text-align: center; margin-top: 15px; background: #25D366; box-shadow: none; color: white; border: none;}
        .checkout-btn:hover { background: #128C7E; color: white; }

        /* Floating WA */
        .float-wa { position: fixed; bottom: 30px; right: 30px; background: #25D366; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 35px; box-shadow: 0 0 15px rgba(37, 211, 102, 0.5); z-index: 1000; transition: 0.3s; text-decoration: none; }
        .float-wa:hover { transform: scale(1.1); }

        /* Footer */
        footer { background: #050505; padding: 3rem 5% 1.5rem; border-top: 1px solid #222; text-align: center; }
        .social-links a { color: #888; margin: 0 15px; text-decoration: none; font-size: 1.2rem; transition: 0.3s; }
        .social-links a:hover { color: var(--neon-blue); }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hero h1 { font-size: 2.5rem; }
            .cart-sidebar { width: 100%; left: -100%; }
        }
    </style>
</head>
<body>

    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>🛒 سلة المشتريات</h3>
            <button class="close-cart" onclick="toggleCart()"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items" id="cartItems">
            </div>
        <div class="cart-footer">
            <h4>المجموع: <span id="cartTotal">0</span> د.ع</h4>
            <a href="https://wa.me/9647801492079" id="checkoutBtn" class="btn checkout-btn" target="_blank">إتمام الطلب عبر واتساب</a>
        </div>
    </div>

    <nav>
        <div class="logo"><?php echo htmlspecialchars($site_name); ?></div>
        <ul class="nav-links">
            <li><a href="#">الرئيسية</a></li>
            <li><a href="#categories">الأقسام</a></li>
            <li><a href="#products">المنتجات</a></li>
            <li><a href="admin.php" style="color: var(--neon-purple);">لوحة الإدارة</a></li>
        </ul>
        <div class="cart-icon" onclick="toggleCart()">
            <i class="fas fa-shopping-cart"></i>
            <span id="cartCount">0</span>
        </div>
    </nav>

    <section class="hero">
        <h1>مستقبلك في اللعب يبدأ هنا</h1>
        <p>أحدث أجهزة الكونسول، الألعاب الحصرية، والإكسسوارات الاحترافية في مكان واحد.</p>
        <a href="#products" class="btn">تسوق الآن</a>
    </section>

    <h2 id="categories" class="section-title">الأقسام الرئيسية</h2>
    <div class="categories">
        <div class="cat-card">
            <i class="fab fa-playstation fa-3x" style="color: var(--neon-blue);"></i>
            <h3>PlayStation</h3>
            <p>أجهزة PS5, PS4 وأحدث الألعاب</p>
        </div>
        <div class="cat-card">
            <i class="fab fa-xbox fa-3x" style="color: #107c10;"></i>
            <h3>Xbox</h3>
            <p>سلسلة X|S و Xbox One و 360</p>
        </div>
        <div class="cat-card">
            <i class="fas fa-gamepad fa-3x" style="color: var(--accent-color);"></i>
            <h3>أقراص الألعاب</h3>
            <p>مغامرات، أكشن، وإصدارات حصرية</p>
        </div>
        <div class="cat-card">
            <i class="fas fa-headset fa-3x" style="color: var(--neon-purple);"></i>
            <h3>الإكسسوارات</h3>
            <p>سماعات، يدات تحكم، وكراسي قيمنج</p>
        </div>
    </div>

    <h2 id="products" class="section-title">أحدث المنتجات</h2>
    <div class="products">
        <?php while($product = $products_query->fetch_assoc()): ?>
        <div class="product-card">
            <div class="product-img">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="product-info">
                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                <span class="price"><?php echo number_format($product['price']); ?> د.ع</span>
                <button class="buy-btn" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)">أضف للسلة <i class="fas fa-cart-plus"></i></button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <a href="https://wa.me/9647801492079" class="float-wa" target="_blank" title="تواصل معنا">
        <i class="fab fa-whatsapp"></i>
    </a>

    <footer>
        <div class="social-links">
            <a href="https://instagram.com/omar._center" target="_blank"><i class="fab fa-instagram"></i> Instagram</a>
            <a href="https://wa.me/9647801492079" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
        <p class="copyright">© 2026 <?php echo htmlspecialchars($site_name); ?>. جميع الحقوق محفوظة.</p>
    </footer>

    <script>
        let cart = [];

        function addToCart(id, name, price) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id: id, name: name, price: price, quantity: 1 });
            }
            updateCartUI();
            openCart();
        }

        function updateCartUI() {
            const cartItemsContainer = document.getElementById('cartItems');
            const cartCount = document.getElementById('cartCount');
            const cartTotal = document.getElementById('cartTotal');
            
            cartItemsContainer.innerHTML = '';
            let total = 0;
            let totalItems = 0;
            let whatsappMessage = "مرحباً عمر سنتر، أود طلب المنتجات التالية:%0A";

            cart.forEach((item, index) => {
                let itemTotal = item.price * item.quantity;
                total += itemTotal;
                totalItems += item.quantity;
                
                whatsappMessage += `- ${item.name} (العدد: ${item.quantity})%0A`;

                cartItemsContainer.innerHTML += `
                    <div class="cart-item">
                        <div>
                            <h5 style="color:var(--neon-blue); font-size:1rem;">${item.name}</h5>
                            <p style="font-size:0.9rem; color:#ccc;">${item.price.toLocaleString()} د.ع x ${item.quantity}</p>
                        </div>
                        <button onclick="removeFromCart(${index})" style="background:none; border:none; color:var(--accent-color); cursor:pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
            });

            whatsappMessage += `%0Aالإجمالي: ${total.toLocaleString()} د.ع`;
            
            cartCount.innerText = totalItems;
            cartTotal.innerText = total.toLocaleString();
            
            document.getElementById('checkoutBtn').href = `https://wa.me/9647801492079?text=${whatsappMessage}`;
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartUI();
        }

        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('active');
        }

        function openCart() {
            document.getElementById('cartSidebar').classList.add('active');
        }
    </script>
</body>
</html>