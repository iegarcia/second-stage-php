<?php

function getData()
{
 $url      = "https://premiosostenibilidad.com.ar/wp-json/mo/v1";
 $response = file_get_contents($url . "/enrolled");

 $data = json_decode($response);

 $_SESSION["attendees"]              = $data;
 $_SESSION["inscriptions"]           = getInscriptions();
 $_SESSION["second_forms"]           = getSecondForms();
 $_SESSION["integrated_reports"]     = getReportsData("3491");
 $_SESSION["sustainability_reports"] = getReportsData("3458");
//  $_SESSION["innovation_reports"]  = getReportsData("2764"); // Revisar si la funcion aplica para este formulario
}

function getSecondForms()
{
 $excludedForms = ["2768", "3491", "3458", "2764"];
 $data          = $_SESSION["attendees"];

 $filtered = array_filter($data, function ($item) use ($excludedForms) {
  return ! in_array($item->form_id, $excludedForms);
 });

 return $filtered;
}

function filterByForm($id)
{
 $data         = $_SESSION["attendees"];
 $filteredData = array_filter($data, function ($a) use ($id) {
  return $a->form_id === $id;
 });

 return $filteredData;
}

function getInscriptions()
{
 $inscriptions        = filterByForm("2768");
 $cleanedInscriptions = [];

 foreach ($inscriptions as $key => $value) {
  $inscriptionsValues = json_decode($value->fields, true);
  array_push($cleanedInscriptions, [
   "id"         => $inscriptions[$key]->entry_id,
   "form_id"    => $inscriptions[$key]->form_id,
   "name"       => $inscriptionsValues["16"]["value"],
   "email"      => $inscriptionsValues["1"]["value"],
   "company"    => $inscriptionsValues["3"]["value"],
   "initiative" => $inscriptionsValues["2"]["value"],
   "category"   => $inscriptionsValues["4"]["value"],
  ]);

 }
 usort($cleanedInscriptions, function ($a, $b) {
  return strcmp($a['name'], $b['name']);
 });

 return $cleanedInscriptions;
}

function getReportsData($formId)
{
 $reports = filterByForm($formId);

 $cleanedReports = [];

 foreach ($reports as $key => $value) {
  $integratedValues = json_decode($value->fields, true);
  array_push($cleanedReports, [
   "id"       => $reports[$key]->entry_id,
   "name"     => $integratedValues["1"]["value"],
   "email"    => $integratedValues["14"]["value"],
   "company"  => $integratedValues["2"]["value"],
   "report"   => $integratedValues["4"]["value"],
   "category" => $integratedValues["10"]["value"],
  ]);

 }

 return $cleanedReports;
}

function getDataById($id)
{

 $data = $_SESSION["attendees"];

 $attendeeData = array_filter($data, function ($d) use ($id) {
  return $d->entry_id === $id;
 });

 return json_decode($attendeeData[0]->fields);

}
