<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>المعلومات والمنتجات</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .header h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }
        
        .header p {
            font-size: 1.2rem;
            color: #7f8c8d;
        }
        
        .card {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .info h1 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 2rem;
        }
        
        .info p {
            font-size: 18px;
            color: #555555;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px dashed #ecf0f1;
        }
        
        .info p:last-child {
            border-bottom: none;
        }
        
        .products-section {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .products-section h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 28px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .products-section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(to right, #3498db, #2c3e50);
            border-radius: 3px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background-color: #f9f9f9;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-info {
            padding: 20px 15px;
            text-align: center;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .product-price {
            font-size: 18px;
            color: #e74c3c;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            font-size: 14px;
            padding: 15px;
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .card, .products-section {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card info">
            <h1>شهد الايوبي</h1>
            <p>الهاتف: 0592202499</p>
            <p>التخصص: تطوير الوسائط المتعددة والويب</p>
        </div>
        
        <div class="products-section">
            <h2>المنتجات المتاحة</h2>
            <div class="products-grid">
                <?php
                $products = [
                    [
                        "name" => "headphone",
                        "price" => 1200,
                        "image" => "c-d-x-PDX_a_82obo-unsplash.jpg"
                    ],
                    [
                        "name" => "camera",
                        "price" => 3500,
                        "image" => "eniko-kis-KsLPTsYaqIQ-unsplash.jpg"
                    ],
                    [
                        "name" => "clock",
                        "price" => 250,
                        "image" => "rachit-tank-2cFZ_FB08UM-unsplash.jpg"
                    ],
                    [
                        "name" => "mouse",
                        "price" => 1800,
                        "image" => "oscar-ivan-esquivel-arteaga-ZtxED1cpB1E-unsplash.jpg"
                    ]
                ];
                
                foreach($products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo $product["image"]; ?>" alt="<?php echo $product["name"]; ?>" class="product-image">
                        <div class="product-info">
                            <div class="product-name"><?php echo $product["name"]; ?></div>
                            <div class="product-price"><?php echo $product["price"]; ?> شيكل</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>