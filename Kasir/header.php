<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Header</title>
    <style>
    header {
    margin-top: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #BADFDB;
    padding: 15px 30px;
    }
    label{
        font-size: 26px;
    }
    nav a, nav .user { 
        margin-left: 10px; 
        text-decoration: none; 
        color: #333; 
    }
    </style>
</head>
<body>
    <header> 
        <label>Kasir</label> 
            <nav> 
                <a href="../Transaksi/index.php">Transaksi</a> 
                <a href="../laporan.php">Laporan</a> 
                <a href="../logout.php">logout</a>
        </nav> 
    </header>
</body>
</html>
