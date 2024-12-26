<?php

function searchSecondForm($attendeeDetails, $data)
{

 $email    = reset($attendeeDetails)["email"];
 $category = reset($attendeeDetails)["category"];

 $filter = array_filter($data, function ($obj) use ($email, $category) {

  // Decodificar el campo JSON en un objeto PHP
  $fieldsObj    = json_decode($obj->fields, true);
  $fieldsString = json_encode($fieldsObj, JSON_UNESCAPED_UNICODE);

  //  $test  = strpos($fieldsString, $email) !== false;
  //  $test2 = strpos($fieldsString, $category) !== false;

  // Buscar si el correo electrónico y la categoría están en la cadena

  if (strpos($fieldsString, $email) !== false && strpos($fieldsString, $category) !== false && $obj->form_id !== "2768") {
   return true;
  }

  return false;

 });

 return reset($filter);

}

// $match = json_decode(reset($filter)->fields, true);
// // var_dump($match["1"]["value"]);
// var_dump($match);

// $results = [
//  "name"     => $match["1"]["value"],
//  "business" => $match["2"]["value"],
//  "email"    => $match["14"]["value"],
//  "email"    => $match["14"]["value"],
// ]
