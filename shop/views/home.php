<style>
    .main-banner {
        width: 100%;
        height: 70vh; /* Độ cao banner (70% màn hình), muốn to nữa thì chỉnh 80vh */
        background: #f4f4f4;
    }
    .main-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Giúp ảnh không bị méo */
    }
    /* Chỉnh màu nút bấm và dấu chấm cho chất */
    :root { --swiper-theme-color: #000; } 
</style>

<div class="swiper main-banner">
    <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="public/images/banner1.jpg" alt="Banner 1"></div>
        <div class="swiper-slide"><img src="public/images/banner2.jpg" alt="Banner 2"></div>
        <div class="swiper-slide"><img src="public/images/banner3.jpg" alt="Banner 3"></div>
        <div class="swiper-slide"><img src="public/images/banner4.jpg" alt="Banner 4"></div>
        <div class="swiper-slide"><img src="public/images/banner5.jpg" alt="Banner 5"></div>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>

<script>
  new Swiper('.main-banner', {
    loop: true,
    autoplay: { delay: 3000, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
  });
</script>
<style>
    /* Lưới 4 sản phẩm 1 hàng */
    .product-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 20px;
        padding: 40px 5%;
        width: 100%;
        box-sizing: border-box;
    }

    /* Khung ảnh dọc tỉ lệ 2:3 */
    .product-image-wrapper {
        width: 100%;
        aspect-ratio: 2 / 3 !important;
        overflow: hidden;
        background: #f9f9f9;
        margin-bottom: 10px;
    }

    .product-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover !important; /* Lấp đầy khung */
        object-position: top center !important; /* Luôn ưu tiên thấy đầu người mẫu */
        transition: transform 0.5s ease;
    }

    .product-card:hover img {
        transform: scale(1.05);
    }

    .product-info h3 {
        font-size: 13px;
        text-transform: uppercase;
        font-weight: normal;
        margin: 10px 0 5px;
        color: #333;
    }

    .product-info p {
        font-weight: bold;
        color: #000;
    }
</style>

<div class="product-grid">
    <?php 
    $category = $_GET['category'] ?? null;
    $collection = $_GET['collection'] ?? null;

    if ($category) {
        $map = [
            'ao' => 'Áo',
            'quan' => 'Quần',
            'denim' => 'Denim',
            'dam-jumpsuits' => 'Đầm & Jumpsuits',
            'do-boi' => 'Đồ bơi',
            'phu-kien' => 'Phụ kiện'
        ];

        if (isset($map[$category])) {
            $stmt = $pdo->prepare("
                SELECT p.* FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE c.name = ?
            ");
            $stmt->execute([$map[$category]]);
        } else {
            $stmt = $pdo->query("SELECT * FROM products");
        }

    } elseif ($collection) {

        $stmt = $pdo->prepare("
    SELECT p.* FROM products p
    JOIN collections c ON p.collection_id = c.id
    WHERE c.name = ?
");
$stmt->execute([$collection]);

    } else {
        $stmt = $pdo->query("SELECT * FROM products");
    }

    while($row = $stmt->fetch()):
    ?>
    
    <div class="product-card">
    <a href="index.php?view=product_detail&id=<?= $row['id'] ?>">
        <div class="product-image-wrapper">
            <img src="public/images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
        </div>
    </a>

    <div class="product-info">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p><?= number_format($row['price']) ?>đ</p>
    </div>
</div>

    <?php endwhile; ?>
</div>