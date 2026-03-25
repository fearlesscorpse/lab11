<?php
echo "<b>Часть 1: </b><br>";
//1
$fd = fopen("test.txt", 'w') or die("не удалось создать файл");
$str = "Привет мир";
fputs($fd, $str);
fclose($fd);
echo "1) Файл создан и записан<br>";
//2
$str1 = htmlentities(file_get_contents("test.txt"));
echo "2) Запись в файле: " . $str1 . "<br>";
//3
if(rename ("test.txt", "mir.txt")){
    echo "3) Файл переименован<br>";
} else {
    echo "3) Ошибка переименования файла<br>";
}
//4
if(mkdir("folder"))
    echo "4) Каталог создан<br>";
else
    echo "4) Ошибка при создании каталога<br>";
if (!rename("mir.txt", "/var/www/baranova.com/folder/mir.txt"))
    echo "4) Ошибка перемещения файла<br>";
else echo "4) Файл перемещен<br>";
//5
if(copy("folder/mir.txt", "folder/world.txt"))
    echo "5) Файл переименован<br>";
else 
    echo "5) Ошибка переименования файла<br>";
//6
echo "6) " . filesize("folder/world.txt") . " Б<br>";
echo "6) " . filesize("folder/world.txt") / (1024 * 1024) . " МБ<br>";
echo "6) " . filesize("folder/world.txt") / (1024 * 1024 * 1024) . " ГБ<br>";
//7
if(unlink("folder/world.txt"))
    echo "7) Файл удален<br>";
else 
    echo "7) Ошибка при удалении<br>";
//8
echo "Если видите 1 - файл присутсвует.<br>";
echo "8) world.txt: " . file_exists("folder/world.txt") . "<br>";
echo "8) mir.txt: " . file_exists("folder/mir.txt") . "<br>";
?>
