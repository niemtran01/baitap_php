<?php
session_start();

// Khoi tao mang san pham
if (!isset($_SESSION['products'])) {

    $_SESSION['products'] = [
        (object)[
            'id' => 1,
            'name' => 'Áo dài',
            'price' => 180000,
            'image' => 'https://format.vn/media/catalog/product/1/0/10000723.jpg'
        ],
        (object)[
            'id' => 2,
            'name' => 'Áo dài',
            'price' => 450000,
            'image' => 'https://bizweb.dktcdn.net/100/456/597/products/lad427b-jpeg.jpg?v=1779265891747'
        ],
        (object)[
            'id' => 3,
            'name' => 'Áo dài',
            'price' => 320000,
            'image' => 'https://lamia.com.vn/storage/so-mi/huy09508.jpg'
        ],
        (object)[
            'id' => 4,
            'name' => 'Áo dài',
            'price' => 550000,
            'image' => 'https://nhalua.vn/wp-content/uploads/2026/04/Ao-Dai-Hong-Yen-Mau-Hong-Cam-Dao-Lua-To-Tam-Nha-Xa-Cao-Cap-_-Nha-Lua-.jpg'
        ],
        (object)[
            'id' => 5,
            'name' => 'Áo dài',
            'price' => 420000,
            'image' => 'https://felywedding.com/wp-content/uploads/2025/05/ao-dai-cuoi-lua-tinh-te-1.jpg'
        ],
        (object)[
            'id' => 6,
            'name' => 'Áo dài',
            'price' => 650000,
            'image' => 'https://thekat.vn/wp-content/uploads/2023/08/DSC01881-scaled.jpg'
        ],
        (object)[
            'id' => 7,
            'name' => 'Áo dài',
            'price' => 380000,
            'image' => 'https://mdufashion.com/wp-content/uploads/2025/08/vay-thiet-ke-mdu5231.jpg'
        ],
        (object)[
            'id' => 8,
            'name' => 'Áo dài',
            'price' => 390000,
            'image' => 'https://file.hstatic.net/1000178779/file/ao-dai-cach-tan-la-gi-1_bf949e4eae4b4d8fa28a9503153e4e3b.jpg'
        ]
    ];
}

// Lay danh sach san pham
$products = $_SESSION['products'];

// Them san pham
if (isset($_POST['btnAdd'])) {

    $maxId = 0;

    foreach ($_SESSION['products'] as $product) {
        if ($product->id > $maxId) {
            $maxId = $product->id;
        }
    }

    $product = (object)[
        'id' => $maxId + 1,
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    ];

    array_push($_SESSION['products'], $product);

    header('Location: admin.php');
    exit;
}

// Sua san pham
if (isset($_POST['btnEdit'])) {

    $id = $_POST['id'];

    foreach ($_SESSION['products'] as $product) {

        if ($product->id == $id) {
            $product->name = $_POST['name'];
            $product->price = $_POST['price'];
            $product->image = $_POST['image'];
        }
    }

    header('Location: admin.php');
    exit;
}

// Xoa san pham
if (isset($_POST['btnDelete'])) {

    $id = $_POST['id'];

    foreach ($_SESSION['products'] as $key => $product) {

        if ($product->id == $id) {
unset($_SESSION['products'][$key]);
        }
    }

    $_SESSION['products'] = array_values($_SESSION['products']);

    header('Location: admin.php');
    exit;
}

$products = $_SESSION['products'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý sản phẩm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container py-5">

    <h2 class="mb-4">Quản lý sản phẩm</h2>

    <!-- FORM THEM SAN PHAM -->
    <div class="card mb-4">

        <div class="card-header bg-success text-white">
            Thêm sản phẩm
        </div>

        <div class="card-body">

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm</label>
                    <input type="text" name="name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Giá sản phẩm</label>
                    <input type="number" name="price"
                           class="form-control"
                           min="0"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hình ảnh</label>
                    <input type="text" name="image"
                           class="form-control"
                           placeholder="Nhập link hình ảnh"
                           required>
                </div>

                <button name="btnAdd" class="btn btn-success">
                    Thêm sản phẩm
                </button>

            </form>

        </div>
    </div>

    <!-- DANH SACH SAN PHAM -->
    <h4 class="mb-3">Danh sách sản phẩm</h4>

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Hình ảnh</th>
                    <th width="300">Thao tác</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($products as $product): ?>

                    <tr>

                        <td>
                            <?= $product->id ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product->name) ?>
                        </td>

                        <td>
                            <?= number_format($product->price, 0, ',', '.') ?>đ
                        </td>

                        <td>
                            <img src="<?= htmlspecialchars($product->image) ?>"
alt="<?= htmlspecialchars($product->name) ?>"
                                 width="100">
                        </td>

                        <td>

                            <!-- FORM SUA -->
                            <form method="post" class="mb-2">

                                <input type="hidden" name="id"
                                       value="<?= $product->id ?>">

                                <input type="text" name="name"
                                       class="form-control mb-2"
                                       value="<?= htmlspecialchars($product->name) ?>"
                                       required>

                                <input type="number" name="price"
                                       class="form-control mb-2"
                                       value="<?= $product->price ?>"
                                       min="0"
                                       required>

                                <input type="text" name="image"
                                       class="form-control mb-2"
                                       value="<?= htmlspecialchars($product->image) ?>"
                                       required>

                                <button name="btnEdit"
                                        class="btn btn-warning btn-sm">
                                    Sửa
                                </button>

                            </form>

                            <!-- FORM XOA -->
                            <form method="post">

                                <input type="hidden" name="id"
                                       value="<?= $product->id ?>">

                                <button name="btnDelete"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                    Xóa
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($products)): ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            Chưa có sản phẩm nào
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <a href="index.php" class="btn btn-primary mt-3">
        Xem trang sản phẩm
    </a>

</div>

</body>
</html>