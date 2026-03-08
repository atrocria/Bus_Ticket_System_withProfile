<?php
class SimpleImage {
    private $image;

    // Load image from file
    public function fromFile($file) {
        $this->image = imagecreatefromstring(file_get_contents($file));
        return $this;
    }

    // Crop and resize to thumbnail
    public function thumbnail($width, $height) {
        $newImage = imagecreatetruecolor($width, $height);
        $srcWidth = imagesx($this->image);
        $srcHeight = imagesy($this->image);

        // Resize and crop
        imagecopyresampled(
            $newImage, $this->image,
            0, 0, 0, 0,
            $width, $height,
            $srcWidth, $srcHeight
        );

        $this->image = $newImage;
        return $this;
    }

    // Save to file
    public function toFile($file, $type = 'image/jpeg') {
        if ($type === 'image/jpeg') {
            imagejpeg($this->image, $file);
        } elseif ($type === 'image/png') {
            imagepng($this->image, $file);
        }
        imagedestroy($this->image);
        return $this;
    }
}