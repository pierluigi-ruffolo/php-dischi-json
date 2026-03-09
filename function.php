<?php

$title = $_POST["title"] ?? null;
$author = $_POST["author"] ?? null;
$year = $_POST["year"] ?? null;
$genre = $_POST["genre"] ?? null;
$poster = $_POST["poster"] ?? null;
$error = "";
if ($title !== null && $author !== null &&  $year !== null &&  $genre !== null) {
    if ($title === "" || $author === "" || $year === "" || $genre === "") {
        $error = "I campi titolo, autore,  anno e genere sono obligatori";
    } else {
        $raw_data = file_get_contents('dischi.json');
        $dischi_list = json_decode($raw_data, true);
        $dischi_list[] = ["title" => $title, "author" => $author, "year" => $year, "genre" => $genre, "poster" => $poster];
        $convert_json = json_encode($dischi_list);
        file_put_contents('dischi.json', $convert_json);
    }
}
