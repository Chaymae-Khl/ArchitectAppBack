<?php

namespace App\Interfaces;

interface CahierChargeServiceInterface
{
  
    public function createArticleCahierCharge(array $data);
    public function addNewTaskForAuthUser(array $data);

    public function updateArticleCahierCharge($id, array $data);
    public function deleteArticleCahierCharge($id);
    public function deleteArticle($id);

}
