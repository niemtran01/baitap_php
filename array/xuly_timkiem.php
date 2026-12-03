<?php
$arr = array("Niệm", "Nam", "Cường", "Hùng", "Hải", "Huy");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search = $_POST['search'];
    $found = false;

    foreach ($arr as $value) {
        if (in_array(needle: $search, haystack: $arr)) {
            echo "Tìm thấy: ". $search;
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo "Không tìm thấy kết quả: ". $search;
    }
}
?>