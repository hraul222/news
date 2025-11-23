<?php
$db = "news.txt";
$uploadDir = "uploads/";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$news = file_exists($db) ? file($db, FILE_IGNORE_NEW_LINES) : [];

if (isset($_POST["add"])) {
    $title = trim($_POST["title"]);
    $text  = trim($_POST["text"]);
    $imagePath = "";

    if (!empty($_FILES["image"]["name"])) {
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
            $imagePath = $target;
        }
    }

    if ($title != "" && $text != "") {
        $row = $imagePath . "||" . $title . "||" . $text;
        file_put_contents($db, $row . "\n", FILE_APPEND);
    }

    header("Location: index.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    unset($news[$id]);
    file_put_contents($db, implode("\n", $news) . "\n");
    header("Location: index.php");
    exit;
}

if (isset($_GET["view"])) {
    $id = $_GET["view"];

    if (!isset($news[$id])) die("Xəbər tapılmadı");

    list($img, $title, $text) = explode("||", $news[$id]);
    ?>
    <!DOCTYPE html>
    <html>
    <body>

    <a href="index.php">Geri</a>

    <h1><?= $title ?></h1>

    <?php if ($img != ""): ?>
        <img src="<?= $img ?>" width="400">
    <?php endif; ?>

    <p><?= nl2br($text) ?></p>

    </body>
    </html>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html>
<body>

<h1>Xəbər əlavə et</h1>

<form method="post" enctype="multipart/form-data">
    Şəkil: <br>
    <input type="file" name="image"><br><br>

    Başlıq: <br>
    <input type="text" name="title"><br><br>

    Mətn: <br>
    <textarea name="text" rows="5"></textarea><br>

    <button type="submit" name="add">Əlavə et</button>
</form>

<h2>Xəbərlər</h2>

<?php foreach ($news as $id => $row):
    if (trim($row) == "") continue;
    list($img, $title, $text) = explode("||", $row);
    ?>

    <div>
        <?php if ($img != ""): ?>
            <img src="<?= $img ?>" width="200">
        <?php endif; ?>

        <h3><?= $title ?></h3>
        <p><?= substr($text, 0, 80) ?>...</p>

        <a href="?view=<?= $id ?>">Daha çox</a>
        <a href="?delete=<?= $id ?>">Sil</a>
    </div>

    <hr>

<?php endforeach; ?>

</body>
</html>
