<?php
class Gallery {
    private string $dir = 'uploads/';

    public function __construct() {
        @mkdir($this->dir); 
    }

    public function upload() {
        if (!empty($_FILES['file']['name'])) {
            $fileTmp  = $_FILES['file']['tmp_name'];
            $fileName = $_FILES['file']['name'];
            $fileType = mime_content_type($fileTmp); 

            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (in_array($fileType, $allowed)) {
                move_uploaded_file($fileTmp, $this->dir . $fileName);
            } else {
                echo "Може да качвате само изображения!";
            }
        }
    }

    public function download(string $fileName) {
        $path = $this->dir . $fileName;
        if (file_exists($path)) {
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
            readfile($path);
            exit;
        }
    }

    public function getImages(): array {
        return array_diff(scandir($this->dir), ['.', '..']);
    }

    public function showImages() {
        foreach ($this->getImages() as $img) {
            echo "<img src='{$this->dir}$img' style='width:100px;height:auto;margin:5px;'><br>";
            echo "<a href='?dl=$img'>Свали</a><br><br>";
        }
    }
}

$g = new Gallery();

if (!empty($_FILES['file']['name'])) $g->upload();

if (isset($_GET['dl'])) $g->download($_GET['dl']);

$g->showImages();
?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Качи</button>
</form>
