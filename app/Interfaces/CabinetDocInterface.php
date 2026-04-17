<?php

namespace App\Interfaces;

interface CabinetDocInterface
{
         public function createcabinetDoc(array $data);
         public function getAllCabinetDocs();
         public function deleteCabinetDoc($id);
      public function getCabinetDocById($id);


      //ModeleDocCategorie
      public function createModeleDocCategorie(array $data);
      public function createModeleDoc(array $data);
      public function getAllModeleDocCategories();
      public function deleteModeleDocCategorie($id);
      public function getModeleDocCategorieById($id);
      public function deleteModeleDoc($id);

}