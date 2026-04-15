<?php

namespace App\Interfaces;

interface UsefulLinksInterface
{
         public function createLinkCategory(array $data);
          public function getCategoriesWithLinks();
         public function createLinksForACategory(array $data);
            public function deletecategory($id);
            public function deleteLink($id);


}