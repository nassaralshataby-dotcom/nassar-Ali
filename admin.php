<?php 
include 'db.php';
$msg = "";

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $price = $_POST['price'];
    $image_name = $_POST['old_image'];

    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = "qat_" . time() . "_" . $id . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
    }

    $sql = "UPDATE products SET price='$price', image_url='$image_name' WHERE id='$id'";
    if($conn->query($sql)) { $msg = "تم تحديث بيانات الصنف بنجاح ✅"; }
}

$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة محلات الشاطبي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">لوحة تحكم أبو علي الشاطبي 🌿</h2>
    <?php if($msg) echo "<div class='alert alert-success text-center'>$msg</div>"; ?>
    <div class="table-responsive bg-white shadow-sm p-3 rounded">
        <table class="table align-middle">
            <thead><tr><th>الصورة الحالية</th><th>الصنف</th><th>السعر (ريال)</th><th>تحديث الصورة</th><th>إجراء</th></tr></thead>
            <tbody>
                <?php while($p = $products->fetch_assoc()): ?>
                <form method="POST" enctype="multipart/form-data">
                    <tr>
                        <td><img src="uploads/<?= $p['image_url'] ?>" width="70" class="rounded shadow-sm"></td>
                        <td class="fw-bold"><?= $p['name'] ?></td>
                        <td><input type="number" name="price" value="<?= $p['price'] ?>" class="form-control"></td>
                        <td><input type="file" name="image" class="form-control form-control-sm"></td>
                        <td>
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="old_image" value="<?= $p['image_url'] ?>">
                            <button type="submit" name="update" class="btn btn-success">حفظ التغيير</button>
                        </td>
                    </tr>
                </form>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>