<?php
class Rectangle {
    private float $width;
    private float $height;

    public function __construct(float $width = 1.0, float $height = 1.0) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea(): float {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }

    public function getWidth(): float {
        return $this->width;
    }

    public function getHeight(): float {
        return $this->height;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rectangle Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 400px;
            text-align: center;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #007BFF;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .result {
            margin-top: 15px;
            padding: 10px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Rectangle Calculator</h2>
    <form method="post">
        <label>Width:</label>
        <input type="number" name="width" step="0.01" min="0" required>
        <label>Height:</label>
        <input type="number" name="height" step="0.01" min="0" required>
        <button type="submit">Calculate</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $width = (float) $_POST["width"];
        $height = (float) $_POST["height"];

        $rectangle = new Rectangle($width, $height);

        echo "<div class='result'>";
        echo "<p><strong>Width:</strong> " . $rectangle->getWidth() . "</p>";
        echo "<p><strong>Height:</strong> " . $rectangle->getHeight() . "</p>";
        echo "<p><strong>Area:</strong> " . $rectangle->getArea() . "</p>";
        echo "<p><strong>Perimeter:</strong> " . $rectangle->getPerimeter() . "</p>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>
