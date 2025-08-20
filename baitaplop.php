<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form Nhập Thông Tin Sách</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #f0f8ff, #e6e9f0);
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        .container {
            display: flex;
            justify-content: center;
            gap: 40px;
        }
        .form-box {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            width: 350px;
            transition: transform 0.2s ease-in-out;
        }
        .form-box:hover {
            transform: translateY(-5px);
        }
        .form-box h2 {
            text-align: center;
            color: #34495e;
            margin-bottom: 20px;
        }
        .form-box label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        .form-box input[type="text"],
        .form-box input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }
        .form-box input[type="text"]:focus,
        .form-box input[type="number"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.5);
        }
        .form-box input[type="submit"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            color: #fff;
            background: linear-gradient(135deg, #007bff, #00c6ff);
            transition: 0.3s;
        }
        .form-box input[type="submit"]:hover {
            opacity: 0.9;
        }
        .result {
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            width: 80%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: #fff;
            padding: 10px;
            text-align: center;
        }
        td {
            padding: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Nhập Thông Tin Sách</h1>
    <div class="container">
        <!-- Form GET -->
        <div class="form-box">
            <h2>Form sử dụng GET</h2>
            <form method="get" action="">
                <label>Tên sách:</label>
                <input type="text" name="ten_sach">
                <label>Tác giả:</label>
                <input type="text" name="tac_gia">
                <label>Nhà xuất bản:</label>
                <input type="text" name="nxb">
                <label>Năm xuất bản:</label>
                <input type="number" name="nam">
                <input type="submit" name="submit_get" value=" GET">
            </form>
        </div>

        <!-- Form POST -->
        <div class="form-box">
            <h2>Form Sử dụng POST</h2>
            <form method="post" action="">
                <label>Tên sách:</label>
                <input type="text" name="ten_sach">
                <label>Tác giả:</label>
                <input type="text" name="tac_gia">
                <label>Nhà xuất bản:</label>
                <input type="text" name="nxb">
                <label>Năm xuất bản:</label>
                <input type="number" name="nam">
                <input type="submit" name="submit_post" value=" POST">
            </form>
        </div>
    </div>

    <!-- Hiển thị kết quả -->
    <div class="result">
        <?php
        if (isset($_GET['submit_get'])) {
            echo "<h2>Kết quả từ GET</h2>";
            echo "<table>
                    <tr><th>Tên sách</th><th>Tác giả</th><th>Nhà xuất bản</th><th>Năm xuất bản</th></tr>
                    <tr>
                        <td>".htmlspecialchars($_GET['ten_sach'])."</td>
                        <td>".htmlspecialchars($_GET['tac_gia'])."</td>
                        <td>".htmlspecialchars($_GET['nxb'])."</td>
                        <td>".htmlspecialchars($_GET['nam'])."</td>
                    </tr>
                  </table>";
        }

        if (isset($_POST['submit_post'])) {
            echo "<h2>Kết quả từ POST</h2>";
            echo "<table>
                    <tr><th>Tên sách</th><th>Tác giả</th><th>Nhà xuất bản</th><th>Năm xuất bản</th></tr>
                    <tr>
                        <td>".htmlspecialchars($_POST['ten_sach'])."</td>
                        <td>".htmlspecialchars($_POST['tac_gia'])."</td>
                        <td>".htmlspecialchars($_POST['nxb'])."</td>
                        <td>".htmlspecialchars($_POST['nam'])."</td>
                    </tr>
                  </table>";
        }
        ?>
    </div>
</body>
</html>
